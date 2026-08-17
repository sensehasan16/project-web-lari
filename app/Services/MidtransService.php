<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    private string $serverKey;
    private string $clientKey;
    private bool $isProduction;
    private string $snapApiUrl;

    public function __construct()
    {
        $this->serverKey    = config('services.midtrans.server_key', '');
        $this->clientKey    = config('services.midtrans.client_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
        $this->snapApiUrl   = config('services.midtrans.api_url');
    }

    public function createSnapToken(Registration $registration): string
    {
        $orderId = 'GORUN-' . $registration->id . '-' . time();

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $registration->final_price,
            ],
            'customer_details' => [
                'first_name' => $registration->full_name,
                'email'      => $registration->email,
                'phone'      => $registration->phone,
            ],
            'item_details' => [
                [
                    'id'       => 'EVENT-' . $registration->event_id,
                    'price'    => (int) $registration->final_price,
                    'quantity' => 1,
                    'name'     => substr($registration->event->name ?? 'GoRun Event', 0, 50),
                ],
            ],
            'callbacks' => [
                'finish' => route('participant.payment.show', $registration->id),
            ],
        ];

        $authHeader = 'Authorization: Basic ' . base64_encode($this->serverKey . ':');

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $this->snapApiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                $authHeader,
            ],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            Log::error('Midtrans cURL error', ['error' => $curlError, 'registration_id' => $registration->id]);
            throw new \RuntimeException('Gagal terhubung ke server pembayaran. Silakan coba lagi.');
        }

        $data = json_decode($response, true);

        if ($httpCode !== 201 || empty($data['token'])) {
            Log::error('Midtrans API error', [
                'http_code'       => $httpCode,
                'response'        => $data,
                'registration_id' => $registration->id,
            ]);
            throw new \RuntimeException('Server pembayaran mengembalikan error. Silakan coba lagi nanti.');
        }

        $registration->update([
            'midtrans_order_id' => $orderId,
            'snap_token'        => $data['token'],
        ]);

        return $data['token'];
    }

    public function verifySignature(array $payload): bool
    {
        if (
            empty($payload['order_id']) ||
            empty($payload['status_code']) ||
            empty($payload['gross_amount']) ||
            empty($payload['signature_key'])
        ) {
            return false;
        }

        $expectedSignature = hash('sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            $this->serverKey
        );

        return hash_equals($expectedSignature, $payload['signature_key']);
    }

    public function isPaymentSuccess(string $transactionStatus, string $fraudStatus = ''): bool
    {
        if ($transactionStatus === 'settlement') {
            return true;
        }

        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
            return true;
        }

        return false;
    }

    public function isPaymentFailed(string $transactionStatus): bool
    {
        return in_array($transactionStatus, ['cancel', 'expire', 'deny', 'failure']);
    }

    public function checkTransactionStatus(string $orderId): ?array
    {
        $baseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';

        $url        = $baseUrl . rawurlencode($orderId) . '/status';
        $authHeader = 'Authorization: Basic ' . base64_encode($this->serverKey . ':');

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                $authHeader,
            ],
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response  = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || ! $response) {
            Log::warning('Midtrans check status cURL error', [
                'order_id' => $orderId,
                'error'    => $curlError,
            ]);
            return null;
        }

        $data = json_decode($response, true);
        return is_array($data) ? $data : null;
    }

    public function syncPaymentStatus(Registration $registration): string
    {
        if ($registration->isPaid()) {
            return 'paid';
        }

        if (! $registration->midtrans_order_id) {
            return $registration->payment_status;
        }

        $statusData = $this->checkTransactionStatus($registration->midtrans_order_id);

        if (! $statusData) {
            return $registration->payment_status;
        }

        $transactionStatus = $statusData['transaction_status'] ?? '';
        $fraudStatus       = $statusData['fraud_status'] ?? '';

        if ($this->isPaymentSuccess($transactionStatus, $fraudStatus)) {
            $registration->update([
                'payment_status' => 'paid',
                'paid_at'        => now(),
                'expired_at'     => null,
            ]);

            Log::info('Midtrans payment status synced to paid via API check', [
                'registration_id'   => $registration->id,
                'midtrans_order_id' => $registration->midtrans_order_id,
            ]);

            return 'paid';
        }

        if ($this->isPaymentFailed($transactionStatus)) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($registration) {
                \App\Models\Event::where('id', $registration->event_id)->increment('remaining_quota');
                $registration->delete();
            });

            Log::info('Midtrans payment status synced to failed via API check', [
                'registration_id'   => $registration->id,
                'midtrans_order_id' => $registration->midtrans_order_id,
            ]);

            return 'failed';
        }

        return $registration->payment_status;
    }
}

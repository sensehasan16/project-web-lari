<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function __construct(private readonly MidtransService $midtransService) {}

    public function handle(Request $request): Response
    {
        $payload = $request->all();

        Log::info('Midtrans webhook received', [
            'order_id'           => $payload['order_id'] ?? 'unknown',
            'transaction_status' => $payload['transaction_status'] ?? 'unknown',
        ]);

        if (! $this->midtransService->verifySignature($payload)) {
            Log::warning('Midtrans webhook: invalid signature', [
                'order_id' => $payload['order_id'] ?? 'unknown',
            ]);
            return response('Invalid signature', 403);
        }

        $orderId = $payload['order_id'] ?? null;
        if (! $orderId) {
            return response('Missing order_id', 400);
        }

        $registration = Registration::where('midtrans_order_id', $orderId)->first();

        if (! $registration) {
            Log::warning('Midtrans webhook: registration not found', ['order_id' => $orderId]);
            return response('OK', 200);
        }

        if ($registration->isPaid()) {
            Log::info('Midtrans webhook: already paid, skipping', ['order_id' => $orderId]);
            return response('OK', 200);
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus       = $payload['fraud_status'] ?? '';

        if ($this->midtransService->isPaymentSuccess($transactionStatus, $fraudStatus)) {
            $registration->update([
                'payment_status' => 'paid',
                'paid_at'        => now(),
                'expired_at'     => null, //
            ]);

            Log::info('Midtrans webhook: payment success', [
                'order_id'        => $orderId,
                'registration_id' => $registration->id,
            ]);

        } elseif ($this->midtransService->isPaymentFailed($transactionStatus)) {
            DB::transaction(function () use ($registration) {
                Event::where('id', $registration->event_id)->increment('remaining_quota');
                $registration->delete();
            });

            Log::info('Midtrans webhook: payment failed, registration deleted and quota restored', [
                'order_id'        => $orderId,
                'event_id'        => $registration->event_id,
            ]);
        } else {
            Log::info('Midtrans webhook: unhandled status', [
                'order_id'           => $orderId,
                'transaction_status' => $transactionStatus,
            ]);
        }

        return response('OK', 200);
    }
}

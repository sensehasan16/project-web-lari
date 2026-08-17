<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(private readonly MidtransService $midtransService) {}

    public function show(int $registrationId): View|RedirectResponse
    {
        $participant = Auth::guard('participant')->user();

        $registration = Registration::with(['event.city', 'event.category'])
            ->where('id', $registrationId)
            ->where('participant_id', $participant->id)
            ->firstOrFail();

        if ($registration->isPending() && $registration->midtrans_order_id) {
            $this->midtransService->syncPaymentStatus($registration);
            $registration->refresh();
        }

        if ($registration->isPaid()) {
            return redirect()
                ->route('participant.my-events')
                ->with('success', 'Pembayaran Anda sudah dikonfirmasi! Selamat, tiket Anda sudah aktif 🎉');
        }

        if ($registration->isPending() && !$registration->snap_token) {
            try {
                $this->midtransService->createSnapToken($registration);
            } catch (\RuntimeException $e) {
                Log::warning('Midtrans snap token auto-generation failed', [
                    'registration_id' => $registration->id,
                    'error'           => $e->getMessage(),
                ]);
            }
        }

        return view('participant.events.payment', compact('registration'));
    }

    public function status(int $registrationId): JsonResponse
    {
        $participant = Auth::guard('participant')->user();

        $registration = Registration::where('id', $registrationId)
            ->where('participant_id', $participant->id)
            ->firstOrFail();

        if ($registration->isPending() && $registration->midtrans_order_id) {
            $this->midtransService->syncPaymentStatus($registration);
            $registration->refresh();
        }

        return response()->json([
            'status'  => $registration->payment_status,
            'paid_at' => $registration->paid_at?->format('d M Y, H:i'),
        ]);
    }
}

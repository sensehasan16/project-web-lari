<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Services\CouponService;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(
        private readonly CouponService $couponService,
        private readonly MidtransService $midtransService,
    ) {}

    public function store(Request $request, Event $event): RedirectResponse
    {
        $participant = Auth::guard('participant')->user();

        $validated = $request->validate([
            'nik'         => ['required', 'string', 'digits:16', Rule::unique('registrations', 'nik')->where('event_id', $event->id)],
            'full_name'   => ['required', 'string', 'max:100'],
            'email'       => ['required', 'email', 'max:100'],
            'phone'       => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'gender'      => ['required', 'in:male,female'],
            'jersey_size' => ['required', 'in:S,M,L,XL,XXL'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ], [
            'nik.required'         => 'NIK wajib diisi.',
            'nik.digits'           => 'NIK harus berupa 16 digit angka.',
            'nik.unique'           => 'NIK ini sudah terdaftar di event ini.',
            'full_name.required'   => 'Nama lengkap wajib diisi.',
            'email.required'       => 'Email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'phone.required'       => 'Nomor HP wajib diisi.',
            'phone.regex'          => 'Format nomor HP tidak valid.',
            'gender.required'      => 'Jenis kelamin wajib dipilih.',
            'gender.in'            => 'Pilihan jenis kelamin tidak valid.',
            'jersey_size.required' => 'Ukuran jersey wajib dipilih.',
            'jersey_size.in'       => 'Ukuran jersey tidak valid.',
        ]);

        $couponCode = $request->filled('coupon_code')
            ? strtoupper(trim($request->coupon_code))
            : null;

        if ($couponCode && $this->couponService->validate($couponCode, $event) === null) {
            return back()
                ->withInput()
                ->withErrors(['coupon_code' => 'Kode kupon tidak valid atau sudah tidak berlaku untuk event ini.']);
        }

        $finalPrice = $this->couponService->apply((float) $event->price, $couponCode, $event);

        try {
            $generatedBib = null;

            DB::transaction(function () use ($participant, $event, $validated, $couponCode, $finalPrice, &$generatedBib) {
                $freshEvent = Event::lockForUpdate()->findOrFail($event->id);

                if ($freshEvent->remaining_quota <= 0) {
                    throw new \RuntimeException('Kuota event sudah penuh saat ini.');
                }

                $alreadyRegistered = Registration::where('participant_id', $participant->id)
                    ->where('event_id', $freshEvent->id)
                    ->exists();

                if ($alreadyRegistered) {
                    throw new \RuntimeException('Anda sudah terdaftar di event ini.');
                }

                $eventCode    = str_pad($freshEvent->id, 2, '0', STR_PAD_LEFT);
                $existingBibs = Registration::where('bib_number', 'like', "MR-{$eventCode}-%")
                    ->pluck('bib_number')
                    ->toArray();

                $maxSeq = 0;
                foreach ($existingBibs as $bib) {
                    if (preg_match('/^MR-' . preg_quote($eventCode, '/') . '-(\d+)$/', $bib, $matches)) {
                        $num = (int) $matches[1];
                        if ($num > $maxSeq) {
                            $maxSeq = $num;
                        }
                    }
                }

                $nextSeq = $maxSeq + 1;
                do {
                    $seq       = str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
                    $bibNumber = "MR-{$eventCode}-{$seq}";
                    $nextSeq++;
                } while (Registration::where('bib_number', $bibNumber)->exists());

                $registration = Registration::create([
                    'participant_id' => $participant->id,
                    'event_id'       => $freshEvent->id,
                    'registered_at'  => now(),
                    'nik'            => $validated['nik'],
                    'full_name'      => $validated['full_name'],
                    'email'          => $validated['email'],
                    'phone'          => $validated['phone'],
                    'gender'         => $validated['gender'],
                    'jersey_size'    => $validated['jersey_size'],
                    'coupon_code'    => $validated['coupon_code'] ?? null,
                    'final_price'    => $finalPrice,
                    'bib_number'     => $bibNumber,
                    'expired_at'     => now()->addMinutes(5),
                ]);

                $generatedBib = $registration->bib_number;

                Event::where('id', $freshEvent->id)->decrement('remaining_quota');
            });

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        } catch (\Illuminate\Database\QueryException $e) {
            if (str_contains($e->getMessage(), 'Duplicate entry') || $e->getCode() == 23000) {
                return back()
                    ->withInput()
                    ->with('error', 'Anda sudah terdaftar di event ini.');
            }
            throw $e;
        }

        $registration = Registration::with('event')
            ->where('participant_id', $participant->id)
            ->where('event_id', $event->id)
            ->latest()
            ->firstOrFail();

        try {
            $this->midtransService->createSnapToken($registration);
        } catch (\RuntimeException $e) {
            Log::warning('Midtrans snap token creation failed', [
                'registration_id' => $registration->id,
                'error'           => $e->getMessage(),
            ]);
            return redirect()
                ->route('participant.my-events')
                ->with('success', 'Pendaftaran berhasil untuk ' . $event->name . '! Silakan selesaikan pembayaran dari halaman Event Saya.')
                ->with('bib_number', $generatedBib);
        }

        return redirect()
            ->route('participant.payment.show', $registration->id)
            ->with('success', 'Pendaftaran berhasil! Silakan selesaikan pembayaran untuk ' . $event->name . '.')
            ->with('bib_number', $generatedBib);
    }

    public function myEvents(): View
    {
        $participant = Auth::guard('participant')->user();

        // Sync status pembayaran dari Midtrans untuk pendaftaran yang masih pending
        $pendingRegistrations = Registration::where('participant_id', $participant->id)
            ->where('payment_status', 'pending')
            ->whereNotNull('midtrans_order_id')
            ->get();

        foreach ($pendingRegistrations as $pendingReg) {
            $this->midtransService->syncPaymentStatus($pendingReg);
        }

        Registration::where('participant_id', $participant->id)
            ->where('payment_status', 'failed')
            ->delete();

        Registration::where('participant_id', $participant->id)
            ->expired()
            ->get()
            ->each(function ($reg) {
                DB::transaction(function () use ($reg) {
                    Event::where('id', $reg->event_id)->increment('remaining_quota');
                    $reg->delete();
                });
            });

        $registrations = Registration::with(['event.city', 'event.category'])
            ->where('participant_id', $participant->id)
            ->where('payment_status', '!=', 'failed')
            ->orderBy('registered_at', 'desc')
            ->get();

        return view('participant.events.my-events', compact('registrations'));
    }
}

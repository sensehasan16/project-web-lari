<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Event;
use Illuminate\Support\Carbon;

/**
 * CouponService — Layanan logika diskon kupon GoRun dari Database.
 */
class CouponService
{
    /**
     * Validasi kode kupon dan ambil nominal potongannya untuk event tertentu.
     *
     * @param  string|null $code    Kode kupon yang diinput peserta
     * @param  Event|int|null $event  Event terkait
     * @return float|null           Nominal potongan jika valid, null jika tidak valid
     */
    public function validate(?string $code, $event = null): ?float
    {
        if (empty($code)) {
            return null;
        }

        // Normalisasi ke UPPERCASE agar tidak case-sensitive (d-10 = D-10)
        $normalized = strtoupper(trim($code));

        $coupon = Coupon::where('code', $normalized)->first();

        if (!$coupon || !$coupon->isValid()) {
            return null;
        }

        // Jika event disediakan, validasi apakah kupon terhubung ke event ini
        if ($event) {
            $eventId = $event instanceof Event ? $event->id : $event;
            $isLinked = $coupon->events()->where('events.id', $eventId)->exists();
            if (!$isLinked) {
                return null;
            }
        }

        // Mengembalikan nilai dasar potongan (bisa flat nominal atau persen)
        return (float) $coupon->discount_value;
    }

    /**
     * Terapkan diskon kupon ke harga event.
     *
     * @param  float       $price  Harga original event
     * @param  string|null $code   Kode kupon
     * @param  Event|int|null $event Event terkait
     * @return float               Harga final setelah diskon (tidak boleh kurang dari 0)
     */
    public function apply(float $price, ?string $code, $event = null): float
    {
        $discountAmount = $this->discountAmount($price, $code, $event);
        return max(0.0, $price - $discountAmount);
    }

    /**
     * Hitung nominal diskon yang diberikan (bukan harga final).
     *
     * @param  float       $price  Harga original event
     * @param  string|null $code   Kode kupon
     * @param  Event|int|null $event Event terkait
     * @return float               Nominal potongan harga
     */
    public function discountAmount(float $price, ?string $code, $event = null): float
    {
        if (empty($code)) {
            return 0.0;
        }

        $normalized = strtoupper(trim($code));
        $coupon = Coupon::where('code', $normalized)->first();

        if (!$coupon || !$coupon->isValid()) {
            return 0.0;
        }

        if ($event) {
            $eventId = $event instanceof Event ? $event->id : $event;
            $isLinked = $coupon->events()->where('events.id', $eventId)->exists();
            if (!$isLinked) {
                return 0.0;
            }
        }

        if ($coupon->discount_type === 'percent') {
            $amount = ($price * (float) $coupon->discount_value) / 100;
        } else {
            $amount = (float) $coupon->discount_value;
        }

        // Jika potongan melebihi harga, potongan maksimal sebesar harga asli
        return min($price, $amount);
    }

    /**
     * Ambil label potongan nominal untuk tampilan UI.
     * Contoh: 'D-20' → 'Rp 20.000' atau '10%'
     *
     * @param  string|null $code  Kode kupon
     * @return string|null        Label nominal potongan
     */
    public function discountLabel(?string $code): ?string
    {
        if (empty($code)) {
            return null;
        }

        $normalized = strtoupper(trim($code));
        $coupon = Coupon::where('code', $normalized)->first();

        if (!$coupon) {
            return null;
        }

        if ($coupon->discount_type === 'percent') {
            return number_format($coupon->discount_value, 0) . '%';
        }

        return 'Rp ' . number_format($coupon->discount_value, 0, ',', '.');
    }

    /**
     * Daftar semua kode kupon yang tersedia.
     *
     * @return array<string, float>
     */
    public function getAvailableCoupons(): array
    {
        return Coupon::where('is_active', true)
            ->get()
            ->filter(fn ($coupon) => $coupon->isValid())
            ->pluck('discount_value', 'code')
            ->toArray();
    }
}

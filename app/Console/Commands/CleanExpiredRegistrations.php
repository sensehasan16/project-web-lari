<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanExpiredRegistrations extends Command
{
    /**
     * The name and signature of the console command.
     * Run via: php artisan registrations:clean-expired
     */
    protected $signature = 'registrations:clean-expired';

    protected $description = 'Hapus registrasi pending yang sudah melewati batas waktu pembayaran dan kembalikan kuota event.';

    public function handle(): int
    {
        $expired = Registration::expired()->with('event')->get();

        if ($expired->isEmpty()) {
            $this->info('Tidak ada registrasi kadaluarsa. Semua bersih.');
            return self::SUCCESS;
        }

        $count = 0;

        foreach ($expired as $registration) {
            try {
                DB::transaction(function () use ($registration) {
                    // 1. Kembalikan kuota ke event
                    Event::where('id', $registration->event_id)
                        ->increment('remaining_quota');

                    // 2. Hapus registrasi kadaluarsa
                    $registration->delete();
                });

                Log::info('Registrasi kadaluarsa dihapus, kuota dikembalikan', [
                    'registration_id' => $registration->id,
                    'event_id'        => $registration->event_id,
                    'bib_number'      => $registration->bib_number,
                    'expired_at'      => $registration->expired_at,
                ]);

                $count++;
            } catch (\Exception $e) {
                Log::error('Gagal membersihkan registrasi kadaluarsa', [
                    'registration_id' => $registration->id,
                    'error'           => $e->getMessage(),
                ]);
            }
        }

        $this->info("Selesai. {$count} registrasi kadaluarsa dihapus dan kuota dikembalikan.");
        return self::SUCCESS;
    }
}

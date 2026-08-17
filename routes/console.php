<?php

use App\Console\Commands\CleanExpiredRegistrations;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Bersihkan registrasi pending yang kadaluarsa setiap menit
// dan kembalikan kuota event secara otomatis.
// Jalankan Laravel scheduler dengan: php artisan schedule:work (dev) / cron (prod)
Schedule::command(CleanExpiredRegistrations::class)->everyMinute();

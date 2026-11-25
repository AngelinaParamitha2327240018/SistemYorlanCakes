<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler otomatis setiap 5 menit untuk pembatalan pesanan kedaluwarsa dan pelepasan kuota
Schedule::command('orders:expire')->everyFiveMinutes();



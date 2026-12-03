<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// On hosting without a scheduler, the GPK report page also synchronizes elapsed months.
Artisan::command('laporan:bulanan', function (\App\Services\LaporanBulananService $service) {
    $service->synchronizeCompletedMonths();
    $this->info('Draft laporan bulanan telah disinkronkan.');
})->purpose('Menyiapkan draft laporan untuk bulan yang sudah berakhir');

\Illuminate\Support\Facades\Schedule::command('laporan:bulanan')
    ->dailyAt('00:05')->timezone('Asia/Makassar')->withoutOverlapping();

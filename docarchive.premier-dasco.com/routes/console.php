<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Pipeline Deadline Reminders — jam 08:00 WIB setiap hari
|--------------------------------------------------------------------------
*/
Schedule::command('pipeline:send-deadline-push')
    ->dailyAt('08:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping()
    ->runInBackground()
    ->onFailure(function () {
        \Illuminate\Support\Facades\Log::error('pipeline:send-deadline-push gagal dijalankan.');
    });

// Kirim juga via email sebagai backup
Schedule::command('pipeline:send-deadline-reminders')
    ->dailyAt('08:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping()
    ->runInBackground();

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    app(\App\Support\ProjectBackupRunner::class)->run();
})
    ->name('daily-project-backup')
    ->timezone('Asia/Kolkata')
    ->dailyAt('10:00')
    ->withoutOverlapping();

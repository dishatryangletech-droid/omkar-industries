<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    app(\App\Support\ProjectBackupRunner::class)->run('daily');
})
    ->name('daily-project-backup')
    ->timezone('Asia/Kolkata')
    ->dailyAt('10:00')
    ->withoutOverlapping();

Schedule::call(function () {
    app(\App\Support\ProjectBackupRunner::class)->run('15days');
})
    ->name('15days-project-backup')
    ->timezone('Asia/Kolkata')
    ->twiceMonthly(1, 16, '10:30')
    ->withoutOverlapping();

Schedule::call(function () {
    app(\App\Support\ProjectBackupRunner::class)->run('monthly');
})
    ->name('monthly-project-backup')
    ->timezone('Asia/Kolkata')
    ->monthlyOn(1, '11:00')
    ->withoutOverlapping();

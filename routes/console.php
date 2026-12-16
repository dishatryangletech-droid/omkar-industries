<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::exec('node ' . escapeshellarg(base_path('scripts/backup.js')))
    ->timezone('Asia/Kolkata')
    ->dailyAt('10:00')
    ->withoutOverlapping();

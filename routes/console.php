<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('hardware:sync --all')
    ->dailyAt('02:00')
    ->withoutOverlapping(1440)
    ->appendOutputTo(storage_path('logs/hardware-sync.log'));
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Automatically expire subscriptions past their end date — runs daily at midnight
Schedule::command('subscriptions:expire')->dailyAt('00:05');

// Send 7-day expiry reminder emails daily at 9am
Schedule::command('subscriptions:remind')->dailyAt('09:00');

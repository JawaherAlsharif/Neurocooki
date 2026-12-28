<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// the public demo starts fresh every night
Schedule::command('demo:reset')->dailyAt('04:00')->when(fn () => config('demo.enabled'));

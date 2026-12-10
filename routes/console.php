<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Cache::forever('scheduler:classic-heartbeat', now()->toDateTimeString());
})->name('classic-heartbeat')->everyMinute();

Schedule::command('guestbook:stats')->hourly();
Schedule::command('guestbook:thank')->everyMinute()->withoutOverlapping();
Schedule::command('model:prune')->daily();

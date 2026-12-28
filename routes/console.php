<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('market:fetch')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('bing:wallpaper')
    ->dailyAt('00:05')
    ->withoutOverlapping();

Schedule::command('bing:wallpaper')
    ->dailyAt('06:00')
    ->withoutOverlapping();

Schedule::command('market:backfill-history --days=14')
    ->dailyAt('01:15')
    ->withoutOverlapping();

Schedule::command('payments:reconcile-zibal')
    ->everyFiveMinutes()
    ->withoutOverlapping();

Schedule::command('subscriptions:send-expiry-reminders')
    ->dailyAt('10:00')
    ->withoutOverlapping();

Schedule::command('analytics:prune')
    ->dailyAt('03:30')
    ->withoutOverlapping();

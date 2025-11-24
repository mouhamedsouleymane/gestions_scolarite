<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Programmer les tâches automatiques
Schedule::command('alertes:retards-paiements')
    ->dailyAt('09:00')
    ->withoutOverlapping();

Schedule::command('backup:database --keep=7')
    ->weeklyOn(0, '02:00')
    ->withoutOverlapping();
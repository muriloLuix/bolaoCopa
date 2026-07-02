<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sincroniza placares 1x por dia (economiza cota da Footballdata.io).
Schedule::command('bolao:sync-placares')->dailyAt('08:00');

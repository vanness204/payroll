<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display a inspiring quote');

Schedule::command('app:check-employee-alpha')
    ->everyFiveMinutes()
    ->withoutOverlapping();

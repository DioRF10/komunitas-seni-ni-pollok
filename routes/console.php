<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\WorkshopInvoiceExpiry;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('workshops:expire-overdue', function () {
    $count = app(WorkshopInvoiceExpiry::class)->expireOverdue();
    $this->info("{$count} invoice workshop kedaluwarsa diperbarui.");
})->purpose('Tandai pembayaran workshop yang melewati masa berlaku 24 jam sebagai kedaluwarsa');

Schedule::command('workshops:expire-overdue')->everyFiveMinutes()->withoutOverlapping();

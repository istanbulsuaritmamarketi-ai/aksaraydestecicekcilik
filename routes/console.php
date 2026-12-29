<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sayfa-onbellegi:temizle', fn () => \App\Http\Middleware\GuestPageCache::flushPages())
    ->purpose('Ziyaretçiler için saklanan hazır sayfaları siler (optimize:clear de bunu çalıştırır)');

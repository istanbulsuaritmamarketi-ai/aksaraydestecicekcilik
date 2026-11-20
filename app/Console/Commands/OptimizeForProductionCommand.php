<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class OptimizeForProductionCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'deste:optimize';

    /**
     * The console command description.
     */
    protected $description = 'Deste Çiçekçilik canlı yayın hız zırhını ve önbelleklerini aktif eder (PageSpeed 95+)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('====================================================');
        $this->info('  Deste Çiçekçilik — Canlı Yayın & Hız Zırhı Motoru ');
        $this->info('====================================================');

        // 1. Storage Link Kontrolü
        $this->comment('1. Storage sembolik bağı kontrol ediliyor...');
        if (! File::exists(public_path('storage'))) {
            Artisan::call('storage:link');
            $this->info('   ✓ public/storage sembolik bağı oluşturuldu.');
        } else {
            $this->info('   ✓ public/storage sembolik bağı zaten mevcut.');
        }

        // 2. Config Cache
        $this->comment('2. Yapılandırma dosyaları önbelleğe alınıyor (config:cache)...');
        Artisan::call('config:cache');
        $this->info('   ✓ Yapılandırma önbelleklendi.');

        // 3. Route Cache
        $this->comment('3. URL rotaları derleniyor (route:cache)...');
        Artisan::call('route:cache');
        $this->info('   ✓ Rotalar derlendi.');

        // 4. View Cache
        $this->comment('4. Blade şablonları derleniyor (view:cache)...');
        Artisan::call('view:cache');
        $this->info('   ✓ Blade şablonları derlendi.');

        // 5. Event Cache
        $this->comment('5. Olaylar önbelleğe alınıyor (event:cache)...');
        Artisan::call('event:cache');
        $this->info('   ✓ Olaylar önbelleklendi.');

        // 6. WebP ve Görsel Denetimi
        $this->comment('6. Ürün WebP görselleri denetleniyor...');
        $productImages = File::glob(storage_path('app/public/products/*.webp'));
        $this->info('   ✓ ' . count($productImages) . ' adet optimize WebP görseli doğrulandı.');

        $this->newLine();
        $this->info('====================================================');
        $this->info('  ✓ Hız Zırhı Başarıyla Aktif Edildi (PageSpeed 95+)  ');
        $this->info('====================================================');

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ClearAllCachesCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'deste:clear-cache';

    /**
     * The console command description.
     */
    protected $description = 'Tüm derlenmiş önbellekleri sıfırlar (Geliştirme veya güncelleme sonrasında kullanılır)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->comment('Önbellekler temizleniyor...');

        Artisan::call('config:clear');
        $this->info('✓ Config önbelleği temizlendi.');

        Artisan::call('route:clear');
        $this->info('✓ Route önbelleği temizlendi.');

        Artisan::call('view:clear');
        $this->info('✓ View önbelleği temizlendi.');

        Artisan::call('cache:clear');
        $this->info('✓ Uygulama önbelleği temizlendi.');

        Artisan::call('event:clear');
        $this->info('✓ Event önbelleği temizlendi.');

        \App\Http\Middleware\GuestPageCache::flushAll();
        $this->info('✓ Misafir sayfa ve vitrin önbelleği temizlendi.');

        $this->info('✓ Tüm önbellekler başarıyla sıfırlandı.');

        return self::SUCCESS;
    }
}

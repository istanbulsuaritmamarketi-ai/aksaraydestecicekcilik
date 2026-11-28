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

        // Onaylama yazılarını ayarlardan temizle ve AI not özelliğini devre dışı bırak
        try {
            $heroSub = \App\Models\Setting::getValue('hero_subtitle');
            if ($heroSub && (str_contains(mb_strtolower($heroSub), 'onay') || str_contains($heroSub, 'Kurye yola çıkmadan'))) {
                \App\Models\Setting::setValue('hero_subtitle', 'Aksaray içi aynı gün sevdiklerinize özel gün buketleri, taze vazo çiçekleri ve orkide aranjmanları.');
            }
            \App\Models\Setting::clearCache();

            \App\Models\FeatureFlag::where('key', 'ai_card_note')->update(['is_enabled' => false]);
            \Illuminate\Support\Facades\Cache::forget('feature_flag_ai_card_note');
            \Illuminate\Support\Facades\Cache::forget('feature_flags_all');
        } catch (\Throwable) {}

        $this->info('✓ Tüm önbellekler başarıyla sıfırlandı.');

        return self::SUCCESS;
    }
}

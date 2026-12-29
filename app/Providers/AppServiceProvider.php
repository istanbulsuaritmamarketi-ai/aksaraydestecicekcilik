<?php

namespace App\Providers;

use App\Models\FeatureFlag;
use App\Models\Setting;
use App\Support\Katalog;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Yayınlama sonrası çalıştırılan optimize:clear, hazır sayfaları da silsin.
        $this->optimizes(clear: 'sayfa-onbellegi:temizle', key: 'sayfa-onbellegi');

        // Online satış anahtarı: @satisacik ... @else ... @endsatisacik (bkz. config/katalog.php)
        Blade::if('satisacik', fn (): bool => Katalog::satisAcik());

        // Admin veya katalog değişikliklerinde misafir sayfa önbelleğini otomatik temizle
        foreach ([
            \App\Models\Product::class,
            \App\Models\ProductImage::class,
            \App\Models\ProductVariant::class,
            \App\Models\Category::class,
            \App\Models\DeliveryRegion::class,
            \App\Models\Review::class,
            \App\Models\BlogPost::class,
            \App\Models\Setting::class,
            \App\Models\FeatureFlag::class,
        ] as $cacheModel) {
            $cacheModel::saved(fn () => \App\Http\Middleware\GuestPageCache::flushAll());
            $cacheModel::deleted(fn () => \App\Http\Middleware\GuestPageCache::flushAll());
        }

        View::composer('*', function ($view): void {
            static $sharedGlobals = null;
            try {
                if ($sharedGlobals === null) {
                    $sharedGlobals = [
                        'siteSettings' => Setting::allCached(),
                        'featureFlags' => FeatureFlag::allCached(),
                        'navCategories' => \Illuminate\Support\Facades\Cache::remember('deste.nav_categories', now()->addHours(6), function () {
                            return \App\Models\Category::query()
                                ->where('is_active', true)
                                ->whereHas('products', fn ($q) => $q->where('is_active', true))
                                ->orderBy('sort_order')
                                ->orderBy('name')
                                ->get();
                        }),
                        'footerRegions' => \Illuminate\Support\Facades\Cache::remember('deste.footer_regions', now()->addHours(6), function () {
                            return \App\Models\DeliveryRegion::query()
                                ->where('is_active', true)
                                ->whereNotNull('slug')
                                ->orderBy('sort_order')
                                ->take(6)
                                ->get();
                        }),
                    ];
                }

                $view->with(array_merge($sharedGlobals, [
                    'cartCount' => app(\App\Services\CartService::class)->getCount(),
                ]));
            } catch (\Throwable) {
                $view->with([
                    'siteSettings' => [],
                    'featureFlags' => [],
                    'navCategories' => collect(),
                    'footerRegions' => collect(),
                    'cartCount' => 0,
                ]);
            }
        });
    }
}

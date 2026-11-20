<?php

namespace App\Providers;

use App\Models\FeatureFlag;
use App\Models\Setting;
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
        View::composer('*', function ($view): void {
            try {
                $navCategories = \Illuminate\Support\Facades\Cache::remember('deste.nav_categories', now()->addHours(6), function () {
                    return \App\Models\Category::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('name')
                        ->get();
                });

                $footerRegions = \Illuminate\Support\Facades\Cache::remember('deste.footer_regions', now()->addHours(6), function () {
                    return \App\Models\DeliveryRegion::query()
                        ->where('is_active', true)
                        ->whereNotNull('slug')
                        ->orderBy('sort_order')
                        ->take(6)
                        ->get();
                });

                $view->with([
                    'siteSettings' => Setting::allCached(),
                    'featureFlags' => FeatureFlag::allCached(),
                    'navCategories' => $navCategories,
                    'footerRegions' => $footerRegions,
                    'cartCount' => app(\App\Services\CartService::class)->getCount(),
                ]);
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

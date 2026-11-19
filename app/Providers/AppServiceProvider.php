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

                $view->with([
                    'siteSettings' => Setting::allCached(),
                    'featureFlags' => FeatureFlag::allCached(),
                    'navCategories' => $navCategories,
                    'cartCount' => app(\App\Services\CartService::class)->getCount(),
                ]);
            } catch (\Throwable) {
                $view->with([
                    'siteSettings' => [],
                    'featureFlags' => [],
                    'navCategories' => collect(),
                    'cartCount' => 0,
                ]);
            }
        });
    }
}

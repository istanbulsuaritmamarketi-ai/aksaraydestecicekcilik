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
                $view->with([
                    'siteSettings' => Setting::allCached(),
                    'featureFlags' => FeatureFlag::allCached(),
                ]);
            } catch (\Throwable) {
                $view->with([
                    'siteSettings' => [],
                    'featureFlags' => [],
                ]);
            }
        });
    }
}

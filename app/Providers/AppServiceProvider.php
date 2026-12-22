<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view): void {
            static $cachedSetting = false;

            if ($cachedSetting === false) {
                try {
                    $cachedSetting = Schema::hasTable('site_settings')
                        ? SiteSetting::query()->first()
                        : null;
                } catch (\Throwable) {
                    $cachedSetting = null;
                }
            }

            $view->with('siteSetting', $cachedSetting);
        });
    }
}

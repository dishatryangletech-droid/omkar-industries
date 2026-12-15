<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            $settingsArr = \Illuminate\Support\Facades\Cache::remember('general_settings_arr_v1', 300, function () {
                if (!\Illuminate\Support\Facades\Schema::hasTable('general_settings')) {
                    return null;
                }
                $row = \App\Models\GeneralSetting::first();
                return $row ? $row->toArray() : null;
            });
            \Illuminate\Support\Facades\View::share('generalSettings', $settingsArr ? (object) $settingsArr : null);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\View::share('generalSettings', null);
        }
    }
}

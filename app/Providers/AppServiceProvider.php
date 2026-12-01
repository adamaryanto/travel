<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        $locale = request('lang', $_COOKIE['lang'] ?? 'id');
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        app()->setLocale($locale);
        View::share('locale', $locale);

        $stored = [];

        if (Schema::hasTable('site_settings')) {
            $stored = SiteSetting::where('key', 'landing')->first()?->value ?? [];
        }

        View::share('landing', array_replace_recursive(config('landing', []), $stored));
    }
}

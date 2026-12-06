<?php

namespace App\Providers;

use App\Models\Inquiry;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        if (! app()->environment('local')) {
            URL::forceScheme('https');
        }

        $locale = request('lang', $_COOKIE['lang'] ?? 'id');
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        app()->setLocale($locale);
        View::share('locale', $locale);

        $stored = [];

        if (Schema::hasTable('site_settings')) {
            $stored = SiteSetting::where('key', 'landing')->first()?->value ?? [];
        }

        View::share('landing', array_replace_recursive(config('landing', []), $stored));

        // Lonceng di topbar admin: jumlah inquiry baru (status "baru").
        // Dipakai layout admin di semua halaman, jadi dihitung di sini.
        View::composer('layouts.admin', function ($view) {
            $count = 0;

            if (auth()->check() && Schema::hasTable('inquiries')) {
                $count = Inquiry::where('status', Inquiry::STATUS_BARU)->count();
            }

            $view->with('adminNewInquiryCount', $count);
        });
    }
}

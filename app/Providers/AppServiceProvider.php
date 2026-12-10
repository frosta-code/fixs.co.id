<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use App\Models\SiteSetting;
use App\Models\MenuItem;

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
        Schema::defaultStringLength(191);

        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Safely share global settings and navigation menu with all blade views
        try {
            if (Schema::hasTable('site_settings')) {
                $settings = SiteSetting::all()->pluck('value', 'key')->toArray();
                View::share('siteSettings', $settings);
            }
            if (Schema::hasTable('menu_items')) {
                $menuItems = MenuItem::whereNull('parent_id')
                    ->where('is_active', true)
                    ->with(['children' => function($q) {
                        $q->where('is_active', true)->with('children');
                    }])
                    ->orderBy('order', 'asc')
                    ->get();
                View::share('navMenuItems', $menuItems);
                View::share('navigationTree', $menuItems);
            }
        } catch (\Exception $e) {
            // fallback during early migrations
        }
    }
}

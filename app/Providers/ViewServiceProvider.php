<?php

namespace App\Providers;

use App\Services\CachedSettingService;
use App\View\Composers\SettingsComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register the CachedSettingService as singleton
        $this->app->singleton(CachedSettingService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register view composers for all site views
        View::composer([
            'site.*',
            'components.*',
            'layouts.*',
        ], SettingsComposer::class);
    }
}

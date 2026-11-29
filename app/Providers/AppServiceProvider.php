<?php

namespace App\Providers;

use App\Models\Setting;
use App\Services\ChatbotService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services into the container.
     */
    public function register(): void
    {
        $this->app->singleton(ChatbotService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Settings for every view (cached).
        View::composer('*', function ($view) {
            $view->with('globalSettings', cache()->remember(
                'global_settings',
                now()->addHour(),
                fn () => Setting::pluck('value', 'key')->toArray()
            ));
        });
    }
}

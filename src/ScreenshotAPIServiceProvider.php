<?php

namespace Yebto\ScreenshotAPI;

use Illuminate\Support\ServiceProvider;

class ScreenshotAPIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/yebto-screenshot.php', 'yebto-screenshot');

        $this->app->singleton('yebto-screenshot', function () {
            return new ScreenshotAPI(config('yebto-screenshot'));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/yebto-screenshot.php' => config_path('yebto-screenshot.php'),
        ], 'yebto-screenshot-config');
    }
}

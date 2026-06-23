<?php

declare(strict_types=1);

namespace Coinwaka\Laravel;

use Coinwaka\Coinwaka;
use Coinwaka\Laravel\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CoinwakaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/coinwaka.php', 'coinwaka');

        $this->app->singleton(Coinwaka::class, function ($app) {
            $config = $app['config']['coinwaka'];
            return new Coinwaka([
                'apiKey' => $config['secret_key'] ?? '',
                'baseUrl' => $config['base_url'] ?? 'https://api.coinwaka.com/v1',
            ]);
        });

        $this->app->singleton('coinwaka', function ($app) {
            return new CoinwakaManager($app->make(Coinwaka::class));
        });
    }

    public function boot(): void
    {
        $this->publishes(
            [__DIR__ . '/../config/coinwaka.php' => $this->app->configPath('coinwaka.php')],
            'coinwaka-config'
        );

        // Webhook receiver. Registered outside the `web` group, so it is not
        // subject to CSRF; the request is authenticated by its HMAC signature.
        $path = (string) config('coinwaka.webhook_path', 'coinwaka/webhook');
        Route::post($path, [WebhookController::class, 'handle'])->name('coinwaka.webhook');
    }
}

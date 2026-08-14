<?php

namespace App\Providers;

use App\Services\Providers\PlivoProvider;
use App\Services\Providers\ProviderRegistry;
use App\Services\Providers\SendGridProvider;
use App\Services\Providers\SesProvider;
use App\Services\Providers\TwilioProvider;
use Illuminate\Support\ServiceProvider;

class NotificationProviderServiceProvider extends ServiceProvider
{
    public const TAG = 'notification.providers';

    public function register(): void
    {
        $this->app->tag([
            TwilioProvider::class,
            PlivoProvider::class,
            SesProvider::class,
            SendGridProvider::class,
        ], self::TAG);

        $this->app->singleton(ProviderRegistry::class, function ($app) {
            return new ProviderRegistry($app->tagged(self::TAG));
        });
    }
}

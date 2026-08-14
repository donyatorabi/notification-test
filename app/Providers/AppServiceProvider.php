<?php

namespace App\Providers;

use App\Events\EmailNotificationPrepared;
use App\Events\PushNotificationPrepared;
use App\Events\SmsNotificationPrepared;
use App\Listeners\SendEmailNotification;
use App\Listeners\SendPushNotification;
use App\Listeners\SendSmsNotification;
use App\Repositories\NotificationRepository;
use App\Repositories\NotificationRepositoryInterface;
use App\Repositories\ProviderRepository;
use App\Repositories\ProviderRepositoryInterface;
use App\Repositories\UserNotificationRepository;
use App\Repositories\UserNotificationRepositoryInterface;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(NotificationRepositoryInterface::class, NotificationRepository::class);
        $this->app->bind(UserNotificationRepositoryInterface::class, UserNotificationRepository::class);
        $this->app->bind(ProviderRepositoryInterface::class, ProviderRepository::class);
        $this->app->singleton(NotificationService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(SmsNotificationPrepared::class, SendSmsNotification::class);
        Event::listen(EmailNotificationPrepared::class, SendEmailNotification::class);
        Event::listen(PushNotificationPrepared::class, SendPushNotification::class);
    }
}

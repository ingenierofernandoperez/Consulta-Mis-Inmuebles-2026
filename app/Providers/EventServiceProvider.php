<?php

namespace App\Providers;
use App\Events\PostPublished;
use App\Listeners\FlagLoginNotificationsModal;
use App\Listeners\MessagePostPublished;
use Illuminate\Auth\Events\Login;
use App\Events\PropertyPublished;
use App\Listeners\MessagePropertyPublished;
use App\Events\PropertyUpdated;
use App\Listeners\MessagePropertyUpdated;
use App\Events\UserRegistered;
use App\Listeners\MessageUserRegistered;
use App\Events\UserUpdated;
use App\Listeners\MessageUserUpdated;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        Login::class => [
            FlagLoginNotificationsModal::class,
        ],
        PostPublished::class => [
            MessagePostPublished::class,
        ],
        PropertyPublished::class => [
            MessagePropertyPublished::class,
        ],
        PropertyUpdated::class => [
            MessagePropertyUpdated::class,
        ],
        UserRegistered::class => [
            MessageUserRegistered::class,
        ],
        UserUpdated::class => [
            MessageUserUpdated::class,
        ]
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        Event::listen(
            PostPublished::class,
            [MessagePostPublished::class, 'handle'],
            PropertyPublished::class,
            [MessagePropertyPublished::class, 'handle'],
            PropertyUpdated::class,
            [MessagePropertyUpdated::class, 'handle'],
            UserRegistered::class,
            [MessageUserRegistered::class, 'handle'],
            UserUpdated::class,
            [MessageUserUpdated::class, 'handle'],
        );

        Event::listen(function (PostPublished $event) {
            $event->email;
        });
        Event::listen(function (PropertyPublished $event) {
            $event->email;
        });
        Event::listen(function (PropertyUpdated $event) {
            $event->email;
        });
        Event::listen(function (UserRegistered $event) {
            $event->email;
        });
        Event::listen(function (UserUpdated $event) {
            $event->email;
        });

    }
}

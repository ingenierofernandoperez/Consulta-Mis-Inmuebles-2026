<?php

namespace App\Providers;

use App\Events\PostPublished;
use App\Events\PropertyPublished;
use App\Events\PropertyUpdated;
use App\Events\UserRegistered;
use App\Events\UserUpdated;
use App\Listeners\FlagLoginNotificationsModal;
use App\Listeners\MessagePostPublished;
use App\Listeners\MessagePropertyPublished;
use App\Listeners\MessagePropertyUpdated;
use App\Listeners\MessageUserRegistered;
use App\Listeners\MessageUserUpdated;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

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
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }
}

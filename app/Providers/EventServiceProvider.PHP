<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        \App\Events\PostCreated::class => [
            \App\Listeners\SendPostCreatedNotification::class,
            
        ],
        
        \App\Events\UserRegistered::class => [
            \App\Listeners\SendVerifyEmail::class,
        ],

        \App\Events\ResetPasswordEvent::class => [
            \App\Listeners\SendResetPasswordMail::class,
        ],

    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }
}

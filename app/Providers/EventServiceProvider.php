<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Auth;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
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
        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Login::class,
            function ($event) {
                try {
                    $loggedInUserSoftwareCategory = strtolower(trim((string) ($event->user->software_category ?? '')));
                    $updatesPopupSoftwareCategories = ['partner', 'franchise-onrole'];

                    if (in_array($loggedInUserSoftwareCategory, $updatesPopupSoftwareCategories, true)) {
                        session(['show_updates_popup' => true]);
                    }
                } catch (\Throwable $updatesPopupException) {
                    \Illuminate\Support\Facades\Log::warning('Updates popup flag skipped on login: ' . $updatesPopupException->getMessage());
                }
            }
        );
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}

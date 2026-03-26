<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\IncidentCreated;
use App\Events\IncidentStatusUpdated;
use App\Events\UserRoleChanged;
use App\Listeners\LogAuditTrail;
use App\Listeners\SendStatusUpdateNotification;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        IncidentCreated::class => [
            LogAuditTrail::class,
        ],
        IncidentStatusUpdated::class => [
            LogAuditTrail::class,
            SendStatusUpdateNotification::class,
        ],
        UserRoleChanged::class => [
            LogAuditTrail::class,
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

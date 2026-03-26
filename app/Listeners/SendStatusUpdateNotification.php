<?php

namespace App\Listeners;

use App\Events\IncidentStatusUpdated;
use App\Services\NotificationService;

class SendStatusUpdateNotification
{
    public function __construct(private NotificationService $notificationService) {}

    public function handle(IncidentStatusUpdated $event): void
    {
        $this->notificationService->create(
            userId: $event->incident->user_id,
            incidentId: $event->incident->id,
            message: "Your incident \"{$event->incident->title}\" status changed from {$event->oldStatus} to {$event->newStatus}."
        );
    }
}

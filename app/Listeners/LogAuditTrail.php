<?php

namespace App\Listeners;

use App\Events\IncidentCreated;
use App\Events\IncidentStatusUpdated;
use App\Events\UserRoleChanged;
use App\Models\Incident;
use App\Models\User;
use App\Services\AuditLogService;

class LogAuditTrail
{
    public function __construct(private AuditLogService $auditLogService) {}

    public function handle(object $event): void
    {
        $class = get_class($event);

        if ($class === IncidentCreated::class) {
            $this->auditLogService->log(
                $event->user->id,
                'incident.created',
                Incident::class,
                $event->incident->id
            );
        } elseif ($class === IncidentStatusUpdated::class) {
            $this->auditLogService->log(
                $event->updatedBy->id,
                'incident.status_changed',
                Incident::class,
                $event->incident->id,
                ['status' => $event->oldStatus],
                ['status' => $event->newStatus]
            );
        } elseif ($class === UserRoleChanged::class) {
            $this->auditLogService->log(
                $event->changedBy->id,
                'user.role_changed',
                User::class,
                $event->user->id,
                ['role' => $event->oldRole],
                ['role' => $event->newRole]
            );
        }
    }
}

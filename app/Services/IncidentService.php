<?php

namespace App\Services;

use App\Repositories\Interfaces\IncidentRepositoryInterface;
use App\Models\User;
use App\Models\Incident;
use App\Events\IncidentCreated;
use App\Events\IncidentStatusUpdated;

class IncidentService
{
    public function __construct(
        private IncidentRepositoryInterface $incidentRepository,
        private AuditLogService $auditLogService,
        private NotificationService $notificationService
    ) {}

    public function createIncident(array $data, User $user): Incident
    {
        if (isset($data['evidence'])) {
            $data['evidence_path'] = $this->storeEvidence($data['evidence']);
            unset($data['evidence']);
        }

        $incident = $this->incidentRepository->create([...$data, 'user_id' => $user->id]);

        event(new IncidentCreated($incident, $user));

        return $incident;
    }

    public function updateStatus(Incident $incident, string $status, User $admin): Incident
    {
        $oldStatus = $incident->status->value;
        
        $this->incidentRepository->updateById($incident->id, ['status' => $status]);
        $incident->refresh();

        event(new IncidentStatusUpdated($incident, $oldStatus, $status, $admin));

        return $incident;
    }

    public function assignIncident(Incident $incident, int $adminId, User $assignedBy): void
    {
        $this->incidentRepository->updateById($incident->id, ['assigned_to' => $adminId]);
        
        $incident->assignments()->create([
            'assigned_by' => $assignedBy->id,
            'assigned_to' => $adminId,
        ]);

        $this->auditLogService->log($assignedBy->id, 'incident.assigned', Incident::class, $incident->id);
    }

    public function bulkResolve(array $incidentIds, User $admin): int
    {
        $count = 0;
        foreach ($incidentIds as $id) {
            $incident = $this->incidentRepository->findById($id);
            if ($incident && $incident->status->value !== \App\Enums\IncidentStatus::Resolved->value) {
                $this->updateStatus($incident, \App\Enums\IncidentStatus::Resolved->value, $admin);
                $count++;
            }
        }
        return $count;
    }

    public function deleteIncident(Incident $incident, User $superAdmin): void
    {
        $this->auditLogService->log($superAdmin->id, 'incident.deleted', Incident::class, $incident->id);
        $this->incidentRepository->deleteById($incident->id);
    }

    private function storeEvidence($file): string
    {
        return $file->store('uploads/incidents', 'local');
    }
}

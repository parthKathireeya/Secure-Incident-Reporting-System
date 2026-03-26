<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public function create(int $userId, int $incidentId, string $message): void
    {
        Notification::create([
            'user_id' => $userId,
            'incident_id' => $incidentId,
            'message' => $message,
            'is_read' => false,
        ]);
    }
}

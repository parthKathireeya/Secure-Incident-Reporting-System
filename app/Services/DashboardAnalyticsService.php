<?php

namespace App\Services;

use App\Repositories\Interfaces\IncidentRepositoryInterface;
use App\Models\Incident;
use App\Models\User;

class DashboardAnalyticsService
{
    public function __construct(
        private IncidentRepositoryInterface $incidentRepository
    ) {}

    public function getAdminStats(): array
    {
        return $this->incidentRepository->getAnalyticsSummary();
    }

    public function getUserStats(int $userId): array
    {
        return [
            'open' => Incident::where('user_id', $userId)->where('status', \App\Enums\IncidentStatus::Open)->count(),
            'in_progress' => Incident::where('user_id', $userId)->where('status', \App\Enums\IncidentStatus::InProgress)->count(),
            'resolved' => Incident::where('user_id', $userId)->where('status', \App\Enums\IncidentStatus::Resolved)->count(),
        ];
    }
    
    public function getSuperAdminStats(): array
    {
        return [
            'total_users' => User::count(),
            'total_admins' => User::where('role', \App\Enums\UserRole::Admin)->count() + User::where('role', \App\Enums\UserRole::SuperAdmin)->count(),
            'blocked_users' => User::where('is_blocked', true)->count(),
        ];
    }
}

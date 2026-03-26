<?php

namespace App\Repositories;

use App\Models\Incident;
use App\Repositories\Interfaces\IncidentRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class IncidentRepository implements IncidentRepositoryInterface
{
    public function create(array $data): Incident
    {
        return Incident::create($data);
    }

    public function findById(int $id): ?Incident
    {
        return Incident::find($id);
    }

    public function getAllWithFilters(array $filters): LengthAwarePaginator
    {
        $query = Incident::with(['reporter', 'assignee']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->latest('incident_date')->paginate(15);
    }

    public function getByUser(int $userId, array $filters): LengthAwarePaginator
    {
        $query = Incident::with(['assignee'])->where('user_id', $userId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->latest('incident_date')->paginate(15);
    }

    public function updateById(int $id, array $data): bool
    {
        return Incident::where('id', $id)->update($data) > 0;
    }

    public function deleteById(int $id): bool
    {
        return Incident::where('id', $id)->delete() > 0;
    }

    public function getAnalyticsSummary(): array
    {
        return [
            'total' => Incident::count(),
            'open' => Incident::where('status', \App\Enums\IncidentStatus::Open)->count(),
            'in_progress' => Incident::where('status', \App\Enums\IncidentStatus::InProgress)->count(),
            'resolved' => Incident::where('status', \App\Enums\IncidentStatus::Resolved)->count(),
            'closed' => Incident::where('status', \App\Enums\IncidentStatus::Closed)->count(),
        ];
    }
}

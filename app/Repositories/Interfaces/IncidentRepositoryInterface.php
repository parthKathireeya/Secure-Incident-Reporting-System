<?php

namespace App\Repositories\Interfaces;

use App\Models\Incident;
use Illuminate\Pagination\LengthAwarePaginator;

interface IncidentRepositoryInterface
{
    public function create(array $data): Incident;
    public function findById(int $id): ?Incident;
    public function getAllWithFilters(array $filters): LengthAwarePaginator;
    public function getByUser(int $userId, array $filters): LengthAwarePaginator;
    public function updateById(int $id, array $data): bool;
    public function deleteById(int $id): bool;
    public function getAnalyticsSummary(): array;
}

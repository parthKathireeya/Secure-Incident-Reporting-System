<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function create(array $data): User;
    public function updateById(int $id, array $data): bool;
    public function getAllUsers(): LengthAwarePaginator;
}

<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function create(array $data): User
    {
        return User::create($data);
    }

    public function updateById(int $id, array $data): bool
    {
        return User::where('id', $id)->update($data) > 0;
    }

    public function getAllUsers(): LengthAwarePaginator
    {
        return User::latest()->paginate(15);
    }
}

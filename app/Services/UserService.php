<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Events\UserRoleChanged;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private AuditLogService $auditLogService
    ) {}

    public function createUser(array $data, User $superAdmin): User
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->userRepository->create($data);

        $this->auditLogService->log($superAdmin->id, 'user.created', User::class, $user->id);

        return $user;
    }

    public function updateUser(User $user, array $data, User $superAdmin): User
    {
        $oldRole = $user->role->value;
        
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $this->userRepository->updateById($user->id, $data);
        $user->refresh();

        if ($oldRole !== $user->role->value) {
            event(new UserRoleChanged($user, $oldRole, $user->role->value, $superAdmin));
        } else {
            $this->auditLogService->log($superAdmin->id, 'user.updated', User::class, $user->id);
        }

        return $user;
    }

    public function blockUser(User $user, User $superAdmin): void
    {
        $this->userRepository->updateById($user->id, ['is_blocked' => true]);
        $this->auditLogService->log($superAdmin->id, 'user.blocked', User::class, $user->id);
    }

    public function unblockUser(User $user, User $superAdmin): void
    {
        $this->userRepository->updateById($user->id, ['is_blocked' => false]);
        $this->auditLogService->log($superAdmin->id, 'user.unblocked', User::class, $user->id);
    }

    public function deleteUser(User $user, User $superAdmin): void
    {
        $this->auditLogService->log($superAdmin->id, 'user.deleted', User::class, $user->id);
        $user->delete();
    }
}

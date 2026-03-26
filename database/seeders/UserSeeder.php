<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserRole;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Super Admin',  'email' => 'superadmin@example.com', 'role' => UserRole::SuperAdmin->value],
            ['name' => 'Admin User',   'email' => 'admin@example.com',      'role' => UserRole::Admin->value],
            ['name' => 'Regular User', 'email' => 'user@example.com',       'role' => UserRole::User->value],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [...$user, 'password' => Hash::make('password'), 'is_blocked' => false]
            );
        }
    }
}

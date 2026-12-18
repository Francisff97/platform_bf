<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Credentials come from ADMIN_EMAIL / ADMIN_PASSWORD; the defaults are for local testing only
        $email    = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password');

        $role = Role::firstOrCreate(['name' => 'admin']);

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Admin', 'password' => Hash::make($password)]
        );

        // AdminOnly checks the users.role column, so set it as well as the Spatie role
        $user->forceFill(['role' => 'admin'])->save();
        $user->assignRole($role);
    }
}

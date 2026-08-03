<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('slug', 'superadmin')->first();

        User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'role_id' => $superAdminRole?->id,
                'name' => 'Super Admin',
                'phone' => '9999999999',
                'password' => '123456',
            ]
        );
    }
}

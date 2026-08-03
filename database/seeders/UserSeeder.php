<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            'admin' => ['name' => 'Ananya Rao', 'email' => 'admin@apserp.test', 'phone' => '9876501001'],
            'finance_manager' => ['name' => 'Rahul Kapoor', 'email' => 'finance@apserp.test', 'phone' => '9876501002'],
            'project_manager' => ['name' => 'Meera Desai', 'email' => 'projects@apserp.test', 'phone' => '9876501003'],
            'site_engineer' => ['name' => 'Arun Kumar', 'email' => 'engineer@apserp.test', 'phone' => '9876501004'],
            'procurement_officer' => ['name' => 'Sanjay Joshi', 'email' => 'procurement@apserp.test', 'phone' => '9876501005'],
            'warehouse_manager' => ['name' => 'Deepak Singh', 'email' => 'warehouse@apserp.test', 'phone' => '9876501006'],
            'site_manager' => ['name' => 'Kavita Menon', 'email' => 'sitemanager@apserp.test', 'phone' => '9876501007'],
            'vendor' => ['name' => 'Nitin Shah', 'email' => 'vendor@apserp.test', 'phone' => '9876501008'],
            'customer' => ['name' => 'Rohan Mehta', 'email' => 'customer@apserp.test', 'phone' => '9876501009'],
        ];

        $roles = Role::whereIn('slug', array_keys($users))->get()->keyBy('slug');

        foreach ($users as $roleSlug => $attributes) {
            User::updateOrCreate(
                ['email' => $attributes['email']],
                $attributes + [
                    'role_id' => $roles->get($roleSlug)?->id,
                    'password' => 'password',
                    'is_active' => true,
                ],
            );
        }
    }
}

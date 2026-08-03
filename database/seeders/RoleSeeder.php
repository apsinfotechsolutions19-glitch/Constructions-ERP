<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'superadmin' => 'Super Admin',
            'admin' => 'Admin',
            'finance_manager' => 'Finance Manager',
            'project_manager' => 'Project Manager',
            'site_engineer' => 'Site Engineer',
            'procurement_officer' => 'Procurement Officer',
            'warehouse_manager' => 'Warehouse Manager',
            'site_manager' => 'Site Manager',
            'vendor' => 'Vendor',
            'customer' => 'Customer',
        ];

        foreach ($roles as $slug => $name) {
            Role::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}

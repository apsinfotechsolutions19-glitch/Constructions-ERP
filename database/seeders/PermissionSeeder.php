<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'dashboard.view' => 'View dashboard',
            'customers.view' => 'View customers',
            'customers.create' => 'Create customers',
            'customers.edit' => 'Edit customers',
            'customers.delete' => 'Delete customers',
            'projects.view' => 'View projects',
            'projects.create' => 'Create projects',
            'projects.edit' => 'Edit projects',
            'projects.delete' => 'Delete projects',
            'workflow.manage' => 'Manage workflow approvals',
            'vendors.view' => 'View vendors',
            'vendors.create' => 'Create vendors',
            'vendors.edit' => 'Edit vendors',
            'vendors.delete' => 'Delete vendors',
            'reports.view' => 'View reports',
            'reports.export' => 'Export reports',
            'settings.manage' => 'Manage settings',
        ];

        foreach ($permissions as $slug => $name) {
            Permission::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $rolePermissions = [
            'superadmin' => array_keys($permissions),
            'admin' => array_keys($permissions),
            'finance_manager' => ['dashboard.view', 'projects.view', 'workflow.manage', 'reports.view', 'reports.export'],
            'project_manager' => ['dashboard.view', 'projects.view', 'workflow.manage', 'reports.view'],
            'site_engineer' => ['dashboard.view', 'projects.view', 'projects.create'],
            'procurement_officer' => ['dashboard.view', 'projects.view', 'vendors.view', 'vendors.create', 'vendors.edit', 'workflow.manage'],
            'warehouse_manager' => ['dashboard.view', 'projects.view', 'workflow.manage'],
            'site_manager' => ['dashboard.view', 'projects.view', 'workflow.manage'],
            'vendor' => ['projects.view'],
            'customer' => ['projects.view'],
        ];

        foreach ($rolePermissions as $roleSlug => $slugs) {
            $role = Role::where('slug', $roleSlug)->first();

            if (! $role) {
                continue;
            }

            $permissionIds = Permission::whereIn('slug', $slugs)->pluck('id');
            $role->permissions()->syncWithoutDetaching($permissionIds);
        }
    }
}

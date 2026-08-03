<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Role;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'Dashboard' => ['icon' => 'ti tabler-smart-home', 'sort' => 1, 'items' => [['Dashboard', '/dashboard']]],
            'CRM' => ['icon' => 'ti tabler-users-group', 'sort' => 2, 'items' => [['Customers', '/customers'], ['Projects', '/projects'], ['Vendors', '/vendors']]],
            'Workflow' => ['icon' => 'ti tabler-git-merge', 'sort' => 3, 'items' => [['Site Engineer', '/site-engineer'], ['Approvals', '/approvals'], ['Procurement', '/procurement'], ['Warehouse', '/warehouse'], ['Site Manager', '/site-manager'], ['Completion', '/completion']]],
            'Reports' => ['icon' => 'ti tabler-chart-bar', 'sort' => 4, 'items' => [['Reports', '/reports']]],
            'Users' => ['icon' => 'ti tabler-user-cog', 'sort' => 5, 'items' => [['User Management', '/users']]],
            'Admin' => ['icon' => 'ti tabler-settings', 'sort' => 6, 'items' => [['Menu Builder', '/menu-builder'], ['Profile', '/profile']]],
        ];

        $menuIds = [];
        $menuItemIds = [];

        foreach ($menus as $name => $definition) {
            $menu = Menu::updateOrCreate(
                ['name' => $name],
                ['menu_icon_name' => $definition['icon'], 'sort_order' => $definition['sort'], 'is_active' => true]
            );

            $menuIds[$name] = $menu->id;

            foreach ($definition['items'] as $index => [$label, $url]) {
                $item = MenuItem::updateOrCreate(
                    ['menu_id' => $menu->id, 'name' => $label],
                    ['url' => $url, 'sort_order' => $index + 1, 'is_active' => true]
                );

                $menuItemIds[$url] = $item->id;
            }
        }

        $roleAssignments = [
            'superadmin' => array_keys($menuItemIds),
            'admin' => array_keys($menuItemIds),
            'finance_manager' => ['/dashboard', '/projects', '/approvals', '/reports', '/profile'],
            'project_manager' => ['/dashboard', '/projects', '/approvals', '/reports', '/profile'],
            'site_engineer' => ['/dashboard', '/projects', '/site-engineer', '/profile'],
            'procurement_officer' => ['/dashboard', '/projects', '/vendors', '/procurement', '/profile'],
            'warehouse_manager' => ['/dashboard', '/projects', '/warehouse', '/profile'],
            'site_manager' => ['/dashboard', '/projects', '/site-manager', '/profile'],
            'vendor' => ['/projects', '/profile'],
            'customer' => ['/projects', '/profile'],
        ];

        foreach (Role::all() as $role) {
            $allowedItemIds = collect($roleAssignments[$role->slug] ?? [])
                ->map(fn (string $url) => $menuItemIds[$url] ?? null)
                ->filter()
                ->values();
            $allowedMenuIds = MenuItem::whereIn('id', $allowedItemIds)
                ->pluck('menu_id')
                ->unique()
                ->values();

            // Reset only menus managed by this seeder; custom menu assignments remain untouched.
            $role->menuItems()->detach(array_values($menuItemIds));
            $role->menus()->detach(array_values($menuIds));
            $role->menus()->syncWithoutDetaching($allowedMenuIds);
            $role->menuItems()->syncWithoutDetaching($allowedItemIds);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuBuilderController extends Controller
{
    public function index(): View
    {
        return view('menu-builder.index', [
            'menus' => Menu::with('menuItems')->orderBy('sort_order')->orderBy('name')->get(),
            'menuItems' => MenuItem::with('menu')->orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'menu_icon_name' => ['nullable', 'string', 'max:255'],
        ]);

        $data['sort_order'] = (Menu::max('sort_order') ?? 0) + 1;

        Menu::create($data);

        return back()->with('success', 'Menu created successfully.');
    }

    public function updateMenu(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['required', 'exists:menus,id'],
            'name' => ['required', 'string', 'max:255'],
            'menu_icon_name' => ['nullable', 'string', 'max:255'],
        ]);

        Menu::findOrFail($data['id'])->update([
            'name' => $data['name'],
            'menu_icon_name' => $data['menu_icon_name'],
        ]);

        return back()->with('success', 'Menu updated successfully.');
    }

    public function storeMenuItem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
        ]);

        $data['sort_order'] = (MenuItem::where('menu_id', $data['menu_id'])->max('sort_order') ?? 0) + 1;

        MenuItem::create($data);

        return back()->with('success', 'Menu item created successfully.');
    }

    public function updateMenuItem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['required', 'exists:menu_items,id'],
            'menu_id' => ['required', 'exists:menus,id'],
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
        ]);

        MenuItem::findOrFail($data['id'])->update([
            'menu_id' => $data['menu_id'],
            'name' => $data['name'],
            'url' => $data['url'],
        ]);

        return back()->with('success', 'Menu item updated successfully.');
    }

    public function assignRoleMenus(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'exists:roles,id'],
            'menus' => ['nullable', 'array'],
            'menus.*' => ['integer', 'exists:menus,id'],
            'menu_items' => ['nullable', 'array'],
            'menu_items.*' => ['integer', 'exists:menu_items,id'],
        ]);

        $role = Role::findOrFail($data['role']);

        $menuIds = collect($data['menus'] ?? [])->map(fn ($id) => (int) $id);
        $itemIds = collect($data['menu_items'] ?? [])->map(fn ($id) => (int) $id);

        if ($itemIds->isNotEmpty()) {
            $menuIds = $menuIds
                ->merge(MenuItem::whereIn('id', $itemIds)->pluck('menu_id'))
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();
        }

        $role->menus()->sync($menuIds->all());
        $role->menuItems()->sync($itemIds->all());

        return back()->with('success', 'Role assignment saved successfully.');
    }

    public function getAssignedMenus(Role $role): JsonResponse
    {
        $data = [];

        foreach ($role->menus()->pluck('menus.id') as $menuId) {
            $data[] = ['menu_id' => $menuId, 'menu_item_id' => null];
        }

        foreach ($role->menuItems()->get() as $item) {
            $data[] = ['menu_id' => $item->menu_id, 'menu_item_id' => $item->id];
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMenuAccess
{
    private const ROUTE_MENU_MAP = [
        'dashboard' => '/dashboard',
        'customers.*' => '/customers',
        'projects.*' => '/projects',
        'vendors.*' => '/vendors',
        'site-engineer.*' => '/site-engineer',
        'approvals.*' => '/approvals',
        'procurement.*' => '/procurement',
        'warehouse.*' => '/warehouse',
        'site-manager.*' => '/site-manager',
        'completion.*' => '/completion',
        'reports.*' => '/reports',
        'users.*' => '/users',
        'roles.*' => '/users',
        'assign_menu_view' => '/menu-builder',
        'menus.*' => '/menu-builder',
        'menu_items.*' => '/menu-builder',
        'assign_menu_store' => '/menu-builder',
        'get_assigned_menus' => '/menu-builder',
        'profile.*' => '/profile',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('logout')) {
            return $next($request);
        }

        $user = $request->user();
        $role = $user?->role;
        $menuUrl = $this->menuUrl($request);

        abort_unless(
            $role && $menuUrl && $this->roleCanAccess($role, $menuUrl),
            403,
            'You do not have access to this page. Contact your administrator.',
        );

        return $next($request);
    }

    private function menuUrl(Request $request): ?string
    {
        foreach (self::ROUTE_MENU_MAP as $routePattern => $menuUrl) {
            if ($request->routeIs($routePattern)) {
                return $menuUrl;
            }
        }

        return null;
    }

    private function roleCanAccess(object $role, string $menuUrl): bool
    {
        return $role->menuItems()
            ->where('menu_items.url', $menuUrl)
            ->where('menu_items.is_active', true)
            ->whereHas('menu', function ($query) use ($role): void {
                $query->where('menus.is_active', true)
                    ->whereHas('roles', fn ($roleQuery) => $roleQuery->where('roles.id', $role->id));
            })
            ->exists();
    }
}

<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\Project;
use App\Policies\CustomerPolicy;
use App\Policies\ProjectPolicy;
use App\Repositories\Contracts\CustomerRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Repositories\Eloquent\CustomerRepository;
use App\Repositories\Eloquent\ProjectRepository;
use App\Repositories\Eloquent\VendorRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(VendorRepositoryInterface::class, VendorRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Project::class, ProjectPolicy::class);

        View::composer('backend.layouts.app', function ($view) {
            $sidebarMenus = collect();

            if (auth()->check() && auth()->user()->role) {
                $role = auth()->user()->role;
                $allowedMenuItemIds = $role->menuItems()->pluck('menu_items.id');

                $sidebarMenus = $role->menus()
                    ->where('menus.is_active', true)
                    ->with(['menuItems' => function ($query) use ($allowedMenuItemIds) {
                        $query->where('is_active', true)
                            ->whereIn('id', $allowedMenuItemIds)
                            ->orderBy('sort_order')
                            ->orderBy('name');
                    }])
                    ->orderBy('menus.sort_order')
                    ->orderBy('menus.name')
                    ->get();
            }

            $view->with('sidebarMenus', $sidebarMenus);
        });
    }
}

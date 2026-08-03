<?php

use App\Http\Controllers\CompletionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MenuBuilderController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectApprovalController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SiteEngineerController;
use App\Http\Controllers\SiteManagerController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing.index'))->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/admin', [LoginController::class, 'index'])->name('admin.login');
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
    Route::get('/forgot-password', [LoginController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [LoginController::class, 'sendResetLink'])->name('password.email');
});

Route::middleware(['auth', 'menu.access'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/menu-builder', [MenuBuilderController::class, 'index'])->name('assign_menu_view');
    Route::post('/menu-builder/menus', [MenuBuilderController::class, 'storeMenu'])->name('menus.store');
    Route::put('/menu-builder/menus', [MenuBuilderController::class, 'updateMenu'])->name('menus.update');
    Route::post('/menu-builder/items', [MenuBuilderController::class, 'storeMenuItem'])->name('menu_items.store');
    Route::put('/menu-builder/items', [MenuBuilderController::class, 'updateMenuItem'])->name('menu_items.update');
    Route::post('/menu-builder/assign-role', [MenuBuilderController::class, 'assignRoleMenus'])->name('assign_menu_store');
    Route::get('/menu-builder/assigned/{role}', [MenuBuilderController::class, 'getAssignedMenus'])->name('get_assigned_menus');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'storeUser'])->name('users.store');
    Route::put('/users', [UserManagementController::class, 'updateUser'])->name('users.update');
    Route::post('/roles', [UserManagementController::class, 'storeRole'])->name('roles.store');
    Route::put('/roles', [UserManagementController::class, 'updateRole'])->name('roles.update');

    Route::resource('customers', CustomerController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('vendors', VendorController::class);

    Route::get('/site-engineer', [SiteEngineerController::class, 'index'])->name('site-engineer.index');
    Route::post('/site-engineer', [SiteEngineerController::class, 'store'])->name('site-engineer.store');

    Route::get('/approvals', [ProjectApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/approvals/{project}', [ProjectApprovalController::class, 'update'])->name('approvals.update');

    Route::get('/procurement', [ProcurementController::class, 'index'])->name('procurement.index');
    Route::post('/procurement/{project}', [ProcurementController::class, 'store'])->name('procurement.store');

    Route::get('/warehouse', [WarehouseController::class, 'index'])->name('warehouse.index');
    Route::post('/warehouse/{purchaseOrder}', [WarehouseController::class, 'store'])->name('warehouse.store');

    Route::get('/site-manager', [SiteManagerController::class, 'index'])->name('site-manager.index');
    Route::post('/site-manager/{project}', [SiteManagerController::class, 'store'])->name('site-manager.store');

    Route::get('/completion', [CompletionController::class, 'index'])->name('completion.index');
    Route::post('/completion/{project}', [CompletionController::class, 'store'])->name('completion.store');
    Route::get('/completion/{project}/pdf', [CompletionController::class, 'pdf'])->name('completion.pdf');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/excel', [ReportController::class, 'excel'])->name('reports.excel');
    Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

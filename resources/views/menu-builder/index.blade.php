@php
    $disableStyle = true;
    $disableScript = true;
@endphp

@extends('backend.layouts.app')

@section('title', 'Menu Builder')

@section('content')
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="page-shell">
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-layers-linked"></i> Navigation Setup</span>
        <h1 class="hero-title">Build parent menus, add sub menus, and assign navigation by role.</h1>
        <p class="hero-text mb-0">Use a parent menu like <strong>Users</strong>, then add sub menus like <strong>Add User</strong> and <strong>Edit User</strong>. This changes only the menu builder presentation, not the backend flow.</p>
        <div class="hero-actions">
            <div class="hero-stat">
                <span class="hero-stat-label">Menus</span>
                <span class="hero-stat-value">{{ $menus->count() }}</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-label">Menu Items</span>
                <span class="hero-stat-value">{{ $menuItems->count() }}</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-label">Roles</span>
                <span class="hero-stat-value">{{ $roles->count() }}</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card section-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">Create Parent Menu</h5>
                        <div class="card-subtitle">Create the top-level menu name, for example: Users.</div>
                    </div>
                    <span class="pill"><i class="ti tabler-list-details"></i> Step 1</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('menus.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Parent Menu Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-layout-navbar"></i></span>
                                <input class="form-control" name="name" placeholder="e.g. Users" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Icon class (optional)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-icons"></i></span>
                                <input class="form-control" name="menu_icon_name" placeholder="e.g. ti tabler-smart-home">
                            </div>
                            <div class="input-hint mt-2">Use Tabler icon classes from the ERP template.</div>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Save Parent Menu</button>
                    </form>
                    <div class="table-panel table-responsive list-scroll" style="max-height: 260px; overflow-y: auto;">
                        <table class="table table-sm list-table">
                            <thead>
                                <tr>
                                    <th>Parent Menu</th>
                                    <th>Sub Menus</th>
                                    <th>Icon</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($menus as $menu)
                                    <tr>
                                        <td><span class="table-row-title">{{ $menu->name }}</span></td>
                                        <td><span class="pill">{{ $menu->menuItems->count() }} item(s)</span></td>
                                        <td><span class="table-row-subtitle">{{ $menu->menu_icon_name ?: '-' }}</span></td>
                                        <td class="action-cell" style="white-space: nowrap;">
                                            <button type="button" class="btn btn-sm btn-outline-secondary btn-icon edit-menu-btn" data-id="{{ $menu->id }}" data-name="{{ $menu->name }}" data-icon="{{ $menu->menu_icon_name }}">
                                                <i class="ti tabler-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <div class="empty-state-icon"><i class="ti tabler-layout-grid-add"></i></div>
                                                No parent menus yet
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card section-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">Add Sub Menu</h5>
                        <div class="card-subtitle">Attach sub menus to a parent menu, for example: Users -> Add User.</div>
                    </div>
                    <span class="pill"><i class="ti tabler-route-square"></i> Step 2</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('menu_items.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Parent Menu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti tabler-layout-sidebar"></i></span>
                                    <select class="form-select" name="menu_id" required>
                                        <option value="" disabled selected>Select parent menu</option>
                                        @foreach ($menus as $menu)
                                            <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Sub Menu Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti tabler-list"></i></span>
                                    <input class="form-control" name="name" placeholder="e.g. Add User" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">URL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti tabler-link"></i></span>
                                    <input class="form-control" name="url" placeholder="/users or /dashboard" required>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-end">
                            <button class="btn btn-outline-primary" type="submit">Save Sub Menu</button>
                        </div>
                    </form>
                    <div class="table-panel table-responsive list-scroll" style="max-height: 260px; overflow-y: auto;">
                        <table class="table table-sm list-table">
                            <thead>
                                <tr>
                                    <th>Sub Menu</th>
                                    <th>Parent Menu</th>
                                    <th>URL</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($menuItems as $item)
                                    <tr>
                                        <td><span class="table-row-title">{{ $item->name }}</span></td>
                                        <td><span class="table-row-subtitle">{{ $item->menu->name ?? '-' }}</span></td>
                                        <td><code>{{ $item->url }}</code></td>
                                        <td class="action-cell" style="white-space: nowrap;">
                                            <button type="button" class="btn btn-sm btn-outline-secondary btn-icon edit-menu-item-btn" data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-url="{{ $item->url }}" data-menu-id="{{ $item->menu_id }}">
                                                <i class="ti tabler-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <div class="empty-state-icon"><i class="ti tabler-link-off"></i></div>
                                                No sub menus yet
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card section-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title mb-1">Assign to Role</h5>
                        <div class="text-muted">Pick a role, then toggle menus and menu items.</div>
                    </div>
                    <span class="pill"><i class="ti tabler-checklist"></i> Step 3</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('assign_menu_store') }}" method="POST">
                        @csrf
                        <div class="row g-3 align-items-center mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Role</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti tabler-user-cog"></i></span>
                                    <select class="form-select" name="role" id="role" required>
                                        <option value="">Select Role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8 d-flex justify-content-end gap-2">
                                <button class="btn btn-outline-secondary" type="button" id="clearSelections">Clear</button>
                                <button class="btn btn-primary" type="submit">Save Assignment</button>
                            </div>
                        </div>
                        <div class="menu-stack" style="max-height: 540px; overflow: auto;">
                            @foreach ($menus as $menu)
                                <div class="p-3 mb-3 rounded-4 border bg-white bg-opacity-50">
                                    <div class="form-check">
                                        <input type="checkbox" name="menus[]" value="{{ $menu->id }}" id="menu_{{ $menu->id }}" class="form-check-input assign-checkbox menu-checkbox">
                                        <label class="form-check-label fw-bold" for="menu_{{ $menu->id }}">Parent Menu: {{ $menu->name }}</label>
                                    </div>
                                    @if ($menu->menuItems->count())
                                        <div class="ms-4 mt-3 d-grid gap-2">
                                            @foreach ($menu->menuItems as $menuItem)
                                                <div class="form-check">
                                                    <input type="checkbox" name="menu_items[]" value="{{ $menuItem->id }}" id="menu_item_{{ $menuItem->id }}" class="form-check-input assign-checkbox menu-item-checkbox" data-parent-menu="{{ $menu->id }}">
                                                    <label class="form-check-label" for="menu_item_{{ $menuItem->id }}">
                                                        Sub Menu: {{ $menuItem->name }} <span class="text-muted small">({{ $menuItem->url }})</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="editMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Parent Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('menus.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="edit_menu_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="edit_menu_name">Parent Menu Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-layout-navbar"></i></span>
                                <input type="text" class="form-control" name="name" id="edit_menu_name" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label" for="edit_menu_icon_name">Icon class</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-icons"></i></span>
                                <input type="text" class="form-control" name="menu_icon_name" id="edit_menu_icon_name">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Parent Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="editMenuItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Sub Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('menu_items.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="edit_menu_item_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="edit_menu_item_parent">Parent Menu</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-layout-sidebar"></i></span>
                                <select class="form-select" name="menu_id" id="edit_menu_item_parent" required>
                                    <option value="" disabled>Select parent menu</option>
                                    @foreach ($menus as $menu)
                                        <option value="{{ $menu->id }}">{{ $menu->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="edit_menu_item_name">Sub Menu Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-list"></i></span>
                                <input type="text" class="form-control" name="name" id="edit_menu_item_name" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label" for="edit_menu_item_url">URL</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-link"></i></span>
                                <input type="text" class="form-control" name="url" id="edit_menu_item_url" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Sub Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editMenuModal = new bootstrap.Modal(document.getElementById('editMenuModal'));
        const editMenuItemModal = new bootstrap.Modal(document.getElementById('editMenuItemModal'));

        document.querySelectorAll('.menu-item-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                if (this.checked) {
                    const parent = document.getElementById('menu_' + this.dataset.parentMenu);
                    if (parent) {
                        parent.checked = true;
                    }
                }
            });
        });

        document.querySelectorAll('.menu-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                document.querySelectorAll('.menu-item-checkbox[data-parent-menu="' + this.value + '"]').forEach(function (item) {
                    item.checked = checkbox.checked;
                });
            });
        });

        document.getElementById('clearSelections').addEventListener('click', function () {
            document.querySelectorAll('.menu-checkbox, .menu-item-checkbox').forEach(function (checkbox) {
                checkbox.checked = false;
            });
            document.getElementById('role').value = '';
        });

        document.getElementById('role').addEventListener('change', function () {
            const roleId = this.value;
            document.querySelectorAll('.menu-checkbox, .menu-item-checkbox').forEach(function (checkbox) {
                checkbox.checked = false;
            });

            if (!roleId) {
                return;
            }

            fetch("{{ route('get_assigned_menus', ':role') }}".replace(':role', roleId))
                .then(response => response.json())
                .then(response => {
                    if (!response.success) {
                        return;
                    }

                    response.data.forEach(function (item) {
                        if (item.menu_id) {
                            const menuCheckbox = document.getElementById('menu_' + item.menu_id);
                            if (menuCheckbox) {
                                menuCheckbox.checked = true;
                            }
                        }

                        if (item.menu_item_id) {
                            const itemCheckbox = document.getElementById('menu_item_' + item.menu_item_id);
                            if (itemCheckbox) {
                                itemCheckbox.checked = true;
                            }
                        }
                    });
                });
        });

        document.querySelectorAll('.edit-menu-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('edit_menu_id').value = this.dataset.id;
                document.getElementById('edit_menu_name').value = this.dataset.name;
                document.getElementById('edit_menu_icon_name').value = this.dataset.icon || '';
                editMenuModal.show();
            });
        });

        document.querySelectorAll('.edit-menu-item-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('edit_menu_item_id').value = this.dataset.id;
                document.getElementById('edit_menu_item_name').value = this.dataset.name;
                document.getElementById('edit_menu_item_url').value = this.dataset.url;
                document.getElementById('edit_menu_item_parent').value = this.dataset.menuId;
                editMenuItemModal.show();
            });
        });
    });
</script>
@endpush

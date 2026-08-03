@extends('backend.layouts.app')

@section('title', 'User Management')

@section('content')
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="page-shell">
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-users-group"></i> Access Control</span>
        <h1 class="hero-title">User and role management with a cleaner workflow.</h1>
        <p class="hero-text mb-0">Create roles, onboard users, and edit account access from a single modern workspace without changing the underlying system behavior.</p>
        <div class="hero-actions">
            <div class="hero-stat">
                <span class="hero-stat-label">Total Roles</span>
                <span class="hero-stat-value">{{ $roles->count() }}</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-label">Total Users</span>
                <span class="hero-stat-value">{{ $users->count() }}</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card section-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">Create Role</h5>
                    <div class="card-subtitle">Add a new access role for your team.</div>
                </div>
                <span class="section-chip"><i class="ti tabler-key"></i> Roles</span>
            </div>
            <div class="card-body">
                <form action="{{ route('roles.store') }}" method="POST" class="mb-4">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Role name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti tabler-user-star"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Manager" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Role</button>
                </form>

                <div class="table-panel table-responsive list-scroll" style="max-height: 320px; overflow-y: auto;">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Users</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr>
                                    <td>
                                        <span class="table-row-title">{{ $role->name }}</span>
                                        <span class="table-row-subtitle">{{ $role->slug }}</span>
                                    </td>
                                    <td><span class="badge bg-label-primary">{{ $role->users_count }}</span></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-secondary btn-icon edit-role-btn" data-id="{{ $role->id }}" data-name="{{ $role->name }}">
                                            <i class="ti tabler-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="ti tabler-key-off"></i></div>
                                            No roles found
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

        <div class="col-lg-8">
            <div class="card section-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">Create User</h5>
                    <div class="card-subtitle">Add team members and assign a role immediately.</div>
                </div>
                <span class="section-chip"><i class="ti tabler-user-plus"></i> Users</span>
            </div>
            <div class="card-body">
                <form action="{{ route('users.store') }}" method="POST" class="mb-4">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-user"></i></span>
                                <input type="text" name="name" class="form-control" placeholder="Enter user name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-mail"></i></span>
                                <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ti tabler-shield-check"></i></span>
                                <select name="role_id" class="form-select" required>
                                    <option value="" disabled selected>Select role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Create User</button>
                    </div>
                </form>

                <div class="table-panel table-responsive list-scroll" style="max-height: 320px; overflow-y: auto;">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <span class="table-row-title">{{ $user->name }}</span>
                                    </td>
                                    <td><span class="table-row-subtitle">{{ $user->email }}</span></td>
                                    <td><span class="badge bg-label-info">{{ $user->role->name ?? 'No Role' }}</span></td>
                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-secondary btn-icon edit-user-btn"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-role-id="{{ $user->role_id }}">
                                            <i class="ti tabler-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="ti tabler-users"></i></div>
                                            No users found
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
</div>

<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('roles.update') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_role_id">
                <div class="modal-body">
                    <label class="form-label">Role name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="ti tabler-key"></i></span>
                        <input type="text" name="name" id="edit_role_name" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.update') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_user_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti tabler-user"></i></span>
                            <input type="text" name="name" id="edit_user_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti tabler-mail"></i></span>
                            <input type="email" name="email" id="edit_user_email" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti tabler-shield"></i></span>
                            <select name="role_id" id="edit_user_role_id" class="form-select" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="ti tabler-lock-password"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editRoleModal = new bootstrap.Modal(document.getElementById('editRoleModal'));
        const editUserModal = new bootstrap.Modal(document.getElementById('editUserModal'));

        document.querySelectorAll('.edit-role-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('edit_role_id').value = this.dataset.id;
                document.getElementById('edit_role_name').value = this.dataset.name;
                editRoleModal.show();
            });
        });

        document.querySelectorAll('.edit-user-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('edit_user_id').value = this.dataset.id;
                document.getElementById('edit_user_name').value = this.dataset.name;
                document.getElementById('edit_user_email').value = this.dataset.email;
                document.getElementById('edit_user_role_id').value = this.dataset.roleId;
                editUserModal.show();
            });
        });
    });
</script>
@endpush

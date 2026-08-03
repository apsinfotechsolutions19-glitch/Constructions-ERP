@extends('backend.layouts.app')

@section('title', 'Customers')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-users-group"></i> Customer Module</span>
        <h1 class="hero-title">Customer registry with project linkage and account status control.</h1>
        <div class="hero-actions">
            <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="ti tabler-plus me-1"></i>New Customer</a>
        </div>
    </div>

    <div class="card section-card">
        <div class="card-body">
            <form class="row g-3 mb-4">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search code, company, contact">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                        <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-panel table-responsive">
                <table class="table align-middle" id="customersTable">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Projects</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td>
                                    <span class="table-row-title">{{ $customer->company_name }}</span>
                                    <span class="table-row-subtitle">{{ $customer->customer_code }}</span>
                                </td>
                                <td>
                                    <span class="table-row-title">{{ $customer->contact_person }}</span>
                                    <span class="table-row-subtitle">{{ $customer->email ?: $customer->phone }}</span>
                                </td>
                                <td><span class="pill">{{ $customer->projects_count }} project(s)</span></td>
                                <td><span class="badge bg-label-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($customer->status) }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="empty-state">No customers available.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
</div>
@endsection

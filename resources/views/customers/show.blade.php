@extends('backend.layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-building-skyscraper"></i> {{ $customer->customer_code }}</span>
        <h1 class="hero-title">{{ $customer->company_name }}</h1>
        <p class="hero-text mb-0">{{ $customer->address }}</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card section-card h-100">
                <div class="card-body">
                    <h5 class="card-title">Profile</h5>
                    <div class="table-row-title">{{ $customer->contact_person }}</div>
                    <div class="table-row-subtitle">{{ $customer->email }}</div>
                    <div class="table-row-subtitle">{{ $customer->phone }}</div>
                    <div class="mt-3"><span class="pill">{{ ucfirst($customer->status) }}</span></div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card section-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Projects</h5>
                </div>
                <div class="card-body">
                    <div class="table-panel table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Project</th><th>Status</th><th>Priority</th></tr></thead>
                            <tbody>
                                @forelse ($customer->projects as $project)
                                    <tr>
                                        <td>
                                            <span class="table-row-title">{{ $project->project_name }}</span>
                                            <span class="table-row-subtitle">{{ $project->project_number }}</span>
                                        </td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                                        <td>{{ ucfirst($project->priority) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3"><div class="empty-state">No projects linked to this customer.</div></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

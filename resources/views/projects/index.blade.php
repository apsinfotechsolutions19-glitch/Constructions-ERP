@extends('backend.layouts.app')

@section('title', 'Projects')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-building-warehouse"></i> Project Module</span>
        <h1 class="hero-title">Track the full construction approval lifecycle from request to closure.</h1>
        <div class="hero-actions"><a href="{{ route('projects.create') }}" class="btn btn-primary">New Project</a></div>
    </div>
    <div class="card section-card">
        <div class="card-body">
            <div class="table-panel table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Project</th><th>Customer</th><th>Budget</th><th>Status</th><th>Stage</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr>
                                <td><span class="table-row-title">{{ $project->project_name }}</span><span class="table-row-subtitle">{{ $project->project_number }}</span></td>
                                <td>{{ $project->customer?->company_name }}</td>
                                <td>{{ number_format($project->estimated_cost, 2) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $project->current_stage)) }}</td>
                                <td class="text-end"><a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary">View</a> <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="empty-state">No projects available.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $projects->links() }}</div>
        </div>
    </div>
</div>
@endsection

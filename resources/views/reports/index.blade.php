@extends('backend.layouts.app')

@section('title', 'Reports')

@section('content')
<div class="page-shell">
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-report-analytics"></i> Reports</span>
        <h1 class="hero-title">Project, budget, vendor, purchase, and GRN reporting with export actions.</h1>
        <div class="hero-actions">
            <a href="{{ route('reports.excel') }}" class="btn btn-primary">Export Excel</a>
            <a href="{{ route('reports.pdf') }}" class="btn btn-outline-primary">Export PDF</a>
        </div>
    </div>
    <div class="row g-4">
        @foreach ($cards as $label => $value)
            <div class="col-md-4">
                <div class="card section-card"><div class="card-body"><span class="hero-stat-label">{{ ucfirst($label) }}</span><span class="hero-stat-value">{{ is_numeric($value) ? number_format($value, 2) : $value }}</span></div></div>
            </div>
        @endforeach
    </div>
    <div class="card section-card mt-1">
        <div class="card-header"><h5 class="card-title mb-0">Latest Projects</h5></div>
        <div class="card-body">
            <div class="table-panel table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Project</th><th>Customer</th><th>Status</th><th>Stage</th></tr></thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr><td>{{ $project->project_name }}</td><td>{{ $project->customer?->company_name }}</td><td>{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td><td>{{ ucfirst(str_replace('_', ' ', $project->current_stage)) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

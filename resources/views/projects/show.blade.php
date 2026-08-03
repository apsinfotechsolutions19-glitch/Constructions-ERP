@extends('backend.layouts.app')

@section('title', 'Project Details')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-building-estate"></i> {{ $project->project_number }}</span>
        <h1 class="hero-title">{{ $project->project_name }}</h1>
        <p class="hero-text mb-0">{{ $project->customer?->company_name }} · {{ $project->location }}</p>
    </div>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card section-card h-100">
                <div class="card-body">
                    <h5 class="card-title">Overview</h5>
                    <p class="mb-2"><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</p>
                    <p class="mb-2"><strong>Current Stage:</strong> {{ ucfirst(str_replace('_', ' ', $project->current_stage)) }}</p>
                    <p class="mb-2"><strong>Estimated Cost:</strong> {{ number_format($project->estimated_cost, 2) }}</p>
                    <p class="mb-2"><strong>Priority:</strong> {{ ucfirst($project->priority) }}</p>
                    <p class="mb-0"><strong>Address:</strong> {{ $project->site_address }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card section-card">
                <div class="card-header"><h5 class="card-title mb-0">Approval History</h5></div>
                <div class="card-body">
                    <div class="table-panel table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Stage</th><th>Status</th><th>Actor</th><th>Remarks</th></tr></thead>
                            <tbody>
                                @forelse ($project->approvals as $approval)
                                    <tr>
                                        <td>{{ ucfirst(str_replace('_', ' ', $approval->stage)) }}</td>
                                        <td>{{ ucfirst($approval->status) }}</td>
                                        <td>{{ $approval->actor?->name }}</td>
                                        <td>{{ $approval->remarks }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4"><div class="empty-state">No approvals captured yet.</div></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card section-card">
                <div class="card-header"><h5 class="card-title mb-0">Daily Progress</h5></div>
                <div class="card-body">
                    <div class="table-panel table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Date</th><th>Task</th><th>Completion</th><th>Expenses</th></tr></thead>
                            <tbody>
                                @forelse ($project->progressReports as $report)
                                    <tr>
                                        <td>{{ optional($report->report_date)->format('d M Y') }}</td>
                                        <td>{{ $report->task }}</td>
                                        <td>{{ $report->completed_percent }}%</td>
                                        <td>{{ number_format($report->daily_expenses, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4"><div class="empty-state">No site progress reports yet.</div></td></tr>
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

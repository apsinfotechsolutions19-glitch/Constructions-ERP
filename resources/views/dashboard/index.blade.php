@extends('backend.layouts.app')

@section('title', 'Construction Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-layout-dashboard"></i> Admin Dashboard</span>
        <h1 class="hero-title">Construction approvals, budgets, procurement, and execution in one command center.</h1>
        <div class="hero-actions">
            <div class="hero-stat"><span class="hero-stat-label">Customers</span><span class="hero-stat-value">{{ $summary['total_customers'] }}</span></div>
            <div class="hero-stat"><span class="hero-stat-label">Projects</span><span class="hero-stat-value">{{ $summary['total_projects'] }}</span></div>
            <div class="hero-stat"><span class="hero-stat-label">Pending Approvals</span><span class="hero-stat-value">{{ $summary['pending_approvals'] }}</span></div>
            <div class="hero-stat"><span class="hero-stat-label">Completed</span><span class="hero-stat-value">{{ $summary['completed_projects'] }}</span></div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card section-card h-100">
                <div class="card-header"><h5 class="card-title mb-0">Monthly Projects</h5></div>
                <div class="card-body"><canvas id="projectsChart" height="120"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card section-card h-100">
                <div class="card-header"><h5 class="card-title mb-0">Approval Status Mix</h5></div>
                <div class="card-body"><canvas id="statusChart" height="180"></canvas></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card section-card">
                <div class="card-header"><h5 class="card-title mb-0">Cost Analysis</h5></div>
                <div class="card-body">
                    <div class="hero-stat mb-3"><span class="hero-stat-label">Allocated Budget</span><span class="hero-stat-value">{{ number_format($summary['allocated_budget'], 2) }}</span></div>
                    <div class="hero-stat"><span class="hero-stat-label">Actual Expenses</span><span class="hero-stat-value">{{ number_format($summary['actual_expenses'], 2) }}</span></div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card section-card">
                <div class="card-header"><h5 class="card-title mb-0">Recent Workflow Activity</h5></div>
                <div class="card-body">
                    <div class="table-panel table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Project</th><th>Stage</th><th>Status</th><th>Time</th></tr></thead>
                            <tbody>
                                @forelse ($recentApprovals as $approval)
                                    <tr>
                                        <td>{{ $approval->project_name }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $approval->stage)) }}</td>
                                        <td>{{ ucfirst($approval->status) }}</td>
                                        <td>{{ $approval->acted_at }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4"><div class="empty-state">No workflow actions recorded yet.</div></td></tr>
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

@push('scripts')
<script>
    new Chart(document.getElementById('projectsChart'), {
        type: 'line',
        data: {
            labels: @json($monthlyProjects->pluck('month')),
            datasets: [{label: 'Projects', data: @json($monthlyProjects->pluck('total')), borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.12)', tension: .35, fill: true}]
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($statusBreakdown->keys()),
            datasets: [{data: @json($statusBreakdown->values()), backgroundColor: ['#2563eb', '#14b8a6', '#f59e0b', '#ef4444', '#8b5cf6', '#0f172a']}]
        }
    });
</script>
@endpush

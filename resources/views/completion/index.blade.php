@extends('backend.layouts.app')

@section('title', 'Project Completion')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    @forelse ($projects as $project)
        <div class="card section-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">{{ $project->project_name }}</h5>
                @if($project->completion)<a href="{{ route('completion.pdf', $project) }}" class="btn btn-outline-primary">Download PDF</a>@endif
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('completion.store', $project) }}" class="row g-3">
                    @csrf
                    <div class="col-md-4"><label class="form-label">Final Cost</label><input type="number" step="0.01" class="form-control" name="final_cost" value="{{ optional($project->completion)->final_cost }}"></div>
                    <div class="col-md-4"><label class="form-label">Start Date</label><input type="date" class="form-control" name="start_date" value="{{ optional($project->start_date)->format('Y-m-d') }}"></div>
                    <div class="col-md-4"><label class="form-label">Completion Date</label><input type="date" class="form-control" name="completion_date" value="{{ optional(optional($project->completion)->completion_date)->format('Y-m-d') }}" required></div>
                    <div class="col-md-6"><label class="form-label">Project Summary</label><textarea class="form-control" name="project_summary" rows="3">{{ optional($project->completion)->project_summary }}</textarea></div>
                    <div class="col-md-6"><label class="form-label">Vendor Summary</label><textarea class="form-control" name="vendor_summary" rows="3">{{ optional($project->completion)->vendor_summary }}</textarea></div>
                    <div class="col-12 d-flex justify-content-end"><button class="btn btn-primary">Generate Completion Report</button></div>
                </form>
            </div>
        </div>
    @empty
        <div class="card section-card"><div class="card-body"><div class="empty-state">No projects available for completion reporting.</div></div></div>
    @endforelse
</div>
@endsection

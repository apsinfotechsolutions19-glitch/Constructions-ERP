@extends('backend.layouts.app')

@section('title', 'Site Manager')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    @forelse ($projects as $project)
        <div class="card section-card">
            <div class="card-header"><h5 class="card-title mb-0">{{ $project->project_name }} · Daily Progress</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('site-manager.store', $project) }}" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-3"><label class="form-label">Date</label><input type="date" class="form-control" name="report_date" required></div>
                    <div class="col-md-5"><label class="form-label">Task</label><input class="form-control" name="task" required></div>
                    <div class="col-md-2"><label class="form-label">Completed %</label><input type="number" class="form-control" name="completed_percent" max="100" min="0" required></div>
                    <div class="col-md-2"><label class="form-label">Labour</label><input type="number" class="form-control" name="labour_count"></div>
                    <div class="col-md-4"><label class="form-label">Weather</label><input class="form-control" name="weather"></div>
                    <div class="col-md-4"><label class="form-label">Equipment Used</label><input class="form-control" name="equipment_used"></div>
                    <div class="col-md-4"><label class="form-label">Daily Expenses</label><input type="number" step="0.01" class="form-control" name="daily_expenses"></div>
                    <div class="col-md-6"><label class="form-label">Photos</label><input type="file" class="form-control" name="photos[]" multiple></div>
                    <div class="col-md-6"><label class="form-label">Videos</label><input type="file" class="form-control" name="videos[]" multiple></div>
                    <div class="col-12"><label class="form-label">Remarks</label><textarea class="form-control" name="remarks" rows="2"></textarea></div>
                    <div class="col-12 d-flex justify-content-end"><button class="btn btn-primary">Submit Progress</button></div>
                </form>
            </div>
        </div>
    @empty
        <div class="card section-card"><div class="card-body"><div class="empty-state">No projects ready for site execution.</div></div></div>
    @endforelse
</div>
@endsection

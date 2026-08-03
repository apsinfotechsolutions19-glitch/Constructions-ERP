@extends('backend.layouts.app')

@section('title', 'Site Engineer')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card section-card">
                <div class="card-header"><h5 class="card-title mb-0">Create New Project Request</h5></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('site-engineer.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Project Name</label><input class="form-control" name="project_name" required></div>
                            <div class="col-md-6"><label class="form-label">Customer</label><select class="form-select" name="customer_id" required><option value="">Select</option>@foreach($customers as $customer)<option value="{{ $customer->id }}">{{ $customer->company_name }}</option>@endforeach</select></div>
                            <div class="col-md-6"><label class="form-label">Site Location</label><input class="form-control" name="site_location" required></div>
                            <div class="col-md-6"><label class="form-label">Estimated Cost</label><input type="number" step="0.01" class="form-control" name="estimated_cost" required></div>
                            <div class="col-md-6"><label class="form-label">Priority</label><select class="form-select" name="priority"><option>medium</option><option>low</option><option>high</option><option>critical</option></select></div>
                            <div class="col-md-6"><label class="form-label">Attachments</label><input type="file" name="attachments[]" class="form-control" multiple></div>
                            <div class="col-12"><label class="form-label">Material Requirements</label><textarea name="material_requirements" class="form-control" rows="3"></textarea></div>
                            <div class="col-12"><label class="form-label">Remarks</label><textarea name="remarks" class="form-control" rows="3"></textarea></div>
                        </div>
                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <button class="btn btn-outline-secondary" name="draft" value="1">Save Draft</button>
                            <button class="btn btn-primary">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card section-card h-100">
                <div class="card-header"><h5 class="card-title mb-0">My Requests</h5></div>
                <div class="card-body">
                    <div class="table-panel table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Project</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse ($projects as $project)
                                    <tr><td><span class="table-row-title">{{ $project->project_name }}</span><span class="table-row-subtitle">{{ $project->customer?->company_name }}</span></td><td>{{ ucfirst(str_replace('_', ' ', $project->status)) }}</td></tr>
                                @empty
                                    <tr><td colspan="2"><div class="empty-state">No requests submitted yet.</div></td></tr>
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

@extends('backend.layouts.app')

@section('title', 'Approvals')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-checkup-list"></i> {{ ucfirst(str_replace('_', ' ', $currentStage)) }}</span>
        <h1 class="hero-title">Pending workflow actions for your approval lane.</h1>
    </div>
    <div class="row g-4">
        @forelse ($projects as $project)
            <div class="col-12">
                <div class="card section-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between flex-wrap gap-3 mb-3">
                            <div>
                                <h5 class="mb-1">{{ $project->project_name }}</h5>
                                <div class="text-muted">{{ $project->project_number }} · {{ $project->customer?->company_name }}</div>
                            </div>
                            <div class="pill">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</div>
                        </div>
                        <form method="POST" action="{{ route('approvals.update', $project) }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="stage" value="{{ $currentStage }}">
                            <div class="col-md-3">
                                <label class="form-label">Action</label>
                                <select name="action" class="form-select">
                                    <option value="approved">Approve</option>
                                    <option value="revision">Request Revision</option>
                                    <option value="rejected">Reject</option>
                                </select>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label">Remarks</label>
                                <input type="text" name="remarks" class="form-control" placeholder="Approval remarks">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary w-100">Process</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="card section-card"><div class="card-body"><div class="empty-state">No pending approvals in your queue.</div></div></div></div>
        @endforelse
    </div>
</div>
@endsection

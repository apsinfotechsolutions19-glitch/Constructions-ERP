@extends('backend.layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="card section-card">
        <div class="card-header"><h5 class="card-title mb-0">Edit Project</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')
                @include('projects.partials.form')
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

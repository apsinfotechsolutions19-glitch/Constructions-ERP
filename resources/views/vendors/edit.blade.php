@extends('backend.layouts.app')

@section('title', 'Edit Vendor')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="card section-card">
        <div class="card-header"><h5 class="card-title mb-0">Edit Vendor</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('vendors.update', $vendor) }}">
                @csrf
                @method('PUT')
                @include('vendors.partials.form')
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary">Update Vendor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('backend.layouts.app')

@section('title', 'Create Customer')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="card section-card">
        <div class="card-header">
            <h5 class="card-title mb-1">Create Customer</h5>
            <div class="card-subtitle">Reusable CRM customer form with validation and status control.</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('customers.store') }}">
                @csrf
                @include('customers.partials.form')
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

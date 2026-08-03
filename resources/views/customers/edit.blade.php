@extends('backend.layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="card section-card">
        <div class="card-header">
            <h5 class="card-title mb-1">Edit Customer</h5>
            <div class="card-subtitle">{{ $customer->company_name }} details and account metadata.</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('customers.update', $customer) }}">
                @csrf
                @method('PUT')
                @include('customers.partials.form')
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button class="btn btn-primary">Update Customer</button>
                </div>
            </form>
            <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="mt-3">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger" onclick="return confirm('Delete this customer?')">Delete Customer</button>
            </form>
        </div>
    </div>
</div>
@endsection

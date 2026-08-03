@extends('backend.layouts.app')

@section('title', 'Profile')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="card section-card">
        <div class="card-header"><h5 class="card-title mb-0">My Profile</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" class="row g-4">
                @csrf
                <div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="name" value="{{ old('name', $user->name) }}" required></div>
                <div class="col-md-4"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required></div>
                <div class="col-md-4"><label class="form-label">Phone</label><input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" name="password"></div>
                <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" class="form-control" name="password_confirmation"></div>
                <div class="col-12"><div class="pill">{{ $user->role?->name }}</div></div>
                <div class="col-12 d-flex justify-content-end"><button class="btn btn-primary">Update Profile</button></div>
            </form>
        </div>
    </div>
</div>
@endsection

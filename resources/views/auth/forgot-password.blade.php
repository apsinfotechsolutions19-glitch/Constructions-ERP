@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="authentication-wrapper authentication-basic auth-shell">
    <div class="authentication-inner">
        <div class="auth-layout">
            <div class="card auth-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="brand-badge"><i class="ti tabler-mail-forward text-primary"></i></span>
                        <div>
                            <div class="soft-chip">Password Recovery</div>
                            <h4 class="auth-form-title mb-1">Reset account password</h4>
                        </div>
                    </div>
                    @include('shared.flash')
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="name@company.com" required>
                        </div>
                        <button class="btn btn-primary w-100">Send Reset Link</button>
                    </form>
                    <div class="mt-3 text-center"><a href="{{ route('login') }}">Back to login</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

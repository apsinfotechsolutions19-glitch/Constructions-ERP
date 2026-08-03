@extends('layouts.auth')

@section('title', 'Login')

@section('content')
@php
    $errorBag = session('errors');
    $emailError = $errorBag?->first('email');
    $passwordError = $errorBag?->first('password');
@endphp
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y auth-shell">
        <div class="authentication-inner py-6 w-100">
            <div class="auth-layout">
                <div class="card auth-card">
                    <div class="card-body">
                        <div class="app-brand justify-content-start px-0 pt-0 mb-4">
                            <a href="{{ route('login') }}" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">
                                    <span class="text-primary">
                                        <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z" fill="currentColor"/>
                                            <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z" fill="#161616"/>
                                            <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z" fill="#161616"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="app-brand-text demo text-heading fw-bold">APS ERP</span>
                            </a>
                        </div>

                        <h4 class="auth-form-title">Welcome back</h4>
                        <p class="auth-form-text">Sign in with your account to continue to the dashboard.</p>

                        @if (session('error'))
                            <div class="alert alert-danger mb-4" role="alert">{{ session('error') }}</div>
                        @endif

                        <form class="mb-4" action="{{ route('login.authenticate') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti tabler-mail"></i></span>
                                    <input
                                        type="email"
                                        class="form-control {{ $emailError ? 'is-invalid' : '' }}"
                                        id="email"
                                        name="email"
                                        value="{{ old('email', 'superadmin@gmail.com') }}"
                                        placeholder="Enter your email"
                                        autofocus>
                                </div>
                                @if ($emailError)
                                    <div class="invalid-feedback d-block">{{ $emailError }}</div>
                                @endif
                            </div>

                            <div class="mb-4 form-password-toggle">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="ti tabler-lock"></i></span>
                                    <input
                                        type="password"
                                        id="password"
                                        class="form-control {{ $passwordError ? 'is-invalid' : '' }}"
                                        name="password"
                                        placeholder="Enter your password"
                                        aria-describedby="password">
                                </div>
                                @if ($passwordError)
                                    <div class="invalid-feedback d-block">{{ $passwordError }}</div>
                                @endif
                            </div>

                            <div class="d-flex align-items-center justify-content-between my-4">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember" value="1">
                                    <label class="form-check-label" for="remember-me">Remember me</label>
                                </div>
                                <span class="soft-chip"><i class="ti tabler-shield-lock"></i> Secure Login</span>
                            </div>

                            <div class="mb-0">
                                <button class="btn btn-primary d-grid w-100" type="submit">Login to Dashboard</button>
                            </div>
                        </form>

                        <div class="auth-default-login mt-4">
                            <div class="small text-uppercase fw-semibold mb-2">Default Login</div>
                            <div class="fw-semibold">superadmin@gmail.com</div>
                            <div class="small">Password: 123456</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('backend.layouts.app')

@section('title', 'Access Denied')

@section('content')
<div class="page-shell">
    <div class="page-hero text-center">
        <span class="hero-kicker"><i class="ti tabler-lock"></i> Error 403</span>
        <h1 class="hero-title">You do not have access to this page.</h1>
        <p class="hero-text mb-0">This page is not assigned to your role. Contact your administrator if you need access.</p>
        <div class="hero-actions justify-content-center">
            <button type="button" class="btn btn-primary" onclick="history.back()">Go Back</button>
        </div>
    </div>
</div>
@endsection

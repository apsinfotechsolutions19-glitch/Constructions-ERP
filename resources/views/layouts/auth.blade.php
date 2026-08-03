<!doctype html>
<html lang="en" class="layout-wide customizer-hide" dir="ltr" data-skin="default" data-bs-theme="light" data-assets-path="{{ asset('erpteamp/assets') }}/" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'Login')</title>
    @include('common.common_css')
    <link rel="stylesheet" href="{{ asset('erpteamp/assets/vendor/css/pages/page-auth.css') }}">
    <style>
        :root {
            --aps-bg: #f6f8fc;
            --aps-text: #122033;
            --aps-text-muted: #64748b;
            --aps-title: #0f172a;
            --aps-primary: #2563eb;
            --aps-gradient-primary: linear-gradient(135deg, #2563eb 0%, #0f766e 100%);
            --aps-shadow-lg: 0 30px 70px rgba(15, 23, 42, 0.12);
            --aps-shadow-md: 0 18px 42px rgba(15, 23, 42, 0.08);
        }

        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            color: var(--aps-text);
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.15), transparent 28%),
                radial-gradient(circle at top right, rgba(15, 118, 110, 0.12), transparent 24%),
                linear-gradient(180deg, #fbfdff 0%, var(--aps-bg) 100%);
        }

        h1, h2, h3, h4, h5, h6,
        .app-brand-text {
            font-family: "Space Grotesk", sans-serif;
            letter-spacing: -0.03em;
            color: var(--aps-title);
        }

        .auth-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }

        .authentication-inner {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
        }

        .auth-layout {
            display: grid;
            grid-template-columns: minmax(0, 520px);
            gap: 0;
            align-items: stretch;
            justify-content: center;
        }

        .auth-card {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.76);
            box-shadow: var(--aps-shadow-lg);
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            min-width: 0;
        }

        .auth-card .card-body {
            padding: 2rem;
        }

        .auth-form-title {
            font-size: 1.8rem;
            margin-bottom: 0.45rem;
            line-height: 1.15;
        }

        .auth-form-text {
            color: var(--aps-text-muted);
            margin-bottom: 1.75rem;
        }

        .app-brand-logo,
        .brand-badge {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.16), rgba(15, 118, 110, 0.14));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.7);
        }

        .app-brand-text {
            font-size: 1.45rem;
        }

        .form-label {
            margin-bottom: 0.55rem;
            font-weight: 700;
            color: var(--aps-title);
        }

        .form-control,
        .form-select,
        .input-group-text {
            min-height: 54px;
            border-radius: 15px;
            border-color: rgba(148, 163, 184, 0.28);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus,
        .form-select:focus,
        .input-group:focus-within .input-group-text {
            border-color: rgba(37, 99, 235, 0.45);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .input-group > .form-control,
        .input-group > .form-select {
            border-left: 0;
        }

        .input-group-text {
            color: var(--aps-primary);
        }

        .btn {
            border-radius: 14px;
            font-weight: 700;
            box-shadow: none;
        }

        .btn-primary {
            background: var(--aps-gradient-primary);
            border-color: transparent;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.2);
        }

        .soft-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            background: rgba(37, 99, 235, 0.08);
            color: var(--aps-primary);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .auth-default-login {
            padding: 1rem 1.1rem;
            border-radius: 18px;
            background: rgba(37, 99, 235, 0.06);
            border: 1px solid rgba(37, 99, 235, 0.1);
            color: var(--aps-text);
        }

        .authentication-wrapper::before,
        .authentication-wrapper::after {
            content: "";
            position: fixed;
            z-index: -1;
            border-radius: 999px;
            filter: blur(18px);
        }

        .authentication-wrapper::before {
            width: 340px;
            height: 340px;
            top: 4rem;
            left: -5rem;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.16) 0%, rgba(37, 99, 235, 0) 72%);
        }

        .authentication-wrapper::after {
            width: 360px;
            height: 360px;
            right: -7rem;
            bottom: 1rem;
            background: radial-gradient(circle, rgba(15, 118, 110, 0.16) 0%, rgba(15, 118, 110, 0) 72%);
        }

        @media (max-width: 767.98px) {
            .auth-card {
                border-radius: 20px;
            }

            .auth-card .card-body {
                padding: 1.2rem;
            }
        }
    </style>
</head>
<body>
    @yield('content')

    @include('common.common_js')
    <script src="{{ asset('erpteamp/assets/js/pages-auth.js') }}"></script>
    @stack('scripts')
</body>
</html>

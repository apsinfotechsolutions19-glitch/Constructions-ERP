<!doctype html>
<html lang="en" class="layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr" data-skin="default" data-bs-theme="light" data-assets-path="{{ asset('erpteamp/assets') }}/" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @include('common.common_css')
    <style>
        :root {
            --aps-bg: #f6f8fc;
            --aps-surface: rgba(255, 255, 255, 0.82);
            --aps-border: rgba(148, 163, 184, 0.22);
            --aps-text: #122033;
            --aps-text-muted: #64748b;
            --aps-title: #0f172a;
            --aps-primary: #2563eb;
            --aps-gradient-primary: linear-gradient(135deg, #2563eb 0%, #0f766e 100%);
            --aps-gradient-soft: linear-gradient(180deg, rgba(255, 255, 255, 0.94) 0%, rgba(248, 250, 252, 0.88) 100%);
            --aps-gradient-hero: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(15, 118, 110, 0.08));
            --aps-radius-xl: 28px;
            --aps-radius-lg: 22px;
            --aps-shadow-md: 0 18px 42px rgba(15, 23, 42, 0.08);
            --aps-shadow-sm: 0 10px 24px rgba(15, 23, 42, 0.06);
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
        .app-brand-text,
        .hero-title,
        .navbar .fw-medium {
            font-family: "Space Grotesk", sans-serif;
            letter-spacing: -0.03em;
            color: var(--aps-title);
        }

        .layout-page,
        .content-wrapper,
        .bg-navbar-theme,
        .bg-footer-theme {
            background: transparent !important;
        }

        @media (min-width: 1400px) {
            .container-xxl,
            .container-xl,
            .container-lg,
            .container-md,
            .container-sm,
            .container {
                max-width: 1680px;
            }
        }

        #layout-menu {
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.16), transparent 26%),
                linear-gradient(180deg, #ffffff 0%, #f7faff 100%) !important;
            backdrop-filter: blur(18px);
            border-right: 1px solid rgba(148, 163, 184, 0.14);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        }

        #layout-menu .app-brand {
            padding: 1.15rem 1.35rem 1rem;
        }

        #layout-menu .app-brand-link {
            gap: 0.85rem;
        }

        #layout-menu .app-brand-logo {
            width: 3rem;
            height: 3rem;
            border-radius: 1rem;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.18), rgba(14, 165, 233, 0.16));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.85);
            margin-right: 0;
        }

        #layout-menu .app-brand-text {
            font-family: "Space Grotesk", sans-serif;
            font-size: 1.45rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.03em;
        }

        #layout-menu .menu-inner-shadow {
            background: linear-gradient(rgba(255, 255, 255, 0.98) 44%, rgba(255, 255, 255, 0.14) 92%, rgba(255, 255, 255, 0));
        }

        #layout-menu .menu-inner {
            padding: 0 0.9rem 1rem;
        }

        #layout-menu .menu-vertical .menu-item {
            margin-bottom: 0.3rem;
        }

        #layout-menu .menu-vertical .menu-link {
            position: relative;
            border-radius: 1rem;
            min-height: 3rem;
            padding: 0.65rem 0.95rem;
            color: #475569;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 0.9375rem;
            font-weight: 500;
            transition: all 0.2s ease;
            box-shadow: none;
            background: transparent;
        }

        #layout-menu .menu-vertical .menu-link div[data-i18n] {
            line-height: 1.45;
        }

        #layout-menu .menu-vertical .menu-toggle::after {
            color: #64748b;
            font-size: 0.82rem;
        }

        #layout-menu .menu-vertical .menu-link .menu-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            color: #475569;
            margin-right: 0.85rem;
        }

        #layout-menu .menu-vertical .menu-link .menu-icon.ti {
            width: 1.1rem;
            height: 1.1rem;
            min-width: 1.1rem;
            min-height: 1.1rem;
            position: relative;
            background: none;
            background-color: currentColor;
            -webkit-mask-size: 100% 100%;
            mask-size: 100% 100%;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            -webkit-mask-position: center;
            mask-position: center;
            overflow: visible;
            z-index: 1;
        }

        #layout-menu .menu-vertical .menu-link .menu-icon.ti::after {
            display: none;
        }

        #layout-menu .menu-header {
            margin: 1.4rem 0 0.65rem;
            padding: 0 0.95rem;
        }

        #layout-menu .menu-header.small .menu-header-text {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #94a3b8;
            text-transform: uppercase;
        }

        #layout-menu .menu-header::before,
        #layout-menu .menu-header::after {
            display: none;
        }

        #layout-menu .badge.rounded-pill {
            font-size: 0.76rem;
            font-weight: 700;
            min-width: 1.9rem;
            height: 1.9rem;
            line-height: 1.9rem;
            padding: 0;
            box-shadow: 0 10px 20px rgba(255, 76, 81, 0.18);
        }

        #layout-menu .menu-vertical .menu-item.active > .menu-link,
        #layout-menu .menu-vertical .menu-item.open > .menu-link,
        #layout-menu .menu-vertical .menu-link:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(14, 165, 233, 0.1));
            color: #0f172a;
            transform: none;
        }

        #layout-menu .menu-vertical .menu-item.active > .menu-link {
            background: linear-gradient(135deg, rgba(219, 234, 254, 0.96), rgba(224, 242, 254, 0.95));
            box-shadow: inset 0 0 0 1px rgba(99, 102, 241, 0.1), 0 10px 24px rgba(15, 23, 42, 0.05);
            font-weight: 700;
            padding-left: 1.55rem;
        }

        #layout-menu .menu-vertical .menu-item.active > .menu-link::before {
            content: "";
            position: absolute;
            left: 0.7rem;
            top: 50%;
            width: 0.42rem;
            height: 0.42rem;
            border-radius: 999px;
            background: #ffffff;
            transform: translateY(-50%);
            box-shadow: 0 0 0 0.14rem rgba(255, 255, 255, 0.28);
        }

        #layout-menu .menu-vertical .menu-item.active > .menu-link .menu-icon,
        #layout-menu .menu-vertical .menu-item.open > .menu-link .menu-icon,
        #layout-menu .menu-vertical .menu-link:hover .menu-icon {
            color: #2563eb;
            background: rgba(255, 255, 255, 0.72);
        }

        #layout-menu .menu-sub {
            padding-top: 0.35rem;
            padding-bottom: 0;
        }

        #layout-menu .menu-sub .menu-link {
            padding-left: 3.65rem !important;
            padding-right: 0.85rem !important;
            min-height: 2.2rem;
            font-size: 0.89rem;
            font-weight: 400;
            color: #64748b;
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0.85rem;
        }

        #layout-menu .menu-sub .menu-link::before {
            content: "";
            position: absolute;
            left: 2.45rem;
            top: 50%;
            width: 0.45rem;
            height: 0.45rem;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.7);
            transform: translateY(-50%);
        }

        #layout-menu .menu-sub .menu-item.active > .menu-link,
        #layout-menu .menu-sub .menu-link:hover {
            color: #2563eb;
            transform: none;
        }

        #layout-menu .menu-sub .menu-item.active > .menu-link::before,
        #layout-menu .menu-sub .menu-link:hover::before {
            background: #2563eb;
        }

        .layout-navbar {
            margin-top: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.72);
            background: rgba(255, 255, 255, 0.74) !important;
            backdrop-filter: blur(20px);
            box-shadow: var(--aps-shadow-sm);
            border-radius: 24px;
        }

        .navbar-page-meta {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .navbar-page-kicker {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--aps-primary);
        }

        .content-wrapper {
            padding-bottom: 1.5rem;
        }

        .container-p-y {
            padding-top: 1.35rem !important;
        }

        .page-shell {
            display: grid;
            gap: 1.5rem;
        }

        .page-hero {
            position: relative;
            overflow: hidden;
            border-radius: var(--aps-radius-xl);
            padding: 1.8rem;
            background: var(--aps-gradient-soft);
            border: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow: var(--aps-shadow-md);
        }

        .page-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--aps-gradient-hero);
            pointer-events: none;
        }

        .page-hero > * {
            position: relative;
            z-index: 1;
        }

        .hero-kicker,
        .section-chip,
        .pill,
        .soft-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.7);
            color: var(--aps-primary);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .hero-title {
            margin: 0.9rem 0 0.45rem;
            font-size: clamp(1.7rem, 2vw, 2.35rem);
            font-weight: 700;
        }

        .hero-text,
        .text-muted,
        .card-subtitle,
        .input-hint {
            color: var(--aps-text-muted) !important;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.25rem;
        }

        .hero-stat {
            min-width: 160px;
            padding: 1rem 1.15rem;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.05);
        }

        .hero-stat-label {
            display: block;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--aps-text-muted);
        }

        .hero-stat-value {
            display: block;
            margin-top: 0.35rem;
            font-family: "Space Grotesk", sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--aps-title);
        }

        .card {
            border: 1px solid rgba(255, 255, 255, 0.72);
            border-radius: var(--aps-radius-lg);
            background: var(--aps-surface);
            backdrop-filter: blur(14px);
            box-shadow: var(--aps-shadow-md);
        }

        .card-header,
        .card-footer,
        .modal-header,
        .modal-footer {
            border-color: rgba(148, 163, 184, 0.14);
        }

        .card-header {
            padding-top: 1.3rem;
            padding-bottom: 1rem;
        }

        .card-body {
            padding: 1.35rem;
        }

        .section-card {
            overflow: hidden;
        }

        .section-card .card-header {
            background: linear-gradient(180deg, rgba(248, 250, 252, 0.72), rgba(255, 255, 255, 0.32));
        }

        .section-card .card-title {
            margin-bottom: 0.15rem;
            font-size: 1.05rem;
            font-weight: 700;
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

        .btn-outline-primary {
            border-color: rgba(37, 99, 235, 0.18);
            color: var(--aps-primary);
            background: rgba(255, 255, 255, 0.76);
        }

        .btn-outline-secondary {
            border-color: rgba(148, 163, 184, 0.22);
            color: var(--aps-text);
            background: rgba(255, 255, 255, 0.74);
        }

        .btn-icon {
            width: 42px;
            height: 42px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .form-label {
            margin-bottom: 0.55rem;
            font-weight: 700;
            color: var(--aps-title);
        }

        .form-control,
        .form-select,
        .input-group-text {
            min-height: 50px;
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

        .table-panel {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(148, 163, 184, 0.12);
            background: rgba(255, 255, 255, 0.46);
        }

        .table {
            margin-bottom: 0;
        }

        .table:not(.table-dark) {
            --bs-table-bg: transparent;
            --bs-table-striped-bg: rgba(148, 163, 184, 0.035);
            --bs-table-hover-bg: rgba(37, 99, 235, 0.05);
        }

        .table thead th {
            padding-top: 1rem;
            padding-bottom: 1rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--aps-text-muted);
            border-bottom-width: 1px;
            white-space: nowrap;
        }

        .table td,
        .table th {
            vertical-align: middle;
            border-color: rgba(148, 163, 184, 0.1);
        }

        .table td {
            padding-top: 0.95rem;
            padding-bottom: 0.95rem;
        }

        .table-row-title {
            display: block;
            font-weight: 700;
            color: var(--aps-title);
        }

        .table-row-subtitle {
            display: block;
            margin-top: 0.2rem;
            font-size: 0.82rem;
            color: var(--aps-text-muted);
        }

        .code-pill,
        code {
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.06);
            color: var(--aps-title);
            font-size: 0.8rem;
        }

        .dropdown-menu,
        .modal-content {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 20px;
            box-shadow: var(--aps-shadow-md);
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.92);
        }

        .dropdown-item {
            border-radius: 10px;
        }

        .alert {
            border: 0;
            border-radius: 18px;
            box-shadow: var(--aps-shadow-sm);
        }

        .empty-state {
            padding: 2rem 1rem;
            text-align: center;
            color: var(--aps-text-muted);
        }

        .empty-state-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 1rem;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(37, 99, 235, 0.08);
            color: var(--aps-primary);
            font-size: 1.4rem;
        }

        @media (max-width: 767.98px) {
            .card,
            .section-card,
            .page-hero {
                border-radius: 20px;
            }

            .card-body,
            .page-hero {
                padding: 1.2rem;
            }

            .hero-actions {
                flex-direction: column;
            }

            .hero-stat {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical menu">
            <div class="app-brand demo">
                <a href="{{ route('dashboard') }}" class="app-brand-link">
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
                    <span class="app-brand-text demo menu-text fw-bold ms-3">APS ERP</span>
                </a>

                <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                    <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
                    <i class="icon-base ti tabler-x d-block d-xl-none"></i>
                </a>
            </div>

            <div class="menu-inner-shadow"></div>

            <ul class="menu-inner py-1">
                @forelse ($sidebarMenus as $menu)
                    @php
                        $menuItemsCount = $menu->menuItems->count();
                        $singleItem = $menuItemsCount === 1 ? $menu->menuItems->first() : null;
                        $menuUrls = $menu->menuItems->pluck('url')->map(fn ($url) => trim($url, '/'));
                        $menuActive = $menuUrls->contains(fn ($url) => request()->is($url === '' ? '/' : $url));
                        $renderAsDirectLink = $singleItem
                            && (
                                strcasecmp(trim($menu->name), trim($singleItem->name)) === 0
                                || trim($singleItem->url, '/') === 'dashboard'
                            );
                    @endphp
                    <li class="menu-item {{ $menuActive ? 'active open' : '' }}">
                        @if ($menuItemsCount > 0 && ! $renderAsDirectLink)
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <i class="menu-icon icon-base {{ $menu->menu_icon_name ?: 'ti tabler-menu-2' }}"></i>
                                <div data-i18n="{{ $menu->name }}">{{ $menu->name }}</div>
                            </a>
                            <ul class="menu-sub">
                                @foreach ($menu->menuItems as $item)
                                    @php
                                        $itemPath = trim($item->url, '/');
                                        $itemActive = request()->is($itemPath === '' ? '/' : $itemPath);
                                    @endphp
                                    <li class="menu-item {{ $itemActive ? 'active' : '' }}">
                                        <a href="{{ url($item->url) }}" class="menu-link">
                                            <div data-i18n="{{ $item->name }}">{{ $item->name }}</div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @elseif ($renderAsDirectLink)
                            @php
                                $itemPath = trim($singleItem->url, '/');
                                $itemActive = request()->is($itemPath === '' ? '/' : $itemPath);
                            @endphp
                            <a href="{{ url($singleItem->url) }}" class="menu-link {{ $itemActive ? 'active' : '' }}">
                                <i class="menu-icon icon-base {{ $menu->menu_icon_name ?: 'ti tabler-menu-2' }}"></i>
                                <div data-i18n="{{ $menu->name }}">{{ $menu->name }}</div>
                            </a>
                        @else
                            <a href="javascript:void(0);" class="menu-link">
                                <i class="menu-icon icon-base {{ $menu->menu_icon_name ?: 'ti tabler-menu-2' }}"></i>
                                <div data-i18n="{{ $menu->name }}">{{ $menu->name }}</div>
                            </a>
                        @endif
                    </li>
                @empty
                    <li class="menu-item active">
                        <a href="{{ route('dashboard') }}" class="menu-link">
                            <i class="menu-icon icon-base ti tabler-smart-home"></i>
                            <div data-i18n="Dashboard">Dashboard</div>
                        </a>
                    </li>
                @endforelse
                <li class="menu-item">
                    <a
                        href="javascript:void(0);"
                        class="menu-link"
                        onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                        <i class="menu-icon icon-base ti tabler-logout"></i>
                        <div data-i18n="Logout">Logout</div>
                    </a>
                    <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </aside>

        <div class="layout-page">
            <nav class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme px-4" id="layout-navbar">
                <div class="navbar-nav-right d-flex align-items-center justify-content-between w-100" id="navbar-collapse">
                    <div class="d-flex align-items-center">
                        <a class="nav-link layout-menu-toggle px-0 me-xl-6 d-xl-none" href="javascript:void(0)">
                            <i class="icon-base ti tabler-menu-2 icon-md"></i>
                        </a>
                        <div class="navbar-page-meta">
                            <span class="navbar-page-kicker">APS ERP Workspace</span>
                            <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
                        </div>
                    </div>
                    <div class="navbar-nav align-items-center">
                        <div class="nav-item dropdown-user dropdown">
                            <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                <div class="avatar avatar-online">
                                    <span class="avatar-initial rounded-circle bg-label-primary">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <div class="dropdown-item-text">
                                        <div class="fw-medium">{{ auth()->user()->name ?? 'User' }}</div>
                                        <small class="text-body-secondary">{{ auth()->user()->email ?? '' }}</small>
                                    </div>
                                </li>
                                <li><div class="dropdown-divider"></div></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="content-wrapper">
                <div class="container-fluid flex-grow-1 container-p-y px-4">
                    @yield('content')
                </div>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
    <div class="drag-target"></div>
</div>

@include('common.common_js')
@stack('scripts')
</body>
</html>

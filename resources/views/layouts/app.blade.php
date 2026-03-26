<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'CyberSec IRS') }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    @stack('styles')
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #1e1e2d; color: #fff; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); padding: 0.85rem 1rem; border-radius: 0.5rem; margin-bottom: 0.25rem; font-weight: 500; transition: all 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: rgba(255,255,255,.1); }
        .sidebar .nav-item i { width: 24px; text-align: center; }
        .topbar { background-color: #ffffff; padding: 1rem 1.75rem; border-bottom: 1px solid #eef0f8; }
        .main-content { width: 100%; max-height: 100vh; overflow-y: auto; }
        .card { border-radius: 0.75rem; }
    </style>
</head>
<body class="d-flex">

    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column flex-shrink-0 p-3 shadow-lg" style="width: 280px;">
        <a href="/" class="d-flex align-items-center mb-4 mb-md-0 me-md-auto text-white text-decoration-none px-2 mt-2">
            <div class="bg-primary rounded p-2 me-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-shield-check fs-4"></i>
            </div>
            <span class="fs-5 fw-bold tracking-tight">System IRS</span>
        </a>
        <hr class="border-secondary opacity-25 mt-4 mb-3">
        <ul class="nav nav-pills flex-column mb-auto">
            @if(auth()->user()->role->value === 'superadmin')
                <li class="nav-item">
                    <a href="{{ route('superadmin.dashboard') }}" class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill me-2"></i> Overview
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('superadmin.users.index') }}" class="nav-link {{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill me-2"></i> Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('superadmin.audit-logs.index') }}" class="nav-link {{ request()->routeIs('superadmin.audit-logs.index') ? 'active' : '' }}">
                        <i class="bi bi-journal-text me-2"></i> Audit Logs
                    </a>
                </li>
            @elseif(auth()->user()->role->value === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill me-2"></i> Overview
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.incidents.index') }}" class="nav-link {{ request()->routeIs('admin.incidents.*') ? 'active' : '' }}">
                        <i class="bi bi-shield-exclamation me-2"></i> All Incidents
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door-fill me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.incidents.index') }}" class="nav-link {{ request()->routeIs('user.incidents.*') ? 'active' : '' }}">
                        <i class="bi bi-card-list me-2"></i> My Incidents
                    </a>
                </li>
            @endif
        </ul>
        <div class="mt-auto">
            <div class="bg-dark rounded-3 p-3 mt-3 d-flex align-items-center border border-secondary border-opacity-25">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" alt="" width="38" height="38" class="rounded-circle me-3 border border-2 border-primary">
                <div class="overflow-hidden">
                    <strong class="d-block text-truncate text-white small">{{ auth()->user()->name }}</strong>
                    <span class="text-secondary small">{{ ucfirst(auth()->user()->role->value) }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-2 w-100">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 opacity-75"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="d-flex flex-column flex-grow-1 bg-light main-content p-0">
        <!-- Topbar -->
        <header class="topbar d-flex justify-content-between align-items-center shadow-sm">
            <h5 class="mb-0 fw-bold text-dark fs-4">@yield('title')</h5>
            <div class="d-flex align-items-center text-dark">
                <!-- Changed component styling inside for light topbar -->
                <x-notification-bell />
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-grow-1 p-4 p-md-5">
            <x-alert />
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS + Core Logic -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Placeholder: Initialize tooltips, popovers, polling
        });
    </script>
    @stack('scripts')
</body>
</html>

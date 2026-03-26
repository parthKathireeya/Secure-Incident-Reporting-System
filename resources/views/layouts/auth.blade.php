<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name', 'CyberSec IRS') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; display: flex; align-items: center; min-height: 100vh; justify-content: center; }
        .auth-card { width: 100%; max-width: 480px; border-radius: 1.25rem; box-shadow: 0 1rem 3rem rgba(0,0,0,0.1); border: none; }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="card auth-card overflow-hidden">
            <div class="card-header bg-primary text-white text-center py-5 border-0 rounded-top-4">
                <i class="bi bi-shield-lock-fill display-3 mb-3 d-block opacity-75"></i>
                <h3 class="fw-bold mb-0">System IRS</h3>
                <p class="mb-0 text-white-50">Incident Reporting Platform</p>
            </div>
            <div class="card-body p-4 p-md-5 bg-white">
                <h5 class="fw-bold text-center mb-4 text-dark">@yield('title')</h5>
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>

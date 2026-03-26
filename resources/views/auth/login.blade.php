@extends('layouts.auth')
@section('title', 'Sign In')

@section('content')
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label text-muted fw-bold">Email address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    
    <div class="mb-4">
        <label for="password" class="form-label text-muted fw-bold">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
            <input type="password" class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Enter password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-4 d-flex justify-content-between">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label text-muted" for="remember">Remember me</label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fs-5 fw-bold rounded-3">Sign In</button>
    
    <div class="mt-4 text-center">
        <span class="text-muted">Don't have an account?</span>
        <a href="{{ route('register') }}" class="text-decoration-none fw-bold ms-1">Sign up</a>
    </div>
</form>
@endsection

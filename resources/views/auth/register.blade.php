@extends('layouts.auth')
@section('title', 'Create Account')

@section('content')
<form action="{{ route('register') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label text-muted fw-bold">Full Name</label>
        <input type="text" class="form-control px-3 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label text-muted fw-bold">Email address</label>
        <input type="email" class="form-control px-3 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label text-muted fw-bold">Password</label>
        <input type="password" class="form-control px-3 @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Minimum 8 characters">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label text-muted fw-bold">Confirm Password</label>
        <input type="password" class="form-control px-3" id="password_confirmation" name="password_confirmation" required placeholder="Repeat password">
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fs-5 fw-bold rounded-3">Register</button>
    
    <div class="mt-4 text-center">
        <span class="text-muted">Already have an account?</span>
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold ms-1">Sign in</a>
    </div>
</form>
@endsection

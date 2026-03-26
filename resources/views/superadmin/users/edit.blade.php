@extends('layouts.app')
@section('title', 'Edit User')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('superadmin.dashboard')],
    ['label' => 'Users', 'url' => route('superadmin.users.index')],
    ['label' => 'Edit User', 'url' => '#']
]" />

<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('superadmin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-bold">Full Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label fw-bold">User Role</label>
                        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                            @foreach(\App\Enums\UserRole::cases() as $role)
                                <option value="{{ $role->value }}" {{ old('role', $user->role->value) === $role->value ? 'selected' : '' }}>{{ ucfirst($role->value) }}</option>
                            @endforeach
                        </select>
                        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">Change Password (Leave blank to keep current)</h6>

                    <div class="mb-4">
                        <label for="password" class="form-label text-muted fw-bold small">New Password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-5">
                        <label for="password_confirmation" class="form-label text-muted fw-bold small">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('superadmin.users.index') }}" class="btn btn-light fw-medium">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

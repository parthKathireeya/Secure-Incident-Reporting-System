@extends('layouts.app')
@section('title', 'Manage Users')

@section('content')
<div class="card shadow-sm border-0 rounded-4 mb-5">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">System Users</h5>
        <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary fw-medium"><i class="bi bi-person-plus me-1"></i> Add User</a>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-4 border-top">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td class="fw-medium">{{ $user->name }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->role->value === 'superadmin' ? 'bg-danger' : ($user->role->value === 'admin' ? 'bg-primary' : 'bg-secondary') }}">
                                    {{ ucfirst($user->role->value) }}
                                </span>
                            </td>
                            <td>
                                @if($user->is_blocked)
                                    <span class="badge bg-danger rounded-pill"><i class="bi bi-x-circle me-1"></i> Blocked</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3"><i class="bi bi-check-circle me-1"></i> Active</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group gap-2">
                                    <a href="{{ route('superadmin.users.edit', $user) }}" class="btn btn-sm btn-light text-secondary border shadow-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    
                                    @if($user->id !== auth()->id())
                                        @if($user->is_blocked)
                                            <form action="{{ route('superadmin.users.unblock', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light text-success border shadow-sm" title="Unblock"><i class="bi bi-unlock"></i></button>
                                            </form>
                                        @else
                                            <form action="{{ route('superadmin.users.block', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light text-warning border shadow-sm" title="Block" onclick="return confirm('Block this user?')"><i class="bi bi-lock"></i></button>
                                            </form>
                                        @endif
                                        
                                        <form action="{{ route('superadmin.users.destroy', $user) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger border shadow-sm" title="Delete" onclick="return confirm('Delete this user? This cannot be undone!')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection

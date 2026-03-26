@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Your Notifications</h5>
        @if($notifications->where('is_read', false)->count() > 0)
            <form action="{{ route('user.notifications.markAllRead') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-light text-primary fw-medium"><i class="bi bi-check2-all me-1"></i> Mark all as read</button>
            </form>
        @endif
    </div>
    <div class="card-body p-4">
        @if($notifications->isEmpty())
            <x-empty-state icon="bi-bell-slash" title="No Notifications" message="You're all caught up!" />
        @else
            <div class="list-group list-group-flush border-top">
                @foreach($notifications as $notification)
                    <div class="list-group-item py-3 px-0 border-bottom {{ $notification->is_read ? 'bg-transparent' : 'bg-primary bg-opacity-10 rounded px-3 mb-1 border-0' }}">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center flex-shrink-0" style="width: 40px; height: 40px;">
                                    <i class="bi bi-bell-fill"></i>
                                </div>
                                <div>
                                    <p class="mb-1 {{ $notification->is_read ? 'text-muted' : 'fw-bold text-dark' }}">
                                        {{ $notification->message }}
                                    </p>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            @if($notification->incident_id)
                                <a href="{{ route('user.incidents.show', $notification->incident_id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View Incident</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

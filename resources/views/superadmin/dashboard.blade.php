@extends('layouts.app')
@section('title', 'Super Admin Dashboard')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4"><x-stat-widget title="Total Users" :value="$superStats['total_users']" icon="bi-people" color="primary" /></div>
    <div class="col-md-4"><x-stat-widget title="Admins" :value="$superStats['total_admins']" icon="bi-person-badge" color="info" /></div>
    <div class="col-md-4"><x-stat-widget title="Blocked Users" :value="$superStats['blocked_users']" icon="bi-person-slash" color="danger" /></div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Recent Activity Logs</h5>
                <a href="{{ route('superadmin.audit-logs.index') }}" class="btn btn-outline-primary btn-sm">View All Logs</a>
            </div>
            <div class="card-body p-4">
                @if($recentAuditLogs->isEmpty())
                    <x-empty-state icon="bi-journal-x" title="No Logs" message="System activity will appear here." />
                @else
                    <div class="list-group list-group-flush border-top">
                        @foreach($recentAuditLogs as $log)
                            <div class="list-group-item px-0 py-3 border-bottom text-sm d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-dark">{{ $log->user?->name ?? 'System' }}</strong> 
                                    <span class="text-muted mx-1">performed</span> 
                                    <span class="badge bg-light text-secondary border">{{ $log->action }}</span>
                                    <span class="text-muted ms-2 small">on {{ class_basename($log->model_type) }} #{{ $log->model_id }}</span>
                                </div>
                                <span class="text-muted small">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

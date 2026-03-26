@extends('layouts.app')
@section('title', 'My Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <x-stat-widget title="Open Incidents" :value="$stats['open']" icon="bi-envelope-open" color="warning" />
    </div>
    <div class="col-md-4">
        <x-stat-widget title="In Progress" :value="$stats['in_progress']" icon="bi-arrow-repeat" color="info" />
    </div>
    <div class="col-md-4">
        <x-stat-widget title="Resolved" :value="$stats['resolved']" icon="bi-check-circle" color="success" />
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Recent Incidents</h5>
        <a href="{{ route('user.incidents.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Report New</a>
    </div>
    <div class="card-body p-4">
        @if($recentIncidents->isEmpty())
            <x-empty-state icon="bi-shield-check" title="All Clear" message="You haven't reported any incidents yet." />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentIncidents as $incident)
                            <tr>
                                <td>#{{ $incident->id }}</td>
                                <td class="fw-medium">{{ $incident->title }}</td>
                                <td>{{ $incident->category->value }}</td>
                                <td><x-badge-priority :priority="$incident->priority" /></td>
                                <td><x-badge-status :status="$incident->status" /></td>
                                <td class="text-muted">{{ $incident->incident_date->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('user.incidents.show', $incident) }}" class="btn btn-sm btn-light text-primary"><i class="bi bi-eye"></i> View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

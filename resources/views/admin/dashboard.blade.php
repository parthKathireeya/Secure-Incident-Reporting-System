@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <x-stat-widget title="Total Incidents" :value="$stats['total']" icon="bi-list-ul" color="primary" />
    </div>
    <div class="col-md-3">
        <x-stat-widget title="Open" :value="$stats['open']" icon="bi-envelope-open" color="warning" />
    </div>
    <div class="col-md-3">
        <x-stat-widget title="In Progress" :value="$stats['in_progress']" icon="bi-arrow-repeat" color="info" />
    </div>
    <div class="col-md-3">
        <x-stat-widget title="Resolved" :value="$stats['resolved']" icon="bi-check-circle" color="success" />
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 mt-5">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Recent Incidents</h5>
        <a href="{{ route('admin.incidents.index') }}" class="btn btn-outline-primary btn-sm">View All</a>
    </div>
    <div class="card-body p-4">
        @if($recentIncidents->isEmpty())
            <x-empty-state icon="bi-shield-check" title="All Clear" message="No incidents to manage." />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 border-top">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Reporter</th>
                            <th>Status</th>
                            <th>Assignee</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentIncidents as $incident)
                            <tr>
                                <td>#{{ $incident->id }}</td>
                                <td class="fw-medium">{{ str($incident->title)->limit(30) }}</td>
                                <td>{{ $incident->category->value }}</td>
                                <td>{{ $incident->reporter->name }}</td>
                                <td><x-badge-status :status="$incident->status" /></td>
                                <td>
                                    @if($incident->assignee)
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 25px; height: 25px; font-size: 0.75rem;">
                                                {{ substr($incident->assignee->name, 0, 1) }}
                                            </div>
                                            <span class="small">{{ $incident->assignee->name }}</span>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-dark border">Unassigned</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $incident->incident_date->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.incidents.show', $incident) }}" class="btn btn-sm btn-light text-primary"><i class="bi bi-eye"></i></a>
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

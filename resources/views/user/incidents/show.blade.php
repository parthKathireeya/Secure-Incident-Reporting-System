@extends('layouts.app')
@section('title', 'Incident Details')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('user.dashboard')],
    ['label' => 'Incidents', 'url' => route('user.incidents.index')],
    ['label' => 'Details', 'url' => '#']
]" />

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h3 class="fw-bold mb-2">{{ $incident->title }}</h3>
                        <p class="text-muted mb-0">Reported on {{ $incident->incident_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <x-badge-status :status="$incident->status" />
                    </div>
                </div>

                <div class="row g-4 mb-4 p-4 bg-light rounded-3">
                    <div class="col-md-4">
                        <span class="text-muted d-block small mb-1">Category</span>
                        <span class="fw-semibold">{{ $incident->category->value }}</span>
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted d-block small mb-1">Priority</span>
                        <x-badge-priority :priority="$incident->priority" />
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted d-block small mb-1">Status</span>
                        <span class="fw-semibold">{{ $incident->status->label() }}</span>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Description</h5>
                <div class="p-4 bg-light rounded-3 mb-4" style="white-space: pre-wrap;">{{ $incident->description }}</div>

                @if($incident->evidence_path)
                    <h5 class="fw-bold mb-3">Evidence</h5>
                    <div class="p-3 border rounded-3 d-flex align-items-center mb-4">
                        <i class="bi bi-file-earmark-text fs-3 text-muted me-3"></i>
                        <div class="flex-grow-1">
                            <span class="d-block fw-medium">Attached File</span>
                            <a href="{{ Storage::url($incident->evidence_path) }}" target="_blank" class="small text-decoration-none border-bottom border-primary">View/Download File</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold mb-0">Updates & Assignment</h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <span class="text-muted d-block small mb-1">Assigned Support Admin</span>
                    @if($incident->assignee)
                        <div class="d-flex align-items-center mt-2">
                            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 40px; height: 40px;">
                                {{ substr($incident->assignee->name, 0, 1) }}
                            </div>
                            <div>
                                <strong class="d-block">{{ $incident->assignee->name }}</strong>
                                <span class="small text-muted">Admin</span>
                            </div>
                        </div>
                    @else
                        <span class="fst-italic text-muted">Awaiting assignment</span>
                    @endif
                </div>

                @if($incident->resolved_at)
                    <div class="alert alert-success border-0 mb-0">
                        <i class="bi bi-check-circle-fill me-2"></i> Resolved on {{ $incident->resolved_at->format('M d, Y h:i A') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

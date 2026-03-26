@extends('layouts.app')
@section('title', 'Manage Incident #' . $incident->id)

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Incidents', 'url' => route('admin.incidents.index')],
    ['label' => 'Details', 'url' => '#']
]" />

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div>
                        <h3 class="fw-bold mb-1">{{ $incident->title }}</h3>
                        <p class="text-muted mb-0"><i class="bi bi-clock me-1"></i> Reported on {{ $incident->incident_date->format('M d, Y') }} by <strong class="text-dark">{{ $incident->reporter->name }}</strong></p>
                    </div>
                </div>

                <div class="row g-4 mb-4 p-4 bg-light rounded-3">
                    <div class="col-md-4">
                        <span class="text-muted d-block small mb-1 fw-bold text-uppercase tracking-wider">Category</span>
                        <span class="fw-semibold fs-6">{{ $incident->category->value }}</span>
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted d-block small mb-1 fw-bold text-uppercase tracking-wider">Priority</span>
                        <x-badge-priority :priority="$incident->priority" />
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted d-block small mb-1 fw-bold text-uppercase tracking-wider">Status</span>
                        <x-badge-status :status="$incident->status" />
                    </div>
                </div>

                <h5 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-text-paragraph text-primary me-2 fs-4"></i> Description</h5>
                <div class="p-4 border rounded-3 text-dark bg-white shadow-sm mb-4" style="white-space: pre-wrap; line-height: 1.6;">{{ $incident->description }}</div>

                @if($incident->evidence_path)
                    <h5 class="fw-bold mb-3">Evidence Attached</h5>
                    <div class="p-3 border rounded-3 d-flex align-items-center mb-4 bg-light">
                        <i class="bi bi-file-earmark-text fs-2 text-primary me-3"></i>
                        <div class="flex-grow-1">
                            <span class="d-block fw-bold text-dark">File Uploaded</span>
                            <a href="{{ Storage::url($incident->evidence_path) }}" target="_blank" class="small text-decoration-none border-bottom border-primary fw-medium">View / Download Protocol</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Update Status Card -->
        <div class="card shadow-sm border-0 rounded-4 mb-4 border-top border-primary border-4">
            <div class="card-header bg-white border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Update Status</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.incidents.update', $incident) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <select name="status" class="form-select border-0 shadow-sm bg-light">
                            @foreach(\App\Enums\IncidentStatus::cases() as $status)
                                <option value="{{ $status->value }}" {{ $incident->status->value === $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Update Status</button>
                </form>
            </div>
        </div>

        <!-- Assignment Card -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Assignment</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.incidents.assign', $incident) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <select name="assigned_to" class="form-select border-0 shadow-sm bg-light" required>
                            <option value="">Unassigned</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ $incident->assigned_to === $admin->id ? 'selected' : '' }}>{{ $admin->name }} ({{ ucfirst($admin->role->value) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100 fw-bold">Assign Incident</button>
                </form>
            </div>
        </div>

        <!-- Assignment History Card -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-bottom-0 pb-0 pt-4 px-4">
                <h6 class="fw-bold mb-0 text-muted text-uppercase tracking-wider small">Assignment History</h6>
            </div>
            <div class="card-body p-4">
                @if($incident->assignments->isEmpty())
                    <p class="text-muted small mb-0 fst-italic">No history.</p>
                @else
                    <ul class="list-unstyled mb-0 small">
                        @foreach($incident->assignments as $assignment)
                            <li class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                Assigned to <strong class="text-dark">{{ $assignment->assignee?->name ?? 'Deleted User' }}</strong>
                                <br><span class="text-muted" style="font-size: 0.8rem;">by {{ $assignment->assigner?->name ?? 'System' }} on {{ $assignment->created_at->format('M d, H:i') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

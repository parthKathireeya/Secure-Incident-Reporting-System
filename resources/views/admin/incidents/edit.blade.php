@extends('layouts.app')
@section('title', 'Inline Edit Status')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Incidents', 'url' => route('admin.incidents.index')],
    ['label' => 'Edit Status', 'url' => '#']
]" />

<div class="card shadow-sm border-0 rounded-4 mt-4" style="max-width: 600px;">
    <div class="card-body p-5">
        <h4 class="fw-bold mb-4">Update Status for #{{ $incident->id }}</h4>
        <form action="{{ route('admin.incidents.update', $incident) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="form-label fw-bold">Current Status</label>
                <div><x-badge-status :status="$incident->status" /></div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">New Status</label>
                <select name="status" class="form-select shadow-sm" required>
                    @foreach(\App\Enums\IncidentStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ $incident->status->value === $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.incidents.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

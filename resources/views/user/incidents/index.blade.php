@extends('layouts.app')
@section('title', 'My Incidents')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">All Reported Incidents</h5>
        <a href="{{ route('user.incidents.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Report New</a>
    </div>
    <div class="card-body p-4">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by title..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(\App\Enums\IncidentStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
            </div>
        </form>

        @if($incidents->isEmpty())
            <x-empty-state icon="bi-search" title="No results found" message="Try adjusting your filters or report a new incident." />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-4">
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
                        @foreach($incidents as $incident)
                            <tr>
                                <td>#{{ $incident->id }}</td>
                                <td class="fw-medium">{{ str($incident->title)->limit(40) }}</td>
                                <td>{{ $incident->category->value }}</td>
                                <td><x-badge-priority :priority="$incident->priority" /></td>
                                <td><x-badge-status :status="$incident->status" /></td>
                                <td class="text-muted">{{ $incident->incident_date->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('user.incidents.show', $incident) }}" class="btn btn-sm btn-light text-primary"><i class="bi bi-eye"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $incidents->withQueryString()->links() }}
        @endif
    </div>
</div>
@endsection

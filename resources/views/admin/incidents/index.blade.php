@extends('layouts.app')
@section('title', 'Manage Incidents')

@section('content')
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">All Reported Incidents</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.incidents.exportCsv', request()->all()) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-filetype-csv me-1"></i> Export CSV</a>
            <a href="{{ route('admin.incidents.exportPdf', request()->all()) }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-filetype-pdf me-1"></i> Export PDF</a>
        </div>
    </div>
    <div class="card-body p-4">
        <!-- Filter Form -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search title or details..." value="{{ request('search') }}">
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

        <form action="{{ route('admin.incidents.bulkAction') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-4">
                    <thead class="table-light">
                        <tr>
                            <th><input type="checkbox" class="form-check-input" id="selectAll"></th>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Reporter</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($incidents as $inc)
                            <tr>
                                <td><input type="checkbox" name="incident_ids[]" value="{{ $inc->id }}" class="form-check-input row-checkbox"></td>
                                <td>#{{ $inc->id }}</td>
                                <td class="fw-medium">{{ str($inc->title)->limit(40) }}</td>
                                <td>{{ $inc->category->value }}</td>
                                <td><x-badge-priority :priority="$inc->priority" /></td>
                                <td><x-badge-status :status="$inc->status" /></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center me-2 flex-shrink-0" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                            {{ substr($inc->reporter->name, 0, 1) }}
                                        </div>
                                        <div class="overflow-hidden">
                                            <span class="d-block text-truncate small" style="max-width: 120px;">{{ $inc->reporter->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted small">{{ $inc->incident_date->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.incidents.show', $inc) }}" class="btn btn-sm btn-light text-primary" title="View Details"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.incidents.edit', $inc) }}" class="btn btn-sm btn-light text-secondary" title="Update Status"><i class="bi bi-pencil"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded mt-3 border">
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-bold small text-muted">Bulk Actions:</span>
                    <select name="action_type" class="form-select border-0 shadow-sm form-select-sm" style="width: 200px;" required>
                        <option value="mark_resolved">Mark Selected as Resolved</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm px-3 fw-bold shadow-sm" onclick="return confirm('Are you sure you want to apply this bulk action?')">Apply</button>
                </div>
                <div>
                    {{ $incidents->withQueryString()->links() }}
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
            });
        }
    });
</script>
@endpush
@endsection

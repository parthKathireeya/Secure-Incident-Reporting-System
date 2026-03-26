@extends('layouts.app')
@section('title', 'Audit Logs')

@section('content')
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
        <h5 class="fw-bold mb-0">System Audit Trail</h5>
    </div>
    <div class="card-body p-0 mt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Resource</th>
                        <th>IP Address</th>
                        <th class="pe-4">Details</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @foreach($auditLogs as $log)
                        <tr>
                            <td class="ps-4 text-muted small">#{{ $log->id }}</td>
                            <td class="fw-medium text-nowrap">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                            <td>
                                @if($log->user)
                                    <div class="d-flex align-items-center">
                                        <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center me-2 flex-shrink-0" style="width: 24px; height: 24px; font-size: 0.65rem;">
                                            {{ substr($log->user->name, 0, 1) }}
                                        </div>
                                        <span class="small">{{ $log->user->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted fst-italic small">System</span>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border border-secondary border-opacity-25">{{ $log->action }}</span></td>
                            <td>
                                @if($log->model_type)
                                    <span class="text-primary small fw-medium">{{ class_basename($log->model_type) }} #{{ $log->model_id }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="font-monospace small text-muted">{{ $log->ip_address ?? '-' }}</td>
                            <td class="pe-4">
                                @if($log->old_values || $log->new_values)
                                    <button class="btn btn-sm btn-light text-secondary" data-bs-toggle="collapse" data-bs-target="#log-{{ $log->id }}">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                        @if($log->old_values || $log->new_values)
                            <tr class="collapse bg-light" id="log-{{ $log->id }}">
                                <td colspan="7" class="px-4 py-3">
                                    <div class="row g-4 font-monospace small">
                                        <div class="col-md-6">
                                            <strong class="d-block mb-1 text-danger">Old Values</strong>
                                            <div class="p-2 border rounded bg-white overflow-auto" style="max-height: 150px;">
                                                <pre class="mb-0">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <strong class="d-block mb-1 text-success">New Values</strong>
                                            <div class="p-2 border rounded bg-white overflow-auto" style="max-height: 150px;">
                                                <pre class="mb-0">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($auditLogs->hasPages())
        <div class="card-footer bg-white border-top-0 py-3 px-4">
            {{ $auditLogs->links() }}
        </div>
    @endif
</div>
@endsection

@props(['title', 'value', 'icon', 'color' => 'primary', 'trend' => null])
<div class="card h-100 border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="text-muted mb-2 fw-semibold">{{ $title }}</h6>
                <h3 class="mb-0 fw-bold">{{ $value }}</h3>
            </div>
            <div class="bg-{{ $color }} text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 54px; height: 54px;">
                <i class="bi {{ $icon }} fs-3"></i>
            </div>
        </div>
        @if($trend !== null)
            <div class="mt-3">
                <span class="text-{{ $trend >= 0 ? 'success' : 'danger' }} small fw-bold">
                    <i class="bi {{ $trend >= 0 ? 'bi-arrow-up' : 'bi-arrow-down' }}"></i> {{ abs($trend) }}
                </span>
                <span class="text-muted small">vs last period</span>
            </div>
        @endif
    </div>
</div>

@props(['status'])
@php
    $statusEnum = $status instanceof \App\Enums\IncidentStatus ? $status : \App\Enums\IncidentStatus::tryFrom($status);
    $color = $statusEnum ? $statusEnum->color() : 'secondary';
    $label = $statusEnum ? $statusEnum->label() : $status;
@endphp
<span class="badge bg-{{ $color }} rounded-pill">{{ $label }}</span>

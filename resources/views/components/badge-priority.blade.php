@props(['priority'])
@php
    $priorityEnum = $priority instanceof \App\Enums\IncidentPriority ? $priority : \App\Enums\IncidentPriority::tryFrom($priority);
    $color = $priorityEnum ? $priorityEnum->color() : 'secondary';
    $label = $priorityEnum ? $priorityEnum->value : $priority;
@endphp
<span class="badge bg-{{ $color }} rounded-pill">{{ $label }}</span>

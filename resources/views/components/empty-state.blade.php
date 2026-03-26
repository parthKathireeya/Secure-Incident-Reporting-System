@props(['icon', 'title', 'message'])
<div class="text-center py-5">
    <i class="bi {{ $icon }} text-muted opacity-50 mb-3 d-block" style="font-size: 4rem;"></i>
    <h4 class="fw-bold">{{ $title }}</h4>
    <p class="text-muted">{{ $message }}</p>
</div>

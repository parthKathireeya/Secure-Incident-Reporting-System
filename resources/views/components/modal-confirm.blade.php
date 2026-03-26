@props(['id', 'title', 'message', 'action', 'method' => 'POST', 'btnLabel' => 'Confirm', 'btnClass' => 'btn-primary'])
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ $action }}" method="POST">
                @csrf
                @if(in_array(strtoupper($method), ['PUT', 'PATCH', 'DELETE']))
                    @method($method)
                @endif
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="{{ $id }}Label">{{ $title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <p class="mb-0 fs-6 text-center text-muted">{{ $message }}</p>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn {{ $btnClass }}">{{ $btnLabel }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="nav-item dropdown px-2 position-relative">
    <a class="nav-link text-white dropdown-toggle hide-caret d-flex align-items-center" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell fs-5"></i>
        <span id="notif-count-badge" class="position-absolute top-25 start-75 translate-middle badge rounded-pill bg-danger" style="display: none; font-size: 0.65rem; padding: 0.25em 0.4em;">0</span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 px-2" aria-labelledby="notificationDropdown" style="min-width: 300px; max-height: 400px; overflow-y: auto;">
        <li><h6 class="dropdown-header fw-bold border-bottom pb-2 mb-2">Notifications</h6></li>
        <li class="p-2 text-center text-muted" id="notif-loading"><small>Loading...</small></li>
        <!-- Will be populated via JS or leave simple link to standard notifications page for brevity in prompt scope -->
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-center text-primary fw-semibold" href="{{ route('user.notifications.index') }}">View all notifications</a></li>
    </ul>
</div>

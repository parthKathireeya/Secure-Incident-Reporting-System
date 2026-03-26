<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User;
use App\Http\Controllers\Admin;
use App\Http\Controllers\SuperAdmin;

// ── Redirect root based on role ──────────────────────────────
Route::get('/', function () {
    if (!auth()->check()) return redirect()->route('login');
    return match(auth()->user()->role->value) {
        'superadmin' => redirect()->route('superadmin.dashboard'),
        'admin'      => redirect()->route('admin.dashboard'),
        default      => redirect()->route('user.dashboard'),
    };
});

// ── Auth (guests only) ───────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ── User ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:user', 'check.blocked'])
    ->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('incidents', User\IncidentController::class)->only(['index','create','store','show']);
        Route::get('/notifications', [User\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/unread-count', [User\NotificationController::class, 'unreadCount'])->name('notifications.unreadCount');
        Route::post('/notifications/mark-all-read', [User\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    });

// ── Admin ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin,superadmin', 'check.blocked'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('incidents', Admin\IncidentController::class)->except(['create','store']);
        Route::post('incidents/bulk-action',    [Admin\IncidentController::class, 'bulkAction'])->name('incidents.bulkAction');
        Route::get('incidents/export/csv',      [Admin\IncidentController::class, 'exportCsv'])->name('incidents.exportCsv');
        Route::get('incidents/export/pdf',      [Admin\IncidentController::class, 'exportPdf'])->name('incidents.exportPdf');
        Route::post('incidents/{incident}/assign', [Admin\IncidentController::class, 'assign'])->name('incidents.assign');
    });

// ── Super Admin ───────────────────────────────────────────────
Route::middleware(['auth', 'role:superadmin', 'check.blocked'])
    ->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperAdmin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', SuperAdmin\UserController::class);
        Route::post('users/{user}/block',   [SuperAdmin\UserController::class, 'block'])->name('users.block');
        Route::post('users/{user}/unblock', [SuperAdmin\UserController::class, 'unblock'])->name('users.unblock');
        Route::get('audit-logs',            [SuperAdmin\AuditLogController::class, 'index'])->name('audit-logs.index');
    });

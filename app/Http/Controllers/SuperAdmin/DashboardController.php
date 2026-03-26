<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\DashboardAnalyticsService;
use App\Models\AuditLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardAnalyticsService $analyticsService
    ) {}

    public function index(): View
    {
        $stats = $this->analyticsService->getAdminStats();
        $superStats = $this->analyticsService->getSuperAdminStats();
        $recentAuditLogs = AuditLog::with('user')->latest()->take(10)->get();
        
        return view('superadmin.dashboard', compact('stats', 'superStats', 'recentAuditLogs'));
    }
}

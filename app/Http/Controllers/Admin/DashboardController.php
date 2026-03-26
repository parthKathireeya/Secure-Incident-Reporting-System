<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardAnalyticsService;
use App\Repositories\Interfaces\IncidentRepositoryInterface;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardAnalyticsService $analyticsService,
        private IncidentRepositoryInterface $incidentRepository
    ) {}

    public function index(): View
    {
        $stats = $this->analyticsService->getAdminStats();
        $recentIncidents = $this->incidentRepository->getAllWithFilters([])->take(10);
        
        return view('admin.dashboard', compact('stats', 'recentIncidents'));
    }
}

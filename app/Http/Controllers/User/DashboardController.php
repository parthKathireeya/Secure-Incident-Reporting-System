<?php

namespace App\Http\Controllers\User;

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
        $stats = $this->analyticsService->getUserStats(auth()->id());
        $recentIncidents = $this->incidentRepository->getByUser(auth()->id(), [])->take(5);

        return view('user.dashboard', compact('stats', 'recentIncidents'));
    }
}

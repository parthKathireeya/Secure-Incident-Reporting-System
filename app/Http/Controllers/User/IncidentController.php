<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Incident\StoreIncidentRequest;
use App\Models\Incident;
use App\Repositories\Interfaces\IncidentRepositoryInterface;
use App\Services\IncidentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncidentController extends Controller
{
    public function __construct(
        private IncidentService $incidentService,
        private IncidentRepositoryInterface $incidentRepository
    ) {}

    public function index(Request $request): View
    {
        $incidents = $this->incidentRepository->getByUser(auth()->id(), $request->all());
        return view('user.incidents.index', compact('incidents'));
    }

    public function create(): View
    {
        return view('user.incidents.create');
    }

    public function store(StoreIncidentRequest $request): RedirectResponse
    {
        try {
            $this->incidentService->createIncident($request->validated(), auth()->user());
            return redirect()->route('user.incidents.index')
                             ->with('success', 'Incident reported successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to submit incident. Please try again.')->withInput();
        }
    }

    public function show(Incident $incident): View
    {
        abort_unless($incident->user_id === auth()->id(), 403);
        $incident->load('assignments.assignee');
        return view('user.incidents.show', compact('incident'));
    }
}

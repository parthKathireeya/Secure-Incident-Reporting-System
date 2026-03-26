<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Incident\UpdateIncidentRequest;
use App\Models\Incident;
use App\Models\User;
use App\Repositories\Interfaces\IncidentRepositoryInterface;
use App\Services\IncidentService;
use App\Services\ExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncidentController extends Controller
{
    public function __construct(
        private IncidentService $incidentService,
        private IncidentRepositoryInterface $incidentRepository,
        private ExportService $exportService
    ) {}

    public function index(Request $request): View
    {
        $incidents = $this->incidentRepository->getAllWithFilters($request->all());
        $admins = User::whereIn('role', [\App\Enums\UserRole::Admin->value, \App\Enums\UserRole::SuperAdmin->value])->get();
        return view('admin.incidents.index', compact('incidents', 'admins'));
    }

    public function show(Incident $incident): View
    {
        $incident->load('reporter', 'assignee', 'assignments.assignee', 'assignments.assigner');
        $admins = User::whereIn('role', [\App\Enums\UserRole::Admin->value, \App\Enums\UserRole::SuperAdmin->value])->get();
        return view('admin.incidents.show', compact('incident', 'admins'));
    }

    public function edit(Incident $incident): View
    {
        return view('admin.incidents.edit', compact('incident'));
    }

    public function update(UpdateIncidentRequest $request, Incident $incident): RedirectResponse
    {
        $this->incidentService->updateStatus($incident, $request->validated()['status'], auth()->user());
        return redirect()->route('admin.incidents.show', $incident)->with('success', 'Status updated.');
    }

    public function assign(Request $request, Incident $incident): RedirectResponse
    {
        $request->validate(['assigned_to' => 'required|exists:users,id']);
        $this->incidentService->assignIncident($incident, $request->assigned_to, auth()->user());
        return back()->with('success', 'Incident assigned successfully.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $request->validate(['incident_ids' => 'required|array']);
        $count = $this->incidentService->bulkResolve($request->incident_ids, auth()->user());
        return back()->with('success', "$count incidents resolved.");
    }

    public function exportCsv(Request $request)
    {
        $incidents = $this->incidentRepository->getAllWithFilters($request->all());
        return $this->exportService->exportCsv(collect($incidents->items()));
    }

    public function exportPdf(Request $request)
    {
        $incidents = $this->incidentRepository->getAllWithFilters($request->all());
        return $this->exportService->exportPdf(collect($incidents->items()));
    }
}

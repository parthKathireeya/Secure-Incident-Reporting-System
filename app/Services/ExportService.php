<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ExportService
{
    public function exportCsv(Collection $incidents): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="incidents-' . now()->format('Y-m-d') . '.csv"',
        ];

        return response()->streamDownload(function () use ($incidents) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID','Title','Category','Priority','Status','Reporter','Assigned To','Date','Resolved At']);
            foreach ($incidents as $incident) {
                fputcsv($handle, [
                    $incident->id,
                    $incident->title,
                    $incident->category->value,
                    $incident->priority->value,
                    $incident->status->value,
                    $incident->reporter->name,
                    $incident->assignee?->name ?? 'Unassigned',
                    $incident->incident_date->format('Y-m-d'),
                    $incident->resolved_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }
            fclose($handle);
        }, 'incidents-' . now()->format('Y-m-d') . '.csv', $headers);
    }

    public function exportPdf(Collection $incidents): Response
    {
        $pdf = Pdf::loadView('exports.incidents-pdf', compact('incidents'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('incidents-' . now()->format('Y-m-d') . '.pdf');
    }
}

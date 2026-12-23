<?php

namespace App\Http\Controllers\Admin;

use App\Exports\InventoryReportExport;
use App\Http\Controllers\Controller;
use App\Models\Technician;
use App\Services\InventoryReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(private readonly InventoryReportService $reportService) {}

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $reportTypes = InventoryReportService::reportTypes();
        $technicians = Technician::query()->withTrashed()->orderBy('name')->get();
        $report = $this->reportService->build($filters['report_type'], $filters);

        return view('admin.reports.index', compact('filters', 'reportTypes', 'technicians', 'report'));
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $this->extractFilters($request);
        $report = $this->reportService->build($filters['report_type'], $filters);
        $filename = Str::slug($filters['report_type']) . '-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new InventoryReportExport($report['columns'], $report['rows']),
            $filename
        );
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $this->extractFilters($request);
        $report = $this->reportService->build($filters['report_type'], $filters);
        $filename = Str::slug($filters['report_type']) . '-' . now()->format('Ymd-His') . '.pdf';

        $pdf = Pdf::loadView('admin.reports.pdf', compact('report', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFilters(Request $request): array
    {
        $validTypes = array_keys(InventoryReportService::reportTypes());
        $reportType = (string) $request->input('report_type', 'tools_inventory');
        if (! in_array($reportType, $validTypes, true)) {
            $reportType = 'tools_inventory';
        }

        return [
            'report_type' => $reportType,
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
            'technician_id' => $request->integer('technician_id') ?: null,
            'item_kind' => in_array($request->input('item_kind'), ['tool', 'material'], true) ? $request->input('item_kind') : null,
            'status' => $request->input('status'),
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\ExcelReportExporter;
use App\Services\FinancialReportService;
use Illuminate\Http\Request;
use App\Traits\ExportsCsv;

class RetainedEarningsController extends Controller
{
    use ExportsCsv;

    public function index(Request $request, FinancialReportService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $data = $service->generateRetainedEarnings($month, $year);

        return view('reports.retained_earnings', [
            'period' => ['month' => $month, 'year' => $year],
            'retained_earnings_rows' => $data['rows'] ?? [],
        ]);
    }

    public function exportCsv(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateRetainedEarnings($month, $year);

        $rows = [];
        foreach ($data['rows'] as $r) {
            $rows[] = [
                'account_name' => $r['account_name'] ?? 'Retained Earnings',
                'amount' => number_format($r['amount'] ?? 0, 2, '.', ''),
            ];
        }

        return $this->streamCsv($rows, ['Account Name', 'Amount'], "retained_earnings_{$year}_{$month}.csv");
    }

    public function exportXlsx(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateRetainedEarnings($month, $year);

        $rows = [];
        foreach ($data['rows'] as $r) {
            $rows[] = [
                'type' => 'data',
                'cells' => [
                    $r['account_name'] ?? 'Retained Earnings',
                    (float) ($r['amount'] ?? 0),
                ],
            ];
        }

        return app(ExcelReportExporter::class)->download([
            'filename' => "retained_earnings_{$year}_{$month}.xlsx",
            'title' => 'Retained Earnings Statement',
            'period' => date('F Y', mktime(0, 0, 0, $month, 1, $year)),
            'headers' => ['Account Name', 'Amount'],
            'rows' => $rows,
        ]);
    }
}

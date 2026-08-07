<?php

namespace App\Http\Controllers;

use App\Services\CashFlowService;
use Illuminate\Http\Request;
use App\Traits\ExportsCsv;

class CashFlowController extends Controller
{
    use ExportsCsv;

    public function index(Request $request, CashFlowService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $cashFlow = $service->generateCashFlow($month, $year);

        return view('reports.cash_flow', [
            'period' => ['month' => $month, 'year' => $year],
            'sections' => $cashFlow['sections'] ?? [],
            'net_cash_change' => $cashFlow['net_cash_change'] ?? 0,
            'net_activities' => $cashFlow['net_activities'] ?? 0,
        ]);
    }

    public function exportCsv(Request $request, CashFlowService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $cashFlow = $service->generateCashFlow($month, $year);

        $csvRows = [];
        foreach ($cashFlow['sections'] as $section) {
            foreach ($section['rows'] as $r) {
                $csvRows[] = [
                    $section['section'] ?? '',
                    $r['account_name'] ?? '',
                    number_format($r['debit'] ?? 0, 2, '.', ''),
                    number_format($r['credit'] ?? 0, 2, '.', ''),
                    number_format($r['net'] ?? 0, 2, '.', ''),
                ];
            }
            $csvRows[] = [
                $section['section'] ?? '',
                'Section total',
                '',
                '',
                number_format($section['total'] ?? 0, 2, '.', ''),
            ];
        }
        $csvRows[] = [
            '',
            'Net cash flow (Operating + Investing + Financing)',
            '',
            '',
            number_format($cashFlow['net_activities'] ?? 0, 2, '.', ''),
        ];

        return $this->streamCsv($csvRows, ['Section', 'Account Name', 'Debit', 'Credit', 'Net'], "cash_flow_{$year}_{$month}.csv");
    }
}

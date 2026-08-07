<?php

namespace App\Http\Controllers;

use App\Services\ExcelReportExporter;
use App\Services\FinancialReportService;
use Illuminate\Http\Request;
use App\Traits\ExportsCsv;

class FinancialReportController extends Controller
{
    use ExportsCsv;

    public function index(Request $request)
    {
        return view('reports.index');
    }

    private function periodLabel(int $month, int $year): string
    {
        return date('F Y', mktime(0, 0, 0, $month, 1, $year));
    }

    private function excel(): ExcelReportExporter
    {
        return app(ExcelReportExporter::class);
    }

    public function trialBalance(Request $request, FinancialReportService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $data = $service->generateTrialBalance($month, $year);

        return view('reports.trial_balance', $data);
    }

    public function exportTrialBalanceCsv(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateTrialBalance($month, $year);

        $rows = [];
        foreach ($data['accounts'] as $acc) {
            $rows[] = [
                'code' => $acc['account']->code_gl_account ?? '',
                'title' => $acc['account']->title_gl_account ?? '',
                'debit' => number_format($acc['debit'], 2, '.', ''),
                'credit' => number_format($acc['credit'], 2, '.', ''),
                'balance' => number_format($acc['balance'], 2, '.', ''),
            ];
        }

        return $this->streamCsv($rows, ['Account Code', 'Account Title', 'Debit', 'Credit', 'Balance'], "trial_balance_{$year}_{$month}.csv");
    }

    public function exportTrialBalanceXlsx(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateTrialBalance($month, $year);

        $rows = [];
        foreach ($data['accounts'] as $acc) {
            $rows[] = [
                'type' => 'data',
                'cells' => [
                    $acc['account']->code_gl_account ?? '',
                    $acc['account']->title_gl_account ?? '',
                    (float) $acc['debit'],
                    (float) $acc['credit'],
                    (float) $acc['balance'],
                ],
            ];
        }
        $totals = $data['totals'] ?? ['debit' => 0, 'credit' => 0];
        $rows[] = [
            'type' => 'total',
            'cells' => [
                'TOTALS',
                '',
                (float) ($totals['debit'] ?? 0),
                (float) ($totals['credit'] ?? 0),
                (float) (($totals['debit'] ?? 0) - ($totals['credit'] ?? 0)),
            ],
        ];

        return $this->excel()->download([
            'filename' => "trial_balance_{$year}_{$month}.xlsx",
            'title' => 'Trial Balance',
            'period' => $this->periodLabel($month, $year),
            'headers' => ['Account Code', 'Account Title', 'Debit', 'Credit', 'Balance'],
            'rows' => $rows,
        ]);
    }

    public function incomeStatement(Request $request, FinancialReportService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $data = $service->generateIncomeStatement($month, $year);

        return view('reports.income_statement', $data);
    }

    public function exportIncomeStatementCsv(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateIncomeStatement($month, $year);

        $rows = [];
        $rows[] = ['REVENUES', '', ''];
        foreach ($data['revenues'] as $rev) {
            $rows[] = [
                'code' => $rev['account']->code_gl_account ?? '',
                'title' => $rev['account']->title_gl_account ?? '',
                'amount' => number_format($rev['amount'], 2, '.', ''),
            ];
        }
        $rows[] = ['Total Revenues', '', number_format($data['total_revenue'], 2, '.', '')];
        $rows[] = ['', '', ''];
        $rows[] = ['EXPENSES', '', ''];
        foreach ($data['expenses'] as $exp) {
            $rows[] = [
                'code' => $exp['account']->code_gl_account ?? '',
                'title' => $exp['account']->title_gl_account ?? '',
                'amount' => number_format($exp['amount'], 2, '.', ''),
            ];
        }
        $rows[] = ['Total Expenses', '', number_format($data['total_expense'], 2, '.', '')];
        $rows[] = ['NET INCOME', '', number_format($data['net_income'], 2, '.', '')];

        return $this->streamCsv($rows, ['Category / Account Code', 'Title', 'Amount'], "income_statement_{$year}_{$month}.csv");
    }

    public function exportIncomeStatementXlsx(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateIncomeStatement($month, $year);

        $rows = [];
        $rows[] = ['type' => 'section', 'cells' => ['REVENUES']];
        foreach ($data['revenues'] as $rev) {
            $rows[] = [
                'type' => 'data',
                'cells' => [
                    ($rev['account']->code_gl_account ?? '') . ' - ' . ($rev['account']->title_gl_account ?? ''),
                    (float) $rev['amount'],
                ],
            ];
        }
        $rows[] = ['type' => 'total', 'cells' => ['Total Revenues', (float) $data['total_revenue']]];
        $rows[] = ['type' => 'blank'];
        $rows[] = ['type' => 'section', 'cells' => ['EXPENSES']];
        foreach ($data['expenses'] as $exp) {
            $rows[] = [
                'type' => 'data',
                'cells' => [
                    ($exp['account']->code_gl_account ?? '') . ' - ' . ($exp['account']->title_gl_account ?? ''),
                    (float) $exp['amount'],
                ],
            ];
        }
        $rows[] = ['type' => 'total', 'cells' => ['Total Expenses', (float) $data['total_expense']]];
        $rows[] = ['type' => 'blank'];
        $rows[] = ['type' => 'total', 'cells' => ['NET INCOME', (float) $data['net_income']]];

        return $this->excel()->download([
            'filename' => "income_statement_{$year}_{$month}.xlsx",
            'title' => 'Income Statement',
            'period' => $this->periodLabel($month, $year),
            'headers' => ['Account', 'Amount'],
            'rows' => $rows,
        ]);
    }

    public function balanceSheet(Request $request, FinancialReportService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $data = $service->generateBalanceSheet($month, $year);

        return view('reports.balance_sheet', $data);
    }

    public function exportBalanceSheetCsv(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateBalanceSheet($month, $year);

        $rows = [];
        $rows[] = ['ASSETS', '', ''];
        foreach ($data['assets'] as $item) {
            $rows[] = [
                'code' => $item['account']->code_gl_account ?? '',
                'title' => $item['account']->title_gl_account ?? '',
                'amount' => number_format($item['balance'], 2, '.', ''),
            ];
        }
        $rows[] = ['Total Assets', '', number_format($data['total_assets'], 2, '.', '')];
        $rows[] = ['', '', ''];
        $rows[] = ['LIABILITIES', '', ''];
        foreach ($data['liabilities'] as $item) {
            $rows[] = [
                'code' => $item['account']->code_gl_account ?? '',
                'title' => $item['account']->title_gl_account ?? '',
                'amount' => number_format($item['balance'], 2, '.', ''),
            ];
        }
        $rows[] = ['Total Liabilities', '', number_format($data['total_liabilities'], 2, '.', '')];
        $rows[] = ['', '', ''];
        $rows[] = ['EQUITY', '', ''];
        foreach ($data['equity'] as $item) {
            $rows[] = [
                'code' => $item['account']->code_gl_account ?? '',
                'title' => $item['account']->title_gl_account ?? '',
                'amount' => number_format($item['balance'], 2, '.', ''),
            ];
        }
        $rows[] = ['Retained Earnings', '', number_format($data['retained_earnings'], 2, '.', '')];
        $rows[] = ['Total Liabilities & Equity', '', number_format($data['total_liabilities'] + $data['total_equity'], 2, '.', '')];

        return $this->streamCsv($rows, ['Category / Account Code', 'Title', 'Amount'], "balance_sheet_{$year}_{$month}.csv");
    }

    public function exportBalanceSheetXlsx(Request $request, FinancialReportService $service)
    {
        $month = (int) ($request->input('month', now()->month));
        $year = (int) ($request->input('year', now()->year));

        $data = $service->generateBalanceSheet($month, $year);

        $rows = [];
        $rows[] = ['type' => 'section', 'cells' => ['ASSETS']];
        foreach ($data['assets'] as $item) {
            $rows[] = [
                'type' => 'data',
                'cells' => [
                    ($item['account']->code_gl_account ?? '') . ' - ' . ($item['account']->title_gl_account ?? ''),
                    (float) $item['balance'],
                ],
            ];
        }
        $rows[] = ['type' => 'total', 'cells' => ['Total Assets', (float) $data['total_assets']]];
        $rows[] = ['type' => 'blank'];
        $rows[] = ['type' => 'section', 'cells' => ['LIABILITIES']];
        foreach ($data['liabilities'] as $item) {
            $rows[] = [
                'type' => 'data',
                'cells' => [
                    ($item['account']->code_gl_account ?? '') . ' - ' . ($item['account']->title_gl_account ?? ''),
                    (float) $item['balance'],
                ],
            ];
        }
        $rows[] = ['type' => 'total', 'cells' => ['Total Liabilities', (float) $data['total_liabilities']]];
        $rows[] = ['type' => 'blank'];
        $rows[] = ['type' => 'section', 'cells' => ['EQUITY']];
        foreach ($data['equity'] as $item) {
            $rows[] = [
                'type' => 'data',
                'cells' => [
                    ($item['account']->code_gl_account ?? '') . ' - ' . ($item['account']->title_gl_account ?? ''),
                    (float) $item['balance'],
                ],
            ];
        }
        $rows[] = ['type' => 'data', 'cells' => ['Retained Earnings', (float) $data['retained_earnings']]];
        $rows[] = ['type' => 'total', 'cells' => ['Total Equity', (float) $data['total_equity']]];
        $rows[] = ['type' => 'blank'];
        $rows[] = ['type' => 'total', 'cells' => ['Total Liabilities & Equity', (float) ($data['total_liabilities'] + $data['total_equity'])]];

        return $this->excel()->download([
            'filename' => "balance_sheet_{$year}_{$month}.xlsx",
            'title' => 'Balance Sheet',
            'period' => $this->periodLabel($month, $year),
            'headers' => ['Account', 'Amount'],
            'rows' => $rows,
        ]);
    }

    public function generalLedger(Request $request, FinancialReportService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'account_id' => 'nullable|uuid|exists:gl_account,id',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $result = $service->generateLedger(
            $month,
            $year,
            $validated['account_id'] ?? null
        );

        return view('reports.general_ledger', [
            'result' => $result,
            'period' => ['month' => $month, 'year' => $year],
            'account_id' => $validated['account_id'] ?? null,
            'glAccounts' => \App\Models\GlAccount::orderBy('code_gl_account')->get(),
        ]);
    }

    public function exportGeneralLedgerCsv(Request $request, FinancialReportService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'account_id' => 'nullable|uuid|exists:gl_account,id',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $result = $service->generateLedger(
            $month,
            $year,
            $validated['account_id'] ?? null
        );

        $csvRows = [];
        foreach ($result as $accountGroup) {
            $account = $accountGroup['account'];
            $accountLabel = $account ? ($account->code_gl_account . ' - ' . $account->title_gl_account) : 'Unknown Account';

            foreach ($accountGroup['entries'] as $entry) {
                $csvRows[] = [
                    $accountLabel,
                    $entry->trans_date ?? '',
                    $entry->source_no ?? '',
                    number_format((float) ($entry->deb_amount ?? 0), 2, '.', ''),
                    number_format((float) ($entry->cred_amount ?? 0), 2, '.', ''),
                ];
            }

            $csvRows[] = [
                $accountLabel . ' (Total)',
                '',
                '',
                number_format((float) $accountGroup['total_debit'], 2, '.', ''),
                number_format((float) $accountGroup['total_credit'], 2, '.', ''),
            ];
        }

        return $this->streamCsv(
            $csvRows,
            ['Account', 'Date', 'Ref', 'Debit', 'Credit'],
            "general_ledger_{$year}_{$month}.csv"
        );
    }

    public function exportGeneralLedgerXlsx(Request $request, FinancialReportService $service)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
            'account_id' => 'nullable|uuid|exists:gl_account,id',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $result = $service->generateLedger(
            $month,
            $year,
            $validated['account_id'] ?? null
        );

        $rows = [];
        foreach ($result as $accountGroup) {
            $account = $accountGroup['account'];
            $accountLabel = $account ? ($account->code_gl_account . ' - ' . $account->title_gl_account) : 'Unknown Account';

            $rows[] = ['type' => 'section', 'cells' => [$accountLabel]];

            foreach ($accountGroup['entries'] as $entry) {
                $rows[] = [
                    'type' => 'data',
                    'cells' => [
                        $entry->trans_date ?? '',
                        $entry->source_no ?? '',
                        (float) ($entry->deb_amount ?? 0),
                        (float) ($entry->cred_amount ?? 0),
                    ],
                ];
            }

            $rows[] = [
                'type' => 'total',
                'cells' => [
                    'Total',
                    '',
                    (float) $accountGroup['total_debit'],
                    (float) $accountGroup['total_credit'],
                ],
            ];
            $rows[] = ['type' => 'blank'];
        }

        return $this->excel()->download([
            'filename' => "general_ledger_{$year}_{$month}.xlsx",
            'title' => 'General Ledger',
            'period' => $this->periodLabel($month, $year),
            'headers' => ['Date', 'Ref', 'Debit', 'Credit'],
            'rows' => $rows,
        ]);
    }
}

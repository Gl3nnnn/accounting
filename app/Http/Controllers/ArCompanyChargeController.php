<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\ExcelReportExporter;
use App\Traits\ExportsCsv;

class ArCompanyChargeController extends Controller
{
    use ExportsCsv;

    /** Keywords that mark a customer name as a corporate/entity account. */
    private const COMPANY_KEYWORDS = [
        'inc', 'corp', 'co.', 'co ', 'ltd', 'llc', 'agenc', 'agencies', 'agency', 'ship',
        'shipping', 'maritime', 'marine', 'management', 'service', 'services', 'crewing',
        'crew', 'international', 'phils', 'philippines', 'manila', 'navigation',
        'enterprises', 'group', 'trading', 'lines', 'line', 'training', 'academy',
        'institute', 'corporation', 'company', 'limited', 'association', 'foundation',
        'holdings', 'industries', 'transport', 'logistics', 'express', 'terminal',
        'fleet', 'bureau', 'board', 'organization', 'administration', 'council',
        'supply', 'ventures', 'solutions', 'systems', 'network', 'consortium',
    ];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $routeName = request()->route()?->getName();

        $mode = match ($routeName) {
            'reports.ar-personal-accounts' => 'personal',
            'reports.collections' => 'collections',
            'reports.customer-ledger' => 'ledger',
            default => 'company',
        };

        $viewTitle = match ($mode) {
            'personal' => 'AR - Personal Accounts',
            'collections' => 'Collection Reports',
            'ledger' => 'Customer Ledger',
            default => 'AR - Company Charge',
        };

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $rows = match ($mode) {
            'collections' => $this->collectionsRows($startDate, $endDate),
            'personal' => $this->customerRows($startDate, $endDate, true),
            'ledger' => $this->ledgerRows(),
            default => $this->customerRows($startDate, $endDate, false),
        };

        return view('reports.ar_company_charge', [
            'period' => ['month' => $month, 'year' => $year],
            'rows' => $rows,
            'viewTitle' => $viewTitle,
            'mode' => $mode,
        ]);
    }

    /**
     * AR receivables grouped per customer from the SOA subledger for the period.
     * AR is debit-normal so the balance is charges (debits) minus credits.
     */
    private function customerRows(string $startDate, string $endDate, bool $personalOnly): array
    {
        $query = DB::table('soa_h as s')
            ->join('customer_h as c', 'c.id', '=', 's.customer_h_id')
            ->where('s.soa_date', '>=', $startDate)
            ->where('s.soa_date', '<', $endDate)
            ->where(function ($q) {
                $q->where('s.void', '<>', 'Y')->orWhereNull('s.void');
            })
            ->select(
                'c.id as customer_id',
                'c.company',
                DB::raw('COALESCE(SUM(s.total_charges), 0) as debit'),
                DB::raw('COALESCE(SUM(s.total_credits), 0) as credit'),
                DB::raw('COALESCE(SUM(s.total_amount_due), 0) as balance')
            )
            ->groupBy('c.id', 'c.company')
            ->orderBy('c.company');

        $rows = $query->get()->map(function ($r) use ($personalOnly) {
            return [
                'customer_id' => $r->customer_id,
                'name' => trim((string) $r->company),
                'debit' => (float) $r->debit,
                'credit' => (float) $r->credit,
                'balance' => (float) $r->balance,
            ];
        })->filter(fn ($r) => $r['name'] !== '' && ($r['debit'] != 0 || $r['credit'] != 0 || $r['balance'] != 0))
          ->values()
          ->all();

        if ($personalOnly) {
            $rows = array_values(array_filter($rows, fn ($r) => $this->isPersonalAccount($r['name'])));
        }

        return $rows;
    }

    /**
     * Customer ledger: every customer with SOA detail activity, grouped with the
     * running balance from the subledger (independent of the period filter).
     */
    private function ledgerRows(): array
    {
        return DB::table('soa_d as d')
            ->join('soa_h as s', 's.id', '=', 'd.soa_h_id')
            ->join('customer_h as c', 'c.id', '=', 's.customer_h_id')
            ->where(function ($q) {
                $q->where('s.void', '<>', 'Y')->orWhereNull('s.void');
            })
            ->select(
                'c.id as customer_id',
                'c.company',
                DB::raw('COALESCE(SUM(d.charges), 0) as debit'),
                DB::raw('COALESCE(SUM(d.credits), 0) as credit'),
                DB::raw('COALESCE(SUM(d.balance), 0) as balance')
            )
            ->groupBy('c.id', 'c.company')
            ->orderBy('c.company')
            ->get()
            ->map(fn ($r) => [
                'customer_id' => $r->customer_id,
                'name' => trim((string) $r->company),
                'debit' => (float) $r->debit,
                'credit' => (float) $r->credit,
                'balance' => (float) $r->balance,
            ])
            ->values()
            ->all();
    }

    /** AR collections from official receipts in the period. */
    private function collectionsRows(string $startDate, string $endDate): array    {
        return DB::table('a_receipt_h as r')
            ->leftJoin('customer_h as c', 'c.id', '=', 'r.customer_id')
            ->where('r.receipt_date', '>=', $startDate)
            ->where('r.receipt_date', '<', $endDate)
            ->where(function ($q) {
                $q->where('r.status', '<>', 'VOID')->orWhereNull('r.status');
            })
            ->orderBy('r.receipt_date')
            ->orderBy('r.ar_no')
            ->get(['r.ar_no', 'r.receipt_date', 'r.total_amount', 'r.status', 'r.remarks', 'c.company'])
            ->map(function ($r) {
                return [
                    'ar_no' => $r->ar_no,
                    'receipt_date' => $r->receipt_date,
                    'customer' => trim((string) $r->company),
                    'amount' => (float) $r->total_amount,
                    'status' => $r->status ?? '',
                    'remarks' => $r->remarks ?? '',
                ];
            })
            ->values()
            ->all();
    }

    /**
     * A customer is a personal (individual) account when the company name does
     * not look like a corporate/entity account: no entity keywords, no all-caps
     * acronym, and at least two words (e.g. "Juan Dela Cruz").
     */
    private function isPersonalAccount(string $name): bool
    {
        $name = trim($name);
        if ($name === '') {
            return false;
        }

        $lower = mb_strtolower($name);
        foreach (self::COMPANY_KEYWORDS as $keyword) {
            if (str_contains($lower, $keyword)) {
                return false;
            }
        }

        $words = preg_split('/[\s,\/]+/', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($words) < 2) {
            return false;
        }

        $upperCount = 0;
        foreach ($words as $word) {
            if (mb_strtoupper($word) === $word && mb_strlen($word) > 1) {
                $upperCount++;
            }
        }
        if ($upperCount === count($words)) {
            return false;
        }

        return true;
    }

    public function exportCsv(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $csvRows = $this->customerRows($startDate, $endDate, false);

        $lines = array_map(fn ($r) => [
            'customer' => $r['name'],
            'debit' => number_format($r['debit'], 2, '.', ''),
            'credit' => number_format($r['credit'], 2, '.', ''),
            'balance' => number_format($r['balance'], 2, '.', ''),
        ], $csvRows);

        return $this->streamCsv($lines, ['Customer', 'Debit', 'Credit', 'Balance'], "ar_report_{$year}_{$month}.csv");
    }

    public function exportXlsx(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);

        $routeName = request()->route()?->getName();

        $mode = match ($routeName) {
            'reports.ar-personal-accounts-xlsx' => 'personal',
            'reports.collections-xlsx' => 'collections',
            'reports.customer-ledger-xlsx' => 'ledger',
            default => 'company',
        };

        $viewTitle = match ($mode) {
            'personal' => 'AR - Personal Accounts',
            'collections' => 'Collection Reports',
            'ledger' => 'Customer Ledger',
            default => 'AR - Company Charge',
        };

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $rows = match ($mode) {
            'collections' => $this->collectionsRows($startDate, $endDate),
            'personal' => $this->customerRows($startDate, $endDate, true),
            'ledger' => $this->ledgerRows(),
            default => $this->customerRows($startDate, $endDate, false),
        };

        if ($mode === 'collections') {
            $xlsxRows = [];
            foreach ($rows as $r) {
                $xlsxRows[] = [
                    'type' => 'data',
                    'cells' => [
                        $r['ar_no'] ?? '',
                        $r['receipt_date'] ?? '',
                        $r['customer'] ?? '',
                        (float) ($r['amount'] ?? 0),
                        $r['status'] ?? '',
                    ],
                ];
            }
            $spec = [
                'filename' => "collections_{$year}_{$month}.xlsx",
                'title' => $viewTitle,
                'period' => date('F Y', mktime(0, 0, 0, $month, 1, $year)),
                'headers' => ['AR No', 'Date', 'Customer', 'Amount', 'Status'],
                'rows' => $xlsxRows,
            ];
        } else {
            $xlsxRows = [];
            foreach ($rows as $r) {
                $xlsxRows[] = [
                    'type' => 'data',
                    'cells' => [
                        $r['name'] ?? '',
                        (float) ($r['debit'] ?? 0),
                        (float) ($r['credit'] ?? 0),
                        (float) ($r['balance'] ?? 0),
                    ],
                ];
            }
            $spec = [
                'filename' => "{$mode}_{$year}_{$month}.xlsx",
                'title' => $viewTitle,
                'period' => date('F Y', mktime(0, 0, 0, $month, 1, $year)),
                'headers' => ['Customer', 'Debit', 'Credit', 'Balance'],
                'rows' => $xlsxRows,
            ];
        }

        return app(ExcelReportExporter::class)->download($spec);
    }
}

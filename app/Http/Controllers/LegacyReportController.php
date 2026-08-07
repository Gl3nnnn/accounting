<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ExcelReportExporter;

class LegacyReportController extends Controller
{
    private const REPORTS = [
        'purchases' => [
            'title' => 'Purchases',
            'description' => 'Supplier invoices for the selected period.',
            'source' => 'purchases',
        ],
        'accounts-payable' => [
            'title' => 'Accounts Payable',
            'description' => 'Supplier invoice balances and payable activity for the selected period.',
            'source' => 'payable',
        ],
        'inventory-summary' => [
            'title' => 'Summary of Inventory',
            'description' => 'Inventory balances by category from the item balance records.',
            'source' => 'inventory',
        ],
        'inventory' => [
            'title' => 'Inventory Reports',
            'description' => 'Inventory item movement and current balance records.',
            'source' => 'inventory',
            'detail' => true,
        ],
        'expense-summary' => [
            'title' => 'Summary of Expenses',
            'description' => 'Expense accounts from GL-classified check voucher entries for the selected period.',
            'source' => 'expenses',
        ],
        'ae-expenses' => [
            'title' => 'Summary of AE Expenses',
            'description' => 'Administrative and employee expenses from GL-classified check voucher entries.',
            'source' => 'expenses',
            'account_keywords' => ['ae', 'admin', 'employee', 'salary', 'allowance', 'pay'],
        ],
        'transportation-expenses' => [
            'title' => 'Transportation Expenses',
            'description' => 'Transportation expense accounts from GL-classified check voucher entries.',
            'source' => 'expenses',
            'account_keywords' => ['transport', 'vehicle', 'fare', 'gas', 'fuel'],
        ],
        'vat-relief' => [
            'title' => 'VAT Relief Schedule',
            'description' => 'VAT transactions from acknowledgment receipts and check vouchers.',
            'source' => 'vat',
        ],
        'summary-lists' => [
            'title' => 'Summary Lists',
            'description' => 'Customer and supplier master list.',
            'source' => 'summary',
        ],
        'sales-refunds-summary' => [
            'title' => 'Sales Refunds Summary',
            'description' => 'Revenue fund and check voucher refund activity.',
            'source' => 'sales_refunds',
        ],
        'disbursement-journal' => [
            'title' => 'Disbursement Journal',
            'description' => 'Payments and check voucher activity for the selected period.',
            'source' => 'disbursement',
        ],
        'custom-writer' => [
            'title' => 'Custom Report Writer',
            'description' => 'Saved custom report definitions from the legacy report writer tables.',
            'source' => 'custom',
        ],
    ];

    public function show(Request $request, string $report)
    {
        abort_unless(isset(self::REPORTS[$report]), 404);

        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);
        $config = self::REPORTS[$report];

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $rows = match ($config['source']) {
            'purchases' => $this->purchasesRows($startDate, $endDate),
            'payable' => $this->payableRows($startDate, $endDate),
            'inventory' => $this->inventoryRows(!empty($config['detail'])),
            'expenses' => $this->expenseRows($config['account_keywords'] ?? [], $startDate, $endDate),
            'vat' => $this->vatRows($startDate, $endDate),
            'summary' => $this->summaryRows(),
            'sales_refunds' => $this->salesRefundsRows($startDate, $endDate),
            'disbursement' => $this->disbursementRows($startDate, $endDate),
            'custom' => $this->customReportRows(),
            default => [],
        };

        return view('reports.legacy_report', [
            'reportKey' => $report,
            'title' => $config['title'],
            'description' => $config['description'],
            'period' => ['month' => $month, 'year' => $year],
            'summaries' => $this->tableSummaries($config['tables'] ?? []),
            'rows' => $rows,
            'columns' => $config['columns'] ?? null,
        ]);
    }

    public function export(Request $request, string $report)
    {
        abort_unless(isset(self::REPORTS[$report]), 404);

        $validated = $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);
        $config = self::REPORTS[$report];

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $rows = match ($config['source']) {
            'purchases' => $this->purchasesRows($startDate, $endDate),
            'payable' => $this->payableRows($startDate, $endDate),
            'inventory' => $this->inventoryRows(!empty($config['detail'])),
            'expenses' => $this->expenseRows($config['account_keywords'] ?? [], $startDate, $endDate),
            'vat' => $this->vatRows($startDate, $endDate),
            'summary' => $this->summaryRows(),
            'sales_refunds' => $this->salesRefundsRows($startDate, $endDate),
            'disbursement' => $this->disbursementRows($startDate, $endDate),
            'custom' => $this->customReportRows(),
            default => [],
        };

        $xlsxRows = [];
        $currentSection = null;
        $grandDebit = 0.0;
        $grandCredit = 0.0;
        $grandBalance = 0.0;

        foreach ($rows as $r) {
            $group = (string) ($r['group'] ?? '');
            if ($group !== '' && $group !== $currentSection) {
                $xlsxRows[] = ['type' => 'section', 'cells' => [$group]];
                $currentSection = $group;
            }
            $debit = (float) ($r['debit'] ?? 0);
            $credit = (float) ($r['credit'] ?? 0);
            $balance = (float) ($r['balance'] ?? 0);
            $xlsxRows[] = [
                'type' => 'data',
                'cells' => [(string) ($r['account_name'] ?? ''), $debit, $credit, $balance],
            ];
            $grandDebit += $debit;
            $grandCredit += $credit;
            $grandBalance += $balance;
        }

        $xlsxRows[] = [
            'type' => 'total',
            'cells' => ['TOTALS', $grandDebit, $grandCredit, $grandBalance],
        ];

        return app(ExcelReportExporter::class)->download([
            'filename' => "{$report}_{$year}_{$month}.xlsx",
            'title' => $config['title'],
            'period' => date('F Y', mktime(0, 0, 0, $month, 1, $year)),
            'headers' => ['Description', 'Debit', 'Credit', 'Balance'],
            'rows' => $xlsxRows,
        ]);
    }

    private function tableSummaries(array $tables): array
    {
        $summaries = [];

        foreach ($tables as $table) {
            try {
                $count = DB::table($table)->count();
                $summaries[] = [
                    'table' => $table,
                    'exists' => true,
                    'count' => $count,
                ];
            } catch (\Exception $e) {
                $summaries[] = [
                    'table' => $table,
                    'exists' => false,
                    'count' => null,
                ];
            }
        }

        return $summaries;
    }

    /** Purchases: supplier invoices dated within the period. */
    private function purchasesRows(string $startDate, string $endDate): array
    {
        return DB::table('supplier_invoice as i')
            ->leftJoin('supplier as s', 's.id', '=', 'i.supplier_id')
            ->where('i.invoice_date', '>=', $startDate)
            ->where('i.invoice_date', '<', $endDate)
            ->where(function ($q) {
                $q->where('i.status', '<>', 'VOID')->orWhereNull('i.status');
            })
            ->orderBy('i.invoice_date')
            ->orderBy('i.invoice_no')
            ->get([
                'i.invoice_no',
                'i.invoice_date',
                'i.total_amount',
                'i.tax_amount',
                'i.discount_amount',
                'i.status',
                's.company',
            ])
            ->map(fn ($r) => [
                'account_name' => $r->invoice_no . ($r->company ? ' - ' . $r->company : ''),
                'group' => $r->invoice_date ?? '',
                'debit' => (float) $r->total_amount,
                'credit' => (float) 0,
                'balance' => (float) $r->total_amount,
            ])
            ->values()
            ->all();
    }

    /** Accounts Payable: outstanding supplier invoice balances in the period. */
    private function payableRows(string $startDate, string $endDate): array
    {
        return DB::table('supplier_invoice as i')
            ->leftJoin('supplier as s', 's.id', '=', 'i.supplier_id')
            ->where('i.invoice_date', '>=', $startDate)
            ->where('i.invoice_date', '<', $endDate)
            ->where(function ($q) {
                $q->where('i.status', '<>', 'VOID')->orWhereNull('i.status');
            })
            ->orderBy('i.invoice_date')
            ->orderBy('i.invoice_no')
            ->get([
                'i.invoice_no',
                'i.invoice_date',
                'i.due_date',
                'i.total_amount',
                'i.status',
                's.company',
            ])
            ->map(fn ($r) => [
                'account_name' => $r->invoice_no . ($r->company ? ' - ' . $r->company : ''),
                'group' => $r->status ?? '',
                'debit' => (float) 0,
                'credit' => (float) $r->total_amount,
                'balance' => (float) $r->total_amount,
            ])
            ->values()
            ->all();
    }

    /** Expenses: GL-classified check voucher lines grouped by debit account. */
    private function expenseRows(array $keywords, string $startDate, string $endDate): array
    {
        $query = DB::table('c_voucher_d as d')
            ->join('c_voucher_h as h', 'd.c_voucher_h_id', '=', 'h.id')
            ->leftJoin('gl_account as a', 'a.id', '=', 'd.debit_gl_account_id')
            ->where('h.cv_date', '>=', $startDate)
            ->where('h.cv_date', '<', $endDate)
            ->where(function ($q) {
                $q->where('h.void', '<>', 'Y')->orWhereNull('h.void');
            })
            ->where(function ($q) {
                $q->whereNotNull('d.debit_gl_account_id')->where('d.debit_gl_account_id', '<>', '');
            });

        if (! empty($keywords)) {
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('a.title_gl_account', 'like', '%' . $keyword . '%')
                        ->orWhere('a.gl_account_type', 'like', '%' . $keyword . '%')
                        ->orWhere('a.code_gl_account', 'like', '%' . $keyword . '%');
                }
            });
        }

        return $query
            ->selectRaw('COALESCE(a.id, d.debit_gl_account_id) as account_id')
            ->selectRaw('COALESCE(a.code_gl_account, \'\') as code')
            ->selectRaw('COALESCE(a.title_gl_account, d.debit_gl_account_id) as title')
            ->selectRaw('SUM(COALESCE(d.debit_amt, 0)) as debit')
            ->groupBy('account_id', 'code', 'title')
            ->orderBy('title')
            ->get()
            ->map(fn ($r) => [
                'account_name' => trim(($r->code !== '' ? $r->code . ' - ' : '') . $r->title),
                'debit' => (float) $r->debit,
                'credit' => (float) 0,
                'balance' => (float) $r->debit,
            ])
            ->values()
            ->all();
    }

    /** Inventory: as-of item balance snapshot, falling back to item master. */
    private function inventoryRows(bool $detail = false): array
    {
        $asOf = DB::table('item_bal')->max('as_of');
        $hasBalances = $asOf !== null;

        if ($detail) {
            if ($hasBalances) {
                return DB::table('item_bal as b')
                    ->join('item as i', 'i.id', '=', 'b.item_id')
                    ->leftJoin('item_category as c', 'c.id', '=', 'b.item_category_id')
                    ->where('b.as_of', '=', $asOf)
                    ->where(function ($q) {
                        $q->where('b.active', '<>', 'N')->orWhereNull('b.active');
                    })
                    ->orderBy('c.name_item_category')
                    ->orderBy('i.code_item')
                    ->get([
                        'i.code_item',
                        'i.desc_item',
                        'b.unit',
                        'b.bal',
                        'i.unit_cost',
                        'c.name_item_category',
                    ])
                    ->map(fn ($r) => [
                        'account_name' => "{$r->code_item} - {$r->desc_item}",
                        'group' => $r->name_item_category ?: 'Uncategorized',
                        'debit' => (float) $r->bal,
                        'credit' => (float) $r->unit_cost,
                        'balance' => (float) ($r->bal * $r->unit_cost),
                    ])
                    ->values()
                    ->all();
            }

            return DB::table('item as i')
                ->leftJoin('item_category as c', 'c.id', '=', 'i.item_category_id')
                ->where(function ($q) {
                    $q->where('i.active', '<>', 'N')->orWhereNull('i.active');
                })
                ->orderBy('c.name_item_category')
                ->orderBy('i.code_item')
                ->get(['i.code_item', 'i.desc_item', 'i.unit', 'i.on_hand', 'i.unit_cost', 'c.name_item_category'])
                ->map(fn ($r) => [
                    'account_name' => "{$r->code_item} - {$r->desc_item}",
                    'group' => $r->name_item_category ?: 'Uncategorized',
                    'debit' => (float) $r->on_hand,
                    'credit' => (float) $r->unit_cost,
                    'balance' => (float) ($r->on_hand * $r->unit_cost),
                ])
                ->values()
                ->all();
        }

        if ($hasBalances) {
            return DB::table('item_bal as b')
                ->leftJoin('item as i', 'i.id', '=', 'b.item_id')
                ->leftJoin('item_category as c', 'c.id', '=', 'b.item_category_id')
                ->where('b.as_of', '=', $asOf)
                ->where(function ($q) {
                    $q->where('b.active', '<>', 'N')->orWhereNull('b.active');
                })
                ->selectRaw("COALESCE(c.name_item_category, 'Uncategorized') as category")
                ->selectRaw('SUM(COALESCE(b.bal, 0)) as total_qty')
                ->selectRaw('SUM(COALESCE(b.bal, 0) * COALESCE(i.unit_cost, 0)) as total_value')
                ->groupBy('c.name_item_category')
                ->orderBy('c.name_item_category')
                ->get()
                ->map(fn ($r) => [
                    'account_name' => $r->category,
                    'debit' => (float) $r->total_qty,
                    'credit' => (float) $r->total_value,
                    'balance' => (float) $r->total_value,
                ])
                ->values()
                ->all();
        }

        return DB::table('item as i')
            ->leftJoin('item_category as c', 'c.id', '=', 'i.item_category_id')
            ->selectRaw("COALESCE(c.name_item_category, 'Uncategorized') as category")
            ->selectRaw('SUM(COALESCE(i.on_hand, 0)) as total_qty')
            ->selectRaw('SUM(COALESCE(i.on_hand, 0) * COALESCE(i.unit_cost, 0)) as total_value')
            ->groupBy('c.name_item_category')
            ->orderBy('c.name_item_category')
            ->get()
            ->map(fn ($r) => [
                'account_name' => $r->category,
                'debit' => (float) $r->total_qty,
                'credit' => (float) $r->total_value,
                'balance' => (float) $r->total_value,
            ])
            ->values()
            ->all();
    }

    /** VAT Relief Schedule: acknowledgment receipts for the period. */
    private function vatRows(string $startDate, string $endDate): array
    {
        return DB::table('ack_rec as a')
            ->leftJoin('supplier as s', 's.id', '=', 'a.supplier_id')
            ->where('a.date_ack_rec', '>=', $startDate)
            ->where('a.date_ack_rec', '<', $endDate)
            ->orderBy('a.ack_rec_no')
            ->get([
                'a.ack_rec_no',
                'a.date_ack_rec',
                'a.vat_amt',
                'a.vatable_amt',
                'a.input_vat',
                'a.particulars',
                's.company',
                's.tin_no',
            ])
            ->map(fn ($r) => [
                'account_name' => 'AR ' . $r->ack_rec_no . ($r->company ? ' - ' . $r->company : ''),
                'group' => $r->date_ack_rec ?? '',
                'debit' => (float) ($r->vat_amt ?? 0),
                'credit' => (float) ($r->vatable_amt ?? 0),
                'balance' => (float) ($r->input_vat ?? 0),
            ])
            ->values()
            ->all();
    }

    /** Summary Lists: customer and supplier master records. */
    private function summaryRows(): array
    {
        $rows = [];

        try {
            $customers = DB::table('customer_h')
                ->whereNotNull('company')
                ->where('company', '<>', '')
                ->orderBy('company')
                ->get(['code_customer_h', 'company', 'address', 'tin_no']);

            foreach ($customers as $row) {
                $rows[] = [
                    'account_name' => 'Customer: ' . $row->company,
                    'group' => 'Customers',
                    'debit' => 0,
                    'credit' => 0,
                    'balance' => 0,
                ];
            }
        } catch (\Exception $e) {
            // Table may not exist
        }

        try {
            $suppliers = DB::table('supplier')
                ->whereNotNull('company')
                ->where('company', '<>', '')
                ->orderBy('company')
                ->get(['supplier_no', 'company', 'st_address', 'tin_no']);

            foreach ($suppliers as $row) {
                $rows[] = [
                    'account_name' => 'Supplier: ' . $row->company,
                    'group' => 'Suppliers',
                    'debit' => 0,
                    'credit' => 0,
                    'balance' => 0,
                ];
            }
        } catch (\Exception $e) {
            // Table may not exist
        }

        return $rows;
    }

    /** Sales Refunds Summary: revenue fund check vouchers for the period. */
    private function salesRefundsRows(string $startDate, string $endDate): array
    {
        return DB::table('rev_fund_h as r')
            ->where('r.rev_fund_h_date', '>=', $startDate)
            ->where('r.rev_fund_h_date', '<', $endDate)
            ->orderBy('r.rev_fund_h_date')
            ->orderBy('r.cv_no')
            ->get([
                'r.rev_fund_h_date',
                'r.fund',
                'r.cv_no',
                'r.cv_amount',
                'r.cv_date',
            ])
            ->map(fn ($r) => [
                'account_name' => 'Refund #' . ($r->cv_no ?? 'N/A'),
                'group' => $r->cv_date ?? $r->rev_fund_h_date ?? '',
                'debit' => (float) ($r->cv_amount ?? $r->fund ?? 0),
                'credit' => (float) 0,
                'balance' => (float) ($r->cv_amount ?? $r->fund ?? 0),
            ])
            ->values()
            ->all();
    }

    /** Disbursement Journal: payments and check vouchers merged for the period. */
    private function disbursementRows(string $startDate, string $endDate): array
    {
        $rows = [];

        try {
            $payments = DB::table('payment_h')
                ->leftJoin('supplier as s', 's.id', '=', 'payment_h.supplier_id')
                ->where('payment_h.payment_date', '>=', $startDate)
                ->where('payment_h.payment_date', '<', $endDate)
                ->where(function ($q) {
                    $q->where('payment_h.status', '<>', 'VOID')->orWhereNull('payment_h.status');
                })
                ->orderBy('payment_h.payment_date')
                ->orderBy('payment_h.pay_no')
                ->get([
                    'payment_h.pay_no',
                    'payment_h.payment_date',
                    'payment_h.total_amount',
                    'payment_h.check_no',
                    'payment_h.bank_name',
                    's.company',
                ]);

            foreach ($payments as $row) {
                $rows[] = [
                    'account_name' => 'Payment #' . $row->pay_no . ($row->company ? ' - ' . $row->company : ''),
                    'group' => $row->payment_date ?? '',
                    'debit' => (float) ($row->total_amount ?? 0),
                    'credit' => (float) 0,
                    'balance' => (float) ($row->total_amount ?? 0),
                ];
            }
        } catch (\Exception $e) {
            // Table may not exist
        }

        try {
            $vouchers = DB::table('c_voucher_h')
                ->leftJoin('supplier as s', 's.id', '=', 'c_voucher_h.supplier_id')
                ->where('c_voucher_h.cv_date', '>=', $startDate)
                ->where('c_voucher_h.cv_date', '<', $endDate)
                ->where(function ($q) {
                    $q->where('c_voucher_h.void', '<>', 'Y')->orWhereNull('c_voucher_h.void');
                })
                ->orderBy('c_voucher_h.cv_date')
                ->orderBy('c_voucher_h.cv_no')
                ->get([
                    'c_voucher_h.cv_no',
                    'c_voucher_h.cv_date',
                    'c_voucher_h.total_amount',
                    'c_voucher_h.net_payment',
                    'c_voucher_h.check_no',
                    'c_voucher_h.date_paid',
                    's.company',
                ]);

            foreach ($vouchers as $row) {
                $amount = $row->total_amount ?? $row->net_payment ?? 0;
                $rows[] = [
                    'account_name' => 'CV #' . $row->cv_no . ($row->company ? ' - ' . $row->company : ''),
                    'group' => $row->cv_date ?? '',
                    'debit' => (float) $amount,
                    'credit' => (float) 0,
                    'balance' => (float) $amount,
                ];
            }
        } catch (\Exception $e) {
            // Table may not exist
        }

        usort($rows, fn ($a, $b) => strcmp((string) $a['group'], (string) $b['group']));

        return $rows;
    }

    /** Custom Report Writer: saved report definitions. */
    private function customReportRows(): array
    {
        $rows = [];

        try {
            $reports = DB::table('report_xls_h')
                ->orderBy('report_title')
                ->get(['report_code', 'report_title', 'report_file', 'query_file']);

            foreach ($reports as $row) {
                $rows[] = [
                    'account_name' => $row->report_code . ': ' . $row->report_title,
                    'debit' => 0,
                    'credit' => 0,
                    'balance' => 0,
                ];
            }
        } catch (\Exception $e) {
            // Table may not exist
        }

        return $rows;
    }
}

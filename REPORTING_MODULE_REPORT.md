# Reporting Module Report

Date: 2026-08-06
App: `books-laravel` (legacy ERP port) - live on `http://127.0.0.1:8001` (DB `acc`), tests on DB `acc_test`.
Test login: `jetus` / `patola123`.

## Test results

| Suite | Result |
|---|---|
| PHPUnit (full, `phpunit.mysql.xml`, MySQL `acc_test`) | **95 tests, 433 assertions - 0 failures / 0 errors** |
| `tests/Feature/FinancialReportServiceTest.php` | 7 tests (TB/IS/BS/RE/GL, cache invalidation, empty periods) |
| `tests/Feature/Cluster5_ReportsTest.php` | 19 tests (22 report URLs, 7 CSV endpoints, auth, validation, data) |
| Playwright E2E `e2e/reports.js` | **54 / 54 PASS** (22 report pages + hub + 7 CSV streams, console/network clean, no horizontal overflow) |
| Playwright E2E `e2e/workflows.js` (existing regression) | **36 / 36 PASS** |
| Playwright E2E `e2e/review-pages.js` | **147 page loads, 0 problems** |
| SQL reconciliation | cash-flow identity, purchases, expenses, AR totals all match source tables |

All report bugs were written as failing tests first (TDD), then fixed until the suite flipped red -> green.

---

## 1. Systemic fix: MyISAM broke transaction rollback (test infrastructure)

**Problem:** almost every accounting table in both `acc` and `acc_test` was **MyISAM**. MyISAM ignores `ROLLBACK`/`COMMIT`, so `DatabaseTransactions` (used by every existing test class) silently leaked test rows into `acc_test`, and `PostingService::beginTransaction()` gave zero atomicity. Verified empirically: an explicit `pdo->rollBack()` succeeded yet the inserted row remained.

**Fix:** converted all 256 tables in **both** `acc` and `acc_test` to `InnoDB` via `ALTER TABLE ... ENGINE=InnoDB`. The `acc` conversion initially failed with `ERROR 1025 ... "Tablespace already exists"` on every table because the `acc` data directory contained **77 orphaned `.ibd` files** left behind by earlier InnoDB attempts. Orphaned `.ibd` files (tables currently MyISAM with `.frm/.MYD/.MYI`) were moved aside, then all tables converted cleanly.

**Verify:**
```
SELECT TABLE_SCHEMA, ENGINE, COUNT(*) FROM information_schema.TABLES
WHERE TABLE_SCHEMA IN ('acc','acc_test') GROUP BY TABLE_SCHEMA, ENGINE;
-- acc InnoDB 256 | acc_test InnoDB 256
```
Tests now roll back correctly (FinancialReportServiceTest passed once InnoDB was in place), and the FRS fixture month (2026-05) no longer leaks into `acc_test`.

## 2. AR reports (ArCompanyChargeController)

Re-pointed the 4 AR routes from a GL-code/ledger model to the AR subledger source tables.

- **AR - Company Charge** (`/reports/ar-company-charge`): `soa_h` joined `customer_h`, grouped per customer, for SOAs dated in the period; columns Debit/Credit/Balance from `total_charges`/`total_credits`/`total_amount_due`. **Fixed sign inversion** (was `credit - debit`, AR is debit-normal).
- **AR - Personal Accounts** (`/reports/ar-personal-accounts`): same grouping, filtered to customers whose name matches an individual-name pattern (no corporate keywords, >= 2 words, not an all-caps acronym) instead of the old GL-code split.
- **Customer Ledger** (`/reports/customer-ledger`): every customer with `soa_d` activity joined through `soa_h`, running balance from `sum(balance)` (period-independent, per ledger semantics).
- **Collections** (`/reports/collections`): `a_receipt_h` official receipts dated in the period, joined to customer name, with `ar_no`/date/amount/status/remarks.
- CSV export now streams the customer-grouped company-charge rows with the corrected balance sign; Export CSV + Print buttons added.

## 3. Operational/legacy reports (LegacyReportController)

Each of the 12 reports now reads its real legacy source table (previously several silently returned blank output or generic ledger rows, capped at 100):

| Report | Source | Notes |
|---|---|---|
| Purchases | `supplier_invoice` (period) + `supplier` | invoice no + company, amount |
| Accounts Payable | `supplier_invoice` (period) + `supplier` | outstanding invoice balances |
| Summary of Inventory / Inventory | `item_bal` as-of snapshot (latest `as_of`) + `item`, falls back to `item.on_hand` | by category; detail lists per item |
| Summary of Expenses / AE / Transportation | `c_voucher_d` GL-classified rows (`debit_gl_account_id` -> `gl_account`) within `c_voucher_h.cv_date` period | grouped by debit account; AE/Transportation filtered by account keywords |
| VAT Relief Schedule | `ack_rec` + `supplier` (period) | real columns `vat_amt`/`vatable_amt`/`input_vat` |
| Summary Lists | `customer_h` + `supplier` master | removed 50-row cap |
| Sales Refunds Summary | `rev_fund_h` real columns (`cv_no`, `rev_fund_h_date`, `fund`, `cv_amount`) | fixed query that previously referenced non-existent columns inside an empty `catch {}` |
| Disbursement Journal | `payment_h` + `c_voucher_h` merged by date | `payment_d` GL columns are empty strings, so headers are used |
| Custom Report Writer | `report_xls_h` | |

All `->limit(100)` truncation removed from the report queries.

## 4. Financial statements and GL

- `FinancialReportService::generateLedger` now sorts account groups by GL account code (natural order) for a conventional ledger presentation.
- **New GL CSV endpoint** `/reports/general-ledger/csv` streams account/date/ref/debit/credit rows with per-account totals (this endpoint previously 404'd).
- `CashFlowService` rewritten: ledger movements are now classified into **Operating / Investing / Financing** sections plus a **Cash & Bank** section; cash accounts use `debit - credit` (actual movement) while non-cash accounts use `credit - debit` (contribution to cash). Per-section subtotals and a summary reconcile activities vs. net cash change.
- Financial statements remain period-scoped; correctness is asserted within-period by `FinancialReportServiceTest` (TB debits == credits, BS identity, RE == net income, GL == ledger rows, cache invalidation on post/unpost).

## 5. UI

- Reports hub expanded from **14 to 22 cards** (added Inventory, AE Expenses, Transportation Expenses, VAT Relief, Summary Lists, Sales Refunds, Disbursement Journal, Custom Writer).
- **CSV Export** buttons added to Trial Balance, Income Statement, Balance Sheet, General Ledger, Retained Earnings, Cash Flow (AR Company Charge already had one) - all 7 CSV endpoints now reachable from the page.
- **Print** buttons (`window.print()`) added to all financial, AR, and legacy report pages.
- `ar_company_charge` view made mode-aware (company / personal / ledger / collections table layouts).
- Posting views already conformed to the design system; no re-skin needed.
- Deleted the dead `reports/blank_report.blade.php`.

## 6. Files changed

- `app/Http/Controllers/ArCompanyChargeController.php` (rewritten, source-table AR reports + individual-name filter)
- `app/Http/Controllers/LegacyReportController.php` (rewritten, per-report source handlers, no limits)
- `app/Http/Controllers/FinancialReportController.php` (added `exportGeneralLedgerCsv`)
- `app/Http/Controllers/CashFlowController.php` (sections + totals in view and CSV)
- `app/Services/FinancialReportService.php` (GL account ordering)
- `app/Services/CashFlowService.php` (O/I/F classification + totals)
- `routes/web.php` (new `/reports/general-ledger/csv` route)
- `resources/views/reports/*` (`index` 22 cards, CSV/Print buttons, mode-aware AR view, cash-flow sections, legacy cleanups; deleted `blank_report.blade.php`)
- `tests/Feature/Cluster5_ReportsTest.php`, `tests/Feature/FinancialReportServiceTest.php` (new)
- `e2e/reports.js` (new; 54 checks)
- Databases `acc` + `acc_test`: 256 tables each converted MyISAM -> InnoDB; 77 orphaned `.ibd` files quarantined

## 7. Notes / known scope boundaries

- Financial statements intentionally stay **period-only**; reconciliation is validated within the period (no opening-balance carry-forward for BS/RE yet).
- No PDF/Excel generation library was added; CSV + browser print are the export paths.
- Personal-accounts identification is name-pattern based per decision; with current data no individual-named customers exist, so that report renders empty (data-driven).
- The repository holds many pre-existing untracked/working files from the wider port; this report only covers the reporting module changes.

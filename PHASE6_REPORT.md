# Phase 6 — Confirmed-Bug Fixes Report

Date: 2026-08-06
App: `books-laravel` (legacy ERP port) — live on `http://127.0.0.1:8001` (DB `acc`), tests on DB `acc_test`.
Test login: `jetus` / `patola123`.

## Test results

| Suite | Result |
|---|---|
| PHPUnit (full, `phpunit.mysql.xml`, MySQL `acc_test`) | **69 tests, 214 assertions — 0 failures / 0 errors** |
| Playwright E2E `e2e/workflows.js` (4 workflows, live app on `acc`) | **36 / 36 PASS** |

All Phase 2 confirmed bugs are fixed and covered by regression tests that flipped from red → green.

---

## Critical

### C1. Posting engine could post unbalanced journals
`PostingService::postJournalHeader()` never verified `debits == credits` before writing ledger rows.
- **Fix:** the method now sums `deb_amount`/`cred_amount` with `bccomp` and skips the journal (records an error) when they don't balance. `postJournalVouchers()` also collects per-journal errors instead of failing silently.
- **Test:** `Cluster4::test_batch_post_rejects_unbalanced_journal`, `test_post_unbalanced_journal_is_rejected`.

### C2. Period repost wiped non-journal ledger rows
`PostingService::repostPeriod()` deleted **all** `ledger` rows in the date range, then only re-posted journal vouchers — silently destroying CV / AR / payment ledger entries.
- **Fix:** wipe is now scoped to `whereNotNull('journal_h_id')` only.
- **Test:** `Cluster4::test_repost_period_preserves_non_journal_ledger_rows`.

### C3. Deleting a posted journal orphaned ledger rows
`JournalHController::destroy()` allowed deleting a posted journal, leaving its ledger rows behind with no referential link.
- **Fix:** destroy is blocked while `is_posted === 'Y'` (error flash); unposted journals delete header + lines cleanly.
- **Test:** `Cluster4::test_destroy_posted_journal_is_blocked`, `test_destroy_unposted_journal_removes_header_and_lines`.

### C4. Financial reports and posting were open to any authenticated user
`/reports/*` (GL, trial balance, income statement, CSV exports) and `/posting` sat behind `auth` only — any non-accounting user could read financials and trigger reposts that mutate ledger data.
- **Fix:** both route groups wrapped in `Route::middleware('legacy.permission:accounting')`.
- **Test:** `Cluster4::test_non_accounting_user_denied_gl_report_and_posting` (403 on all four URLs).

---

## High

### H1. SOA search crashed (HTTP 500)
`AcknowledgementReceiptController::index()` used `name_supplier` in `orWhereHas('supplier', ...)` — the column does not exist (`supplier.company` is correct).
- **Fix:** changed to `company`.
- **Test:** `Cluster1::test_ack_receipt_index_search_does_not_crash`.

### H2. Supplier Invoice with `discount_amount` crashed (HTTP 500)
The controller validated and filled `discount_amount` but the DB column did not exist.
- **Fix:** new migration `2026_08_06_000100_add_discount_amount_to_supplier_invoice.php` adds `discount_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00` to `supplier_invoice` (applied to `acc` and `acc_test`).
- **Test:** `Cluster2::test_supplier_invoice_store_with_discount_amount_does_not_crash`.

### H3. PR item add/update crashed (HTTP 500)
`status` was validated but not fillable on `PurchaseRequisitionDetail` → `MassAssignmentException`.
- **Fix:** controller drops `status` from persisted line data (`p_requisition_d` has no such column).
- **Test:** `Cluster2::test_purchase_requisition_add_item_persists_line`, `test_purchase_requisition_update_item`.

### H4. Beginning inventory crashed on non-numeric balance (HTTP 500)
Raw `bal_*` values were cast to int; non-numeric input produced a `QueryException`.
- **Fix:** every `bal_*` key now validated as `required|numeric|min:0`; store uses the validated value.
- **Test:** `Cluster3::test_beginning_inventory_rejects_non_numeric_balance`.

---

## Medium

### M1. Header totals were not recomputed after detail add/delete
SOA, Payment, AR Receipt, PO, CV, Supplier Invoice, and Stock Issuance left stale header totals (and stale `on_hand` for stock).
- **Fixes:** dedicated `recalculate*` methods wired into `addItem`/`deleteItem`/`storeDetail`/`destroyDetail` for:
  - `PurchaseOrderController` (Σ qty × unit_cost → `total_amount`)
  - `CVoucherController` (Σ detail `total_amount` → `total_amount` + `net_payment`; detail total = amount + tax_amount)
  - `PaymentController` (Σ detail `amount`)
  - `StatementOfAccountController` (Σ charges/credits → total_charges / total_credits / total_amount_due)
  - `ARReceiptController` (Σ `amountApplied`)
  - `StockIssuanceController` (Σ qty × unit_cost → `total_amount`)
  - `SupplierInvoiceController` (total from detail lines)
- **Tests:** Cluster1 recalc tests ×5, Cluster2 recalc tests ×4, Cluster3 stock-issuance total test.

### M2. Detail rows orphaned when a header was deleted
No FK constraints on `soa_d`, `payment_d`, `a_receipt_d`, `p_order_d`, `c_voucher_d`, `stock_requisition_d`, `stock_issuance_d`, etc.
- **Fix:** Eloquent `booted()` `static::deleting` hooks added to `StatementOfAccount`, `Payment`, `ARReceipt`, `PurchaseOrder`, `CVoucher`, `SupplierInvoice`, `PurchaseRequisition`, `StockRequisition`, `StockIssuance`. `StockIssuance` also restores each detail item's `on_hand` before deleting.
- **Tests:** `Cluster1::test_soa_destroy_cascades_detail_rows`, `test_payment_destroy_cascades_allocations`; SOA cascade verified via `assertDatabaseMissing('soa_d', ...)`.

### M3. CV status accepted arbitrary values
`updateStatus` accepted any string; index blades only render Pending / Posted / Cancelled.
- **Fix:** `in:Pending,Posted,Cancelled` on `updateStatus`, `store`, and `update` validation.
- **Test:** `Cluster2::test_cvoucher_update_status_rejects_arbitrary_value`, `test_cvoucher_update_status_accepts_valid_value`.

### M4. Stock issuance ignored on-hand availability
Issuing more than available stock was allowed and `on_hand` was never decremented.
- **Fix:** `StockIssuanceController::addItem` rejects `quantity > item.on_hand` (422 JSON + error flash); on success decrements `on_hand`; `deleteItem` restores it.
- **Test:** `Cluster3::test_stock_issuance_rejects_quantity_over_on_hand`, `test_stock_issuance_store_and_item_lifecycle` (10 → issue 3 → 7 → delete → 10).

---

## Test-infrastructure fixes (required for a green full suite)

- `acc_test` had been destroyed by an accidental `migrate:fresh` (triggered by `RefreshDatabase` in two stray tests) that also exposed a pre-existing migration bug: `create_customer_d` (012752) sorts before `create_customer_h` (012752), so its FK referenced a table that doesn't exist yet (errno 150). `migrate:fresh` was never viable against this migration set — the live DB is built from the legacy dump, not from migrations.
- `acc_test` was **restored** as a full clone of `acc` (256 tables, seeded data, `discount_amount` column present).
- `tests/Feature/RatesTest.php` and `tests/Feature/Auth/LegacyAuthTest.php` converted from `RefreshDatabase` → `DatabaseTransactions` to match the project convention (never wipe the shared clone). They now reuse the seeded `jetus` admin and create rows with unique UUIDs/login names (their hard-coded IDs collided with real `acc` data). `RatesTest` was also corrected to the real schema (`as_of` / `dollar_rate`, not `currency` / `rate` / `effective_date`) and asserts via the index search filter.
- E2E `e2e/workflows.js` now tops up stock via beginning inventory before the issuance step (Battery AAA previously had `on_hand = 0`, which the new stock guard correctly blocks).

## Files changed (this phase)

- `database/migrations/2026_08_06_000100_add_discount_amount_to_supplier_invoice.php` (new)
- `app/Http/Controllers/`: `AcknowledgementReceiptController`, `PurchaseRequisitionController`, `BeginningInventoryController`, `PurchaseOrderController`, `CVoucherController`, `PaymentController`, `StatementOfAccountController`, `ARReceiptController`, `StockIssuanceController`, `JournalHController`
- `app/Services/PostingService.php`
- Models with cascade deletes: `StatementOfAccount`, `Payment`, `ARReceipt`, `PurchaseOrder`, `CVoucher`, `SupplierInvoice`, `PurchaseRequisition`, `StockRequisition`, `StockIssuance`
- `routes/web.php` (accounting middleware on `/posting` + `/reports/*`)
- `tests/Feature/Cluster1_ReceivablesTest.php`, `Cluster2_PayablesTest.php`, `Cluster3_InventoryTest.php`, `Cluster4_LedgerTest.php`, `Auth/LegacyAuthTest.php`, `RatesTest.php`
- `e2e/workflows.js`

## Residual notes / follow-ups

- The migration set is out of sync with the live schema and cannot be run from scratch (`create_customer_d` FK ordering; `rates` schema mismatch; live tables are MyISAM/latin1). If a clean rebuild is ever required, migrate to `php artisan db:seed`-style schema source or fix the migration ordering — out of scope here.
- `acc.login.jetus` is already password-upgraded on `acc` (from prior E2E); the login tests cover both hashed and legacy paths.
- E2E leaves uniquely-marked test rows on `acc` (SOA/AR/PR/PO/SI/CV/Payment/SR/SI/JV `E2E-*` marks) — expected on the dev clone.

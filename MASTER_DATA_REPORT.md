# Master Data, Configuration & Administration — Review Report

Date: 2026-08-07
App: `books-laravel` (legacy ERP port) — live on `http://127.0.0.1:8001` (DB `acc`), tests on DB `acc_test`.
Test login: `jetus` / `patola123`.

## Test results

| Suite | Result |
|---|---|
| PHPUnit (full, `phpunit.mysql.xml`, MySQL `acc_test`) | **130 tests, 527 assertions — 0 failures / 0 errors** |
| Playwright E2E `e2e/master-data.js` (master data flows, live app) | **48 / 48 PASS** |
| Playwright E2E `e2e/workflows.js` | **36 / 36 PASS** |
| Playwright E2E `e2e/reports.js` | **54 / 54 PASS** |
| Playwright E2E `e2e/review-pages.js` | **147 page loads / 0 problems** |

All Cluster 6–9 master-data tests (previously recorded as 26 expected red failures) are now green.

---

## Schema parity — `acc` vs `acc_test`

Verified column-for-column (name + type + nullability, in ordinal order) via `information_schema`:

| Table | Columns | Result |
|---|---|---|
| `fixed_asset` | 27 | IN SYNC |
| `fixed_asset_location` | 20 | IN SYNC |
| `customer_h` | 57 | IN SYNC |
| `customer_d` | 12 | IN SYNC |
| `book` | 11 | IN SYNC |
| `book_item` (copies) | 13 | IN SYNC |
| `item` | 16 | IN SYNC |
| `item_category` | 6 | IN SYNC |
| `employee` | 29 | IN SYNC |
| `position` | 10 | IN SYNC |
| `department` | 5 | IN SYNC |
| `rates` | 3 | IN SYNC |
| `gl_expense_cat` | 3 | IN SYNC |
| `customer_tax_type` | 8 | IN SYNC |
| `supplier_tax_type` | 9 | IN SYNC |
| `login` | 12 | IN SYNC |
| `login_type` | 15 | IN SYNC |
| `soa_h` | 39 | IN SYNC |
| `soa_d` | 34 | IN SYNC |

(`book_copy` does not exist; copies are stored in `book_item`.)

## Fresh-install parity (`php artisan migrate:fresh`)

The full migration chain now completes on a throwaway DB (`acc_migtest`, `migrate --force` → "Nothing to migrate"). Fixes:

- **`2026_06_05_144000_create_statement_tables.php`** rewritten: `soa_h` (40 cols) and `soa_d` (34 cols) now match the live legacy schema (`customer_h_id`, `total_charges`/`total_credits`/`total_amount_due`, `dup_soa_no`, `soa_replaced`, etc.). Previously the create produced a minimal stub, so every later `ALTER ... MODIFY` on those columns failed on a fresh install ("Unknown column 'customer_h_id'").
- **`2026_06_05_012752` → `2026_06_05_012753_create_customer_d_table.php`** renamed so `customer_h` (012752) migrates before `customer_d` (FK errno 150).
- **`2026_06_04_110000_create_bank_account_table.php`** gained nullable `code_gl_account VARCHAR(20)`.
- **`2026_08_04_144000_add_missing_po_columns.php`**, **`2026_08_04_144100_add_status_to_p_order_h.php`** now guarded with `hasColumn` (the `p_order_h` create already ships `delivery_date`/`total_amount`/`status`).
- **`2026_08_05_000002_restore_missing_module_columns.php`** guarded per column (`journal_h.is_posted`, `stock_issuance_h`/`_d`, `item_bal`).
- **`2026_08_07_000001_master_data_fixes.php`** `fixFixedAssetLocations()` no longer runs its back-fill `UPDATE ... SET name = location` when the legacy `location` column is absent (fresh installs).

---

## Fixes delivered

### Models
- `Customer` / `CustomerContact` / `Employee` aligned with the live legacy schema (fillables, casts, relationships).

### Controllers
- `ItemController@update` no longer zeroes stock fields it does not persist.
- `UserController@store`/`@update` hash passwords only (`password min:6|confirmed`), no `login_pass` writes.
- Dead `details()` methods removed.
- `EmployeeController` validations use legacy column names.
- `BookController` added `storeCopy` / `destroyCopy` and blocks book delete while copies exist.
- `TrainingMaterialController::download()` secured; `store()` now saves uploads to `storage/app/training-materials` (outside web root); `download()` resolves storage first with legacy-path fallback.

### Routes & views
- `routes/web.php`: master-data resources use `->except(['show'])`; routes grouped by `legacy.permission:{flag}` (`accounting`, `trading`, `fixed_assets`, `hris`, `scheduling`); added `items.show` / `items.details` and book-copy POST/DELETE routes.
- `resources/views/items/details.blade.php`, `resources/views/items/search.blade.php` added.
- `resources/views/books/show.blade.php` rewritten with copy-add form + copies table.
- `navigation.blade.php`: every `$setupGroups` item carries a `perm` key; `$can()` gates group visibility for non-admins via `loginType->{flag}`; `LegacyPermission` middleware admin-bypasses.

### Migrations
- `2026_08_07_000001_master_data_fixes.php` — idempotent, permissive-sql_mode alignment migration (applied to `acc` and `acc_test`).
- `rates` + `gl_expense_cat.parent_gl_account_id` migrations rewritten (legacy `as_of`/`dollar_rate`, `uuid` FK).

---

## Test coverage (Clusters 6–9)

- `Cluster6_MasterDataTradingTest` — item/customer/book CRUD parity, no stock zeroing, delete guards.
- `Cluster7_MasterDataAssetsHrisTest` — fixed asset new-column CRUD, employee/position/department legacy validations.
- `Cluster8_SchedulingConfigTest` — scheduling + configuration resources.
- `Cluster9_AdminPermissionsTest` — permission mapping incl. `test_navigation_is_gated_by_login_type_flags` (a trading-only user sees Trading Masters but no Accounting/Academic/Organization/Roles).

Note: tests must run with `vendor\bin\phpunit.bat -c phpunit.mysql.xml` against MySQL `acc_test`; bare `php artisan test` targets empty sqlite `:memory:` and fails.

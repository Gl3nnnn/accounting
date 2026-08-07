<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\FallbackController;

Route::get('/', WelcomeController::class);

use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('login.throttle');
Route::match(['GET', 'POST'], '/logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\GlAccountController;
use App\Http\Controllers\JournalHController;
use App\Http\Controllers\JournalDController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginTypeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\FixedAssetController;
use App\Http\Controllers\FixedAssetLocationController;
use App\Http\Controllers\SupplierInvoiceController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ARReceiptController;
use App\Http\Controllers\StatementOfAccountController;
use App\Http\Controllers\PostingController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StockRequisitionController;
use App\Http\Controllers\StockIssuanceController;
use App\Http\Controllers\CostCenterController;
use App\Http\Controllers\ExpenseItemController;
use App\Http\Controllers\PaymentItemController;
use App\Http\Controllers\CustomerTaxTypeController;
use App\Http\Controllers\SupplierTaxTypeController;
use App\Http\Controllers\CVoucherController;
use App\Http\Controllers\PurchaseRequisitionController;
use App\Http\Controllers\GlExpenseCategoryController;
use App\Http\Controllers\DocsSetupController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\TransportationVehicleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TrainingMaterialController;
use App\Http\Controllers\ItemCategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CourseCategoryController;
use App\Http\Controllers\AccountingCourseCategoryController;
use App\Http\Controllers\AcknowledgementReceiptController;
use App\Http\Controllers\RetainedEarningsController;
use App\Http\Controllers\CashFlowController;
use App\Http\Controllers\ArCompanyChargeController;
use App\Http\Controllers\LegacyReportController;

Route::middleware(['auth', 'legacy.permission:accounting'])->group(function () {
    Route::get('/gl-accounts/export/csv', [GlAccountController::class, 'exportCsv'])->name('gl-accounts.export.csv');
    Route::get('/gl-accounts', [GlAccountController::class, 'index']);
    Route::get('/gl-accounts/create', [GlAccountController::class, 'create']);
    Route::post('/gl-accounts', [GlAccountController::class, 'store']);
    Route::get('/gl-accounts/{id}/edit', [GlAccountController::class, 'edit']);
    Route::put('/gl-accounts/{id}', [GlAccountController::class, 'update']);
    Route::delete('/gl-accounts/{id}', [GlAccountController::class, 'destroy']);

    Route::get('/journal-h', [JournalHController::class, 'index']);
    Route::get('/journal-h/create', [JournalHController::class, 'create']);
    Route::post('/journal-h', [JournalHController::class, 'store']);
    Route::get('/journal-h/{id}/details', [JournalHController::class, 'details']);
    Route::get('/journal-h/{id}/edit', [JournalHController::class, 'edit']);
    Route::put('/journal-h/{id}', [JournalHController::class, 'update']);
    Route::delete('/journal-h/{id}', [JournalHController::class, 'destroy']);
    Route::post('/journal-h/{id}/post', [JournalHController::class, 'post']);
    Route::post('/journal-h/{id}/unpost', [JournalHController::class, 'unpost']);

    // Inline CRUD for journal_d
    Route::post('/journal-d/upsert', [JournalDController::class, 'upsert']);
    Route::delete('/journal-d/{id}', [JournalDController::class, 'destroy']);
});

Route::middleware(['auth', 'legacy.permission:accounting'])->group(function () {
    // Bank Accounts
    require __DIR__ . '/bank_accounts_routes.php';

    // Bank Reconciliation
    require __DIR__ . '/bank_recon_routes.php';
});

// Admin-only User & Role CRUD Management
Route::middleware(['auth'])->group(function () {
    require __DIR__ . '/beginning_inventory.php';

    Route::resource('users', UserController::class);

    Route::resource('login-types', LoginTypeController::class);
    
    // ---- Trading: Customers, Suppliers, Items ----
    Route::middleware('legacy.permission:trading')->group(function () {
        // Customers & Contacts
        Route::get('customers/export/csv', [CustomerController::class, 'exportCsv'])->name('customers.export.csv');
        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::post('customers/{id}/contacts', [CustomerController::class, 'storeContact']);
        Route::delete('customers/contacts/{contact_id}', [CustomerController::class, 'destroyContact']);

        // Suppliers
        Route::get('suppliers/export/csv', [SupplierController::class, 'exportCsv'])->name('suppliers.export.csv');
        Route::resource('suppliers', SupplierController::class)->except(['show']);

        // Inventory Items
        Route::get('/items/export/csv', [ItemController::class, 'exportCsv'])->name('items.export.csv');
        Route::get('/items/search', [ItemController::class, 'search']);
        Route::get('/items/{id}', [ItemController::class, 'details'])->whereUuid('id')->name('items.show');
        Route::resource('items', ItemController::class)->except(['show']);
        Route::resource('item-categories', ItemCategoryController::class);
    });

    // ---- Fixed Assets ----
    Route::middleware('legacy.permission:fixed_assets')->group(function () {
        Route::resource('fixed-assets', FixedAssetController::class)->except(['show']);
        Route::resource('fixed-asset-locations', FixedAssetLocationController::class)->except(['show']);
    });

    // Accounts Payable
    Route::resource('supplier-invoices', SupplierInvoiceController::class);
    Route::get('supplier-invoices/{id}/details', [SupplierInvoiceController::class, 'details'])->name('supplier-invoices.details');
    Route::post('supplier-invoices/{id}/items', [SupplierInvoiceController::class, 'addItem'])->name('supplier-invoices.addItem');
    Route::delete('supplier-invoices/{id}/items/{itemId}', [SupplierInvoiceController::class, 'deleteItem'])->name('supplier-invoices.deleteItem');
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::get('purchase-orders/{id}/details', [PurchaseOrderController::class, 'details'])->name('purchase-orders.details');
    Route::post('purchase-orders/{id}/items', [PurchaseOrderController::class, 'addItem'])->name('purchase-orders.addItem');
    Route::delete('purchase-orders/{id}/items/{itemId}', [PurchaseOrderController::class, 'deleteItem'])->name('purchase-orders.deleteItem');
    Route::resource('acknowledgement-receipts', AcknowledgementReceiptController::class);

    // Accounts Receivable
    Route::resource('ar-receipts', ARReceiptController::class);
    // Non-standard "details" view (used by ar_receipts/index.blade.php)
    Route::get('/ar-receipts/{id}/details', [ARReceiptController::class, 'details'])->name('ar-receipts.details');
    Route::post('ar-receipts/{receipt}/details', [ARReceiptController::class, 'storeDetail'])->name('ar-receipts.details.store');
    Route::delete('ar-receipts/{receipt}/details/{detail}', [ARReceiptController::class, 'destroyDetail'])->name('ar-receipts.details.destroy');

    Route::resource('statements', StatementOfAccountController::class);
    Route::post('statements/{statement}/details', [StatementOfAccountController::class, 'storeDetail'])->name('statements.details.store');
    Route::delete('statements/{statement}/details/{detail}', [StatementOfAccountController::class, 'destroyDetail'])->name('statements.details.destroy');


    // Posting Engine & Financial Reports require the accounting permission.
    Route::middleware('legacy.permission:accounting')->group(function () {
        Route::get('/posting', [PostingController::class, 'index']);
        Route::post('/posting', [PostingController::class, 'post']);
        Route::get('/posting/trial-balance', [PostingController::class, 'trialBalance']);
        Route::post('/posting/repost', [PostingController::class, 'repost']);

        // NOTE: These must not be redirected to /posting.
        // If you have legacy catch-all redirects, add them AFTER these routes.
        Route::get('/reports', [FinancialReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/trial-balance/csv', [FinancialReportController::class, 'exportTrialBalanceCsv'])->name('reports.trial-balance.csv');
        Route::get('/reports/trial-balance/xlsx', [FinancialReportController::class, 'exportTrialBalanceXlsx'])->name('reports.trial-balance.xlsx');
        Route::get('/reports/trial-balance', [FinancialReportController::class, 'trialBalance'])->name('reports.trial-balance');
        Route::get('/reports/income-statement/csv', [FinancialReportController::class, 'exportIncomeStatementCsv'])->name('reports.income-statement.csv');
        Route::get('/reports/income-statement/xlsx', [FinancialReportController::class, 'exportIncomeStatementXlsx'])->name('reports.income-statement.xlsx');
        Route::get('/reports/income-statement', [FinancialReportController::class, 'incomeStatement'])->name('reports.income-statement');
        Route::get('/reports/balance-sheet/csv', [FinancialReportController::class, 'exportBalanceSheetCsv'])->name('reports.balance-sheet.csv');
        Route::get('/reports/balance-sheet/xlsx', [FinancialReportController::class, 'exportBalanceSheetXlsx'])->name('reports.balance-sheet.xlsx');
        Route::get('/reports/balance-sheet', [FinancialReportController::class, 'balanceSheet'])->name('reports.balance-sheet');
        Route::get('/reports/general-ledger', [FinancialReportController::class, 'generalLedger'])->name('reports.general-ledger');
Route::get('/reports/general-ledger/csv', [FinancialReportController::class, 'exportGeneralLedgerCsv'])->name('reports.general-ledger.csv');
Route::get('/reports/general-ledger/xlsx', [FinancialReportController::class, 'exportGeneralLedgerXlsx'])->name('reports.general-ledger.xlsx');

        // AR Reports
        Route::get('/reports/ar-company-charge/csv', [ArCompanyChargeController::class, 'exportCsv'])->name('reports.ar-company-charge.csv');
        Route::get('/reports/ar-company-charge/xlsx', [ArCompanyChargeController::class, 'exportXlsx'])->name('reports.ar-company-charge-xlsx');
        Route::get('/reports/ar-company-charge', [ArCompanyChargeController::class, 'index'])->name('reports.ar-company-charge');
        // Legacy menu item uses this route name/path; implement it as the same view for now.
        Route::get('/reports/ar-personal-accounts', [ArCompanyChargeController::class, 'index'])->name('reports.ar-personal-accounts');
        Route::get('/reports/ar-personal-accounts/xlsx', [ArCompanyChargeController::class, 'exportXlsx'])->name('reports.ar-personal-accounts-xlsx');

        Route::get('/reports/customer-ledger', [ArCompanyChargeController::class, 'index'])->name('reports.customer-ledger');
        Route::get('/reports/customer-ledger/xlsx', [ArCompanyChargeController::class, 'exportXlsx'])->name('reports.customer-ledger-xlsx');
        Route::get('/reports/collections', [ArCompanyChargeController::class, 'index'])->name('reports.collections');
        Route::get('/reports/collections/xlsx', [ArCompanyChargeController::class, 'exportXlsx'])->name('reports.collections-xlsx');
        Route::get('/reports/purchases', [LegacyReportController::class, 'show'])->defaults('report', 'purchases')->name('reports.purchases');
        Route::get('/reports/purchases/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'purchases')->name('reports.purchases-xlsx');
        Route::get('/reports/accounts-payable', [LegacyReportController::class, 'show'])->defaults('report', 'accounts-payable')->name('reports.accounts-payable');
        Route::get('/reports/accounts-payable/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'accounts-payable')->name('reports.accounts-payable-xlsx');
        Route::get('/reports/inventory-summary', [LegacyReportController::class, 'show'])->defaults('report', 'inventory-summary')->name('reports.inventory-summary');
        Route::get('/reports/inventory-summary/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'inventory-summary')->name('reports.inventory-summary-xlsx');
        Route::get('/reports/inventory', [LegacyReportController::class, 'show'])->defaults('report', 'inventory')->name('reports.inventory');
        Route::get('/reports/inventory/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'inventory')->name('reports.inventory-xlsx');
        Route::get('/reports/expense-summary', [LegacyReportController::class, 'show'])->defaults('report', 'expense-summary')->name('reports.expense-summary');
        Route::get('/reports/expense-summary/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'expense-summary')->name('reports.expense-summary-xlsx');
        Route::get('/reports/ae-expenses', [LegacyReportController::class, 'show'])->defaults('report', 'ae-expenses')->name('reports.ae-expenses');
        Route::get('/reports/ae-expenses/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'ae-expenses')->name('reports.ae-expenses-xlsx');
        Route::get('/reports/transportation-expenses', [LegacyReportController::class, 'show'])->defaults('report', 'transportation-expenses')->name('reports.transportation-expenses');
        Route::get('/reports/transportation-expenses/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'transportation-expenses')->name('reports.transportation-expenses-xlsx');
        Route::get('/reports/vat-relief', [LegacyReportController::class, 'show'])->defaults('report', 'vat-relief')->name('reports.vat-relief');
        Route::get('/reports/vat-relief/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'vat-relief')->name('reports.vat-relief-xlsx');
        Route::get('/reports/summary-lists', [LegacyReportController::class, 'show'])->defaults('report', 'summary-lists')->name('reports.summary-lists');
        Route::get('/reports/summary-lists/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'summary-lists')->name('reports.summary-lists-xlsx');
        Route::get('/reports/sales-refunds-summary', [LegacyReportController::class, 'show'])->defaults('report', 'sales-refunds-summary')->name('reports.sales-refunds-summary');
        Route::get('/reports/sales-refunds-summary/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'sales-refunds-summary')->name('reports.sales-refunds-summary-xlsx');
        Route::get('/reports/disbursement-journal', [LegacyReportController::class, 'show'])->defaults('report', 'disbursement-journal')->name('reports.disbursement-journal');
        Route::get('/reports/disbursement-journal/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'disbursement-journal')->name('reports.disbursement-journal-xlsx');
        Route::get('/reports/custom-writer', [LegacyReportController::class, 'show'])->defaults('report', 'custom-writer')->name('reports.custom-writer');
        Route::get('/reports/custom-writer/xlsx', [LegacyReportController::class, 'export'])->defaults('report', 'custom-writer')->name('reports.custom-writer-xlsx');

        Route::get('/reports/retained-earnings/csv', [RetainedEarningsController::class, 'exportCsv'])->name('reports.retained-earnings.csv');
        Route::get('/reports/retained-earnings/xlsx', [RetainedEarningsController::class, 'exportXlsx'])->name('reports.retained-earnings.xlsx');
        Route::get('/reports/retained-earnings', [RetainedEarningsController::class, 'index'])->name('reports.retained-earnings');

        Route::get('/reports/cash-flow/csv', [CashFlowController::class, 'exportCsv'])->name('reports.cash-flow.csv');
        Route::get('/reports/cash-flow/xlsx', [CashFlowController::class, 'exportXlsx'])->name('reports.cash-flow.xlsx');
        Route::get('/reports/cash-flow', [CashFlowController::class, 'index'])->name('reports.cash-flow');
    });

    // ---- HRIS ----
    Route::middleware('legacy.permission:hris')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show']);
        Route::resource('positions', PositionController::class);
        Route::resource('departments', DepartmentController::class);
    });

    // Payments
    Route::resource('payments', PaymentController::class);
    Route::post('payments/{payment}/details', [PaymentController::class, 'storeDetail'])->name('payments.details.store');
    Route::delete('payments/{payment}/details/{detail}', [PaymentController::class, 'destroyDetail'])->name('payments.details.destroy');

    // Stock Management
    Route::resource('stock-requisitions', StockRequisitionController::class);
    Route::get('stock-requisitions/{id}/details', [StockRequisitionController::class, 'details'])->name('stock-requisitions.details');
    Route::get('stock-requisitions/{id}/items/{itemId}/edit', [StockRequisitionController::class, 'editItem'])->name('stock-requisitions.items.edit');
    Route::put('stock-requisitions/{id}/items/{itemId}', [StockRequisitionController::class, 'updateItem'])->name('stock-requisitions.items.update');
    Route::post('stock-requisitions/{id}/items', [StockRequisitionController::class, 'addItem'])->name('stock-requisitions.addItem');
    Route::delete('stock-requisitions/{id}/items/{itemId}', [StockRequisitionController::class, 'deleteItem'])->name('stock-requisitions.deleteItem');
    Route::resource('stock-issuances', StockIssuanceController::class);
    Route::get('stock-issuances/{id}/details', [StockIssuanceController::class, 'details'])->name('stock-issuances.details');
    Route::post('stock-issuances/{id}/items', [StockIssuanceController::class, 'addItem'])->name('stock-issuances.addItem');
    Route::delete('stock-issuances/{id}/items/{itemId}', [StockIssuanceController::class, 'deleteItem'])->name('stock-issuances.deleteItem');

    // ---- Accounting: Master Config ----
    Route::middleware('legacy.permission:accounting')->group(function () {
        // Cost Centers
        Route::resource('cost-centers', CostCenterController::class);

        // Expense Items
        Route::resource('expense-items', ExpenseItemController::class);

        // Payment Items
        Route::resource('payment-items', PaymentItemController::class);

        // Customer Tax Types
        Route::resource('customer-tax-types', CustomerTaxTypeController::class);

        // Supplier Tax Types
        Route::resource('supplier-tax-types', SupplierTaxTypeController::class);

        // GL Expense Categories
        Route::resource('gl-expense-categories', GlExpenseCategoryController::class);

        // Document Setup
        Route::resource('docs-setup', DocsSetupController::class);

        // Exchange Rates
        Route::resource('rates', RateController::class);
    });

    // CVouchers
    Route::resource('cvouchers', CVoucherController::class);
    Route::put('cvouchers/{id}/status', [CVoucherController::class, 'updateStatus'])->name('cvouchers.updateStatus');
    Route::post('cvouchers/{id}/items', [CVoucherController::class, 'addItem'])->name('cvouchers.addItem');
    Route::delete('cvouchers/{id}/items/{itemId}', [CVoucherController::class, 'deleteItem'])->name('cvouchers.deleteItem');

    // Purchase Requisitions
    Route::resource('purchase-requisitions', PurchaseRequisitionController::class);
    Route::post('purchase-requisitions/{id}/items', [PurchaseRequisitionController::class, 'addItem'])->name('purchase-requisitions.addItem');
    Route::put('purchase-requisitions/{id}/items/{itemId}', [PurchaseRequisitionController::class, 'updateItem'])->name('purchase-requisitions.updateItem');
    Route::delete('purchase-requisitions/{id}/items/{itemId}', [PurchaseRequisitionController::class, 'deleteItem'])->name('purchase-requisitions.deleteItem');

    // ---- Trading: Transportation Vehicles ----
    Route::middleware('legacy.permission:trading')->group(function () {
        Route::resource('transportation-vehicles', TransportationVehicleController::class);
    });

    // ---- Scheduling: Academic & Training ----
    Route::middleware('legacy.permission:scheduling')->group(function () {
        Route::resource('courses', CourseController::class);
        Route::resource('course-categories', CourseCategoryController::class);
        Route::resource('accounting-course-categories', AccountingCourseCategoryController::class)->except(['show']);
        Route::resource('training-materials', TrainingMaterialController::class);
        Route::get('training-materials/{trainingMaterial}/download', [TrainingMaterialController::class, 'download'])->name('training-materials.download');
        Route::resource('books', BookController::class);
        Route::post('books/{book}/copies', [BookController::class, 'storeCopy'])->name('books.copies.store');
        Route::delete('books/copies/{copy}', [BookController::class, 'destroyCopy'])->name('books.copies.destroy');
    });
});

// Catch-all fallback route for 404 pages
Route::fallback(FallbackController::class);

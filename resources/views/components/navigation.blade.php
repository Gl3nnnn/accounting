@props(['mobile' => false])

@php
    $iconSize = 'h-[18px] w-[18px]';
    $iconStroke = 'stroke-[2]';
    $linkBase = 'flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-semibold transition-all duration-200';
    $linkIdle = 'text-slate-600 hover:bg-sky-50 hover:text-sky-950 hover:translate-x-1';
    $linkActive = 'bg-sky-100 text-sky-950 ring-1 ring-inset ring-sky-200';
    $sectionLabel = 'px-3 pb-1 pt-3 text-[11px] font-extrabold uppercase tracking-[0.16em] text-sky-700';
    $chevronClass = 'h-4 w-4 text-sky-500 transition-transform duration-200 group-hover:rotate-180 group-hover:text-sky-700';

    $isActive = fn ($patterns) => request()->is((array) $patterns);
    $linkClass = fn ($patterns = []) => $linkBase . ' ' . ($isActive($patterns) ? $linkActive : $linkIdle);

    $transactions = [
        'Receivables' => [
            ['label' => 'Statement of Account', 'url' => url('/statements'), 'active' => ['statements', 'statements/*'], 'icon' => 'file-text'],
            ['label' => 'Payments', 'url' => url('/payments'), 'active' => ['payments', 'payments/*'], 'icon' => 'credit-card'],
            ['label' => 'AR Receipts', 'url' => url('/ar-receipts'), 'active' => ['ar-receipts', 'ar-receipts/*'], 'icon' => 'receipt'],
            ['label' => 'Acknowledgement Receipts', 'url' => url('/acknowledgement-receipts'), 'active' => ['acknowledgement-receipts', 'acknowledgement-receipts/*'], 'icon' => 'file-check'],
        ],
        'Payables' => [
            ['label' => 'Supplier Invoices', 'url' => url('/supplier-invoices'), 'active' => ['supplier-invoices', 'supplier-invoices/*'], 'icon' => 'file-text'],
            ['label' => 'Purchase Requests', 'url' => url('/purchase-requisitions'), 'active' => ['purchase-requisitions', 'purchase-requisitions/*'], 'icon' => 'clipboard-list'],
            ['label' => 'Purchase Orders', 'url' => url('/purchase-orders'), 'active' => ['purchase-orders', 'purchase-orders/*'], 'icon' => 'shopping-cart'],
            ['label' => 'Check Vouchers', 'url' => url('/cvouchers'), 'active' => ['cvouchers', 'cvouchers/*'], 'icon' => 'ticket'],
        ],
        'Inventory & Operations' => [
            ['label' => 'Supplies Requisitions', 'url' => url('/stock-requisitions'), 'active' => ['stock-requisitions', 'stock-requisitions/*'], 'icon' => 'package'],
            ['label' => 'Stock Issuances', 'url' => url('/stock-issuances'), 'active' => ['stock-issuances', 'stock-issuances/*'], 'icon' => 'package-minus'],
            ['label' => 'Beginning Inventory', 'url' => url('/beginning-inventory'), 'active' => ['beginning-inventory', 'beginning-inventory/*'], 'icon' => 'warehouse'],
        ],
'Ledger' => [
            ['label' => 'Journal Entries', 'url' => url('/journal-h'), 'active' => ['journal-h', 'journal-h/*'], 'icon' => 'book-open'],
        ],
    ];

    $reportGroups = [
        'Financial Statements' => [
            ['label' => 'General Ledger', 'url' => url('/reports/general-ledger'), 'active' => ['reports/general-ledger', 'reports/general-ledger/*'], 'icon' => 'book'],
            ['label' => 'Trial Balance', 'url' => url('/reports/trial-balance'), 'active' => ['reports/trial-balance', 'reports/trial-balance/*'], 'icon' => 'scale'],
            ['label' => 'Income Statement', 'url' => url('/reports/income-statement'), 'active' => ['reports/income-statement', 'reports/income-statement/*'], 'icon' => 'trending-up'],
            ['label' => 'Statement of Retained Earnings', 'url' => url('/reports/retained-earnings'), 'active' => ['reports/retained-earnings'], 'icon' => 'piggy-bank'],
            ['label' => 'Statement of Cash Flow', 'url' => url('/reports/cash-flow'), 'active' => ['reports/cash-flow'], 'icon' => 'banknote'],
            ['label' => 'Statement of Financial Position', 'url' => url('/reports/balance-sheet'), 'active' => ['reports/balance-sheet'], 'icon' => 'chart-pie'],
        ],
        'Accounts Receivable' => [
            ['label' => 'AR - Company Charge', 'url' => url('/reports/ar-company-charge'), 'active' => ['reports/ar-company-charge'], 'icon' => 'building'],
            ['label' => 'AR - Personal Accounts', 'url' => url('/reports/ar-personal-accounts'), 'active' => ['reports/ar-personal-accounts'], 'icon' => 'user'],
            ['label' => 'Customer Ledger', 'url' => url('/reports/customer-ledger'), 'active' => ['reports/customer-ledger'], 'icon' => 'book-open'],
            ['label' => 'Collection Reports', 'url' => url('/reports/collections'), 'active' => ['reports/collections'], 'icon' => 'banknote'],
        ],
        'Accounts Payable' => [
            ['label' => 'Purchases', 'url' => url('/reports/purchases'), 'active' => ['reports/purchases'], 'icon' => 'shopping-cart'],
            ['label' => 'Accounts Payable', 'url' => url('/reports/accounts-payable'), 'active' => ['reports/accounts-payable'], 'icon' => 'receipt'],
        ],
        'Inventory' => [
            ['label' => 'Summary of Inventory', 'url' => url('/reports/inventory-summary'), 'active' => ['reports/inventory-summary'], 'icon' => 'clipboard-list'],
            ['label' => 'Inventory Reports', 'url' => url('/reports/inventory'), 'active' => ['reports/inventory'], 'icon' => 'warehouse'],
        ],
        'Expense' => [
            ['label' => 'Summary of Expenses', 'url' => url('/reports/expense-summary'), 'active' => ['reports/expense-summary'], 'icon' => 'trending-down'],
            ['label' => 'Summary of AE Expenses', 'url' => url('/reports/ae-expenses'), 'active' => ['reports/ae-expenses'], 'icon' => 'calculator'],
            ['label' => 'Transportation Expenses', 'url' => url('/reports/transportation-expenses'), 'active' => ['reports/transportation-expenses'], 'icon' => 'truck'],
        ],
        'Operational' => [
            ['label' => 'VAT Relief Schedule', 'url' => url('/reports/vat-relief'), 'active' => ['reports/vat-relief'], 'icon' => 'landmark'],
            ['label' => 'Summary Lists', 'url' => url('/reports/summary-lists'), 'active' => ['reports/summary-lists'], 'icon' => 'list'],
            ['label' => 'Sales Refunds Summary', 'url' => url('/reports/sales-refunds-summary'), 'active' => ['reports/sales-refunds-summary'], 'icon' => 'rotate-ccw'],
            ['label' => 'Disbursement Journal', 'url' => url('/reports/disbursement-journal'), 'active' => ['reports/disbursement-journal'], 'icon' => 'book'],
            ['label' => 'Custom Report Writer', 'url' => url('/reports/custom-writer'), 'active' => ['reports/custom-writer'], 'icon' => 'file-code'],
        ],
    ];

    $setupGroups = [
        'Accounting Configuration' => [
            ['label' => 'Chart of Accounts', 'url' => url('/gl-accounts'), 'active' => ['gl-accounts', 'gl-accounts/*'], 'icon' => 'list', 'perm' => 'accounting'],
            ['label' => 'Bank Accounts', 'url' => url('/bank-accounts'), 'active' => ['bank-accounts', 'bank-accounts/*'], 'icon' => 'landmark', 'perm' => 'accounting'],
            ['label' => 'Bank Reconciliation', 'url' => url('/bank-recon'), 'active' => ['bank-recon', 'bank-recon/*'], 'icon' => 'scale', 'perm' => 'accounting'],
            ['label' => 'Cost Centers', 'url' => url('/cost-centers'), 'active' => ['cost-centers', 'cost-centers/*'], 'icon' => 'map-pin', 'perm' => 'accounting'],
            ['label' => 'Expense Items', 'url' => url('/expense-items'), 'active' => ['expense-items', 'expense-items/*'], 'icon' => 'receipt', 'perm' => 'accounting'],
            ['label' => 'Payment Items', 'url' => url('/payment-items'), 'active' => ['payment-items', 'payment-items/*'], 'icon' => 'credit-card', 'perm' => 'accounting'],
            ['label' => 'Customer Tax Types', 'url' => url('/customer-tax-types'), 'active' => ['customer-tax-types', 'customer-tax-types/*'], 'icon' => 'percent', 'perm' => 'accounting'],
            ['label' => 'Suppliers Tax Types', 'url' => url('/supplier-tax-types'), 'active' => ['supplier-tax-types', 'supplier-tax-types/*'], 'icon' => 'percent', 'perm' => 'accounting'],
            ['label' => 'GL Expense Categories', 'url' => url('/gl-expense-categories'), 'active' => ['gl-expense-categories', 'gl-expense-categories/*'], 'icon' => 'folder-tree', 'perm' => 'accounting'],
            ['label' => 'US Dollar Rates', 'url' => url('/rates'), 'active' => ['rates', 'rates/*'], 'icon' => 'dollar-sign', 'perm' => 'accounting'],
            ['label' => 'Documents Setup', 'url' => url('/docs-setup'), 'active' => ['docs-setup', 'docs-setup/*'], 'icon' => 'file-cog', 'perm' => 'accounting'],
        ],
        'Trading Masters' => [
            ['label' => 'Customers', 'url' => url('/customers'), 'active' => ['customers', 'customers/*'], 'icon' => 'users', 'perm' => 'trading'],
            ['label' => 'Suppliers', 'url' => url('/suppliers'), 'active' => ['suppliers', 'suppliers/*'], 'icon' => 'truck', 'perm' => 'trading'],
            ['label' => 'Items', 'url' => url('/items'), 'active' => ['items', 'items/*'], 'icon' => 'package', 'perm' => 'trading'],
            ['label' => 'Fixed Assets', 'url' => url('/fixed-assets'), 'active' => ['fixed-assets', 'fixed-assets/*'], 'icon' => 'building', 'perm' => 'fixed_assets'],
            ['label' => 'Asset Locations', 'url' => url('/fixed-asset-locations'), 'active' => ['fixed-asset-locations', 'fixed-asset-locations/*'], 'icon' => 'map-pin', 'perm' => 'fixed_assets'],
            ['label' => 'Transportation Vehicles', 'url' => url('/transportation-vehicles'), 'active' => ['transportation-vehicles', 'transportation-vehicles/*'], 'icon' => 'truck', 'perm' => 'trading'],
        ],
        'Academic & Training' => [
            ['label' => 'Courses', 'url' => url('/courses'), 'active' => ['courses', 'courses/*'], 'icon' => 'graduation-cap', 'perm' => 'scheduling'],
            ['label' => 'Course Categories', 'url' => url('/course-categories'), 'active' => ['course-categories', 'course-categories/*'], 'icon' => 'folder', 'perm' => 'scheduling'],
            ['label' => 'Accounting Course Categories', 'url' => url('/accounting-course-categories'), 'active' => ['accounting-course-categories', 'accounting-course-categories/*'], 'icon' => 'folder-tree', 'perm' => 'scheduling'],
            ['label' => 'Training Materials', 'url' => url('/training-materials'), 'active' => ['training-materials', 'training-materials/*'], 'icon' => 'book-open', 'perm' => 'scheduling'],
            ['label' => 'Books', 'url' => url('/books'), 'active' => ['books', 'books/*'], 'icon' => 'library', 'perm' => 'scheduling'],
        ],
        'Organization' => [
            ['label' => 'Employees', 'url' => url('/employees'), 'active' => ['employees', 'employees/*'], 'icon' => 'users', 'perm' => 'hris'],
            ['label' => 'Positions', 'url' => url('/positions'), 'active' => ['positions', 'positions/*'], 'icon' => 'briefcase', 'perm' => 'hris'],
            ['label' => 'Departments', 'url' => url('/departments'), 'active' => ['departments', 'departments/*'], 'icon' => 'building-2', 'perm' => 'hris'],
        ],
    ];

$dropdownPanel = 'absolute left-0 top-full z-[1000] mt-2 rounded-xl border border-sky-100 bg-white p-2 shadow-2xl shadow-sky-950/10 ring-1 ring-sky-950/5 opacity-0 invisible translate-y-2 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 bb-dropdown';
    $megaGrid = 'grid grid-cols-1 gap-2 p-1';
    $buttonClass = fn ($patterns) => 'flex items-center gap-2 rounded-xl px-3.5 py-2 text-sm font-bold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-sky-300/70 ' . ($isActive($patterns) ? 'bg-sky-950 text-white shadow-lg shadow-sky-950/15' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-950');
    $navUser = Auth::user();
    $can = fn ($flag) => $navUser && ($navUser->isAdmin() || (($navUser->loginType->{$flag} ?? 'N') === 'Y'));
    $setupGroups = collect($setupGroups)
        ->map(fn ($items) => collect($items)->filter(fn ($item) => $can($item['perm']))->values()->all())
        ->reject(fn ($items) => empty($items))
        ->all();
@endphp

@auth
<ul class="{{ $mobile ? 'flex flex-wrap items-center gap-1.5' : 'flex items-center gap-1 lg:gap-1.5' }}">
    <li>
        <a href="{{ url('/') }}" class="{{ $linkClass(['/', 'dashboard']) }}" aria-label="Dashboard" data-nav-group="Dashboard">
            <i data-lucide="layout-dashboard" class="{{ $iconSize }} {{ $iconStroke }}"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="group relative">
        <button type="button" class="{{ $buttonClass(['statements*', 'payments*', 'ar-receipts*', 'acknowledgement-receipts*', 'supplier-invoices*', 'purchase-requisitions*', 'stock-requisitions*', 'purchase-orders*', 'cvouchers*', 'journal-h*', 'stock-issuances*', 'beginning-inventory*', 'posting*']) }}" aria-haspopup="true" aria-label="Transactions">
            <i data-lucide="receipt-text" class="{{ $iconSize }} {{ $iconStroke }}"></i>
            <span>Transactions</span>
            <i data-lucide="chevron-down" class="{{ $chevronClass }}"></i>
        </button>
<div class="{{ $dropdownPanel }} w-80">
            @foreach ($transactions as $group => $items)
                <div class="{{ $sectionLabel }}">{{ $group }}</div>
                @foreach ($items as $item)
                    <a href="{{ $item['url'] }}" class="{{ $linkClass($item['active']) }}" data-nav-group="Transactions · {{ $group }}">
                        <i data-lucide="{{ $item['icon'] }}" class="{{ $iconSize }} {{ $iconStroke }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            @endforeach
        </div>
    </li>

    <li class="group relative">
        <button type="button" class="{{ $buttonClass(['reports*']) }}" aria-haspopup="true" aria-label="Reports">
            <i data-lucide="file-bar-chart" class="{{ $iconSize }} {{ $iconStroke }}"></i>
            <span>Reports</span>
            <i data-lucide="chevron-down" class="{{ $chevronClass }}"></i>
        </button>
<div class="{{ $dropdownPanel }} left-0 right-0 mx-auto bb-megamenu w-[min(62rem,calc(100vw-2rem))]">
            <div class="{{ $megaGrid }}">
                @foreach ($reportGroups as $group => $items)
                    <section class="rounded-xl bg-sky-50/70 p-2 ring-1 ring-sky-100">
                        <div class="{{ $sectionLabel }} pt-1">{{ $group }}</div>
                        @foreach ($items as $item)
                            <a href="{{ $item['url'] }}" class="{{ $linkClass($item['active']) }}" data-nav-group="Reports · {{ $group }}">
                                <i data-lucide="{{ $item['icon'] }}" class="{{ $iconSize }} {{ $iconStroke }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </section>
                @endforeach
            </div>
        </div>
    </li>

    <li class="group relative">
        <button type="button" class="{{ $buttonClass(['gl-accounts*', 'bank-accounts*', 'bank-recon*', 'customers*', 'suppliers*', 'items*', 'fixed-assets*', 'employees*', 'positions*', 'departments*', 'cost-centers*', 'expense-items*', 'payment-items*', 'customer-tax-types*', 'supplier-tax-types*', 'gl-expense-categories*', 'docs-setup*', 'rates*', 'transportation-vehicles*', 'courses*', 'course-categories*', 'accounting-course-categories*', 'training-materials*', 'books*']) }}" aria-haspopup="true" aria-label="Setup">
            <i data-lucide="settings" class="{{ $iconSize }} {{ $iconStroke }}"></i>
            <span>Setup</span>
            <i data-lucide="chevron-down" class="{{ $chevronClass }}"></i>
        </button>
<div class="{{ $dropdownPanel }} right-0 left-auto bb-megamenu w-[min(58rem,calc(100vw-2rem))]">
            <div class="{{ $megaGrid }}">
                @foreach ($setupGroups as $group => $items)
                    <section class="rounded-xl bg-sky-50/70 p-2 ring-1 ring-sky-100">
                        <div class="{{ $sectionLabel }} pt-1">{{ $group }}</div>
                        @foreach ($items as $item)
                            <a href="{{ $item['url'] }}" class="{{ $linkClass($item['active']) }}" data-nav-group="Setup · {{ $group }}">
                                <i data-lucide="{{ $item['icon'] }}" class="{{ $iconSize }} {{ $iconStroke }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </section>
                @endforeach

                @if(Auth::user()->isAdmin())
                    <section class="rounded-xl bg-sky-50/70 p-2 ring-1 ring-sky-100">
                        <div class="{{ $sectionLabel }} pt-1">Security</div>
                        <div class="mt-2 flex flex-col gap-0.5">
                            <a href="{{ url('/users') }}" class="{{ $linkClass(['users', 'users/*']) }}" data-nav-group="Setup · Security">
                                <i data-lucide="user-cog" class="{{ $iconSize }} {{ $iconStroke }}"></i>
                                <span>User Management</span>
                            </a>
                            <a href="{{ url('/login-types') }}" class="{{ $linkClass(['login-types', 'login-types/*']) }}" data-nav-group="Setup · Security">
                                <i data-lucide="shield-check" class="{{ $iconSize }} {{ $iconStroke }}"></i>
                                <span>Roles & Permissions</span>
                            </a>
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </li>
</ul>
@endauth
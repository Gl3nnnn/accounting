@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Financial Reports"
        description="Browse the most-used accounting and operational reports from one place."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Reports', 'href' => url('/reports')]]"
    />

    <x-panel-card>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('reports.trial-balance') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Trial Balance</div>
                <div class="mt-1 text-sm text-slate-600">View account balances</div>
            </a>
            <a href="{{ route('reports.income-statement') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Income Statement</div>
                <div class="mt-1 text-sm text-slate-600">Revenue & expenses</div>
            </a>
            <a href="{{ route('reports.balance-sheet') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Balance Sheet</div>
                <div class="mt-1 text-sm text-slate-600">Assets & liabilities</div>
            </a>
            <a href="{{ route('reports.general-ledger') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">General Ledger</div>
                <div class="mt-1 text-sm text-slate-600">Detailed transactions</div>
            </a>

            <a href="{{ route('reports.retained-earnings') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Retained Earnings</div>
                <div class="mt-1 text-sm text-slate-600">Net income summary</div>
            </a>

            <a href="{{ route('reports.cash-flow') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Cash Flow</div>
                <div class="mt-1 text-sm text-slate-600">Cash flow overview</div>
            </a>

            <a href="{{ route('reports.ar-company-charge') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">AR - Company Charge</div>
                <div class="mt-1 text-sm text-slate-600">Company receivables</div>
            </a>
            <a href="{{ route('reports.ar-personal-accounts') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">AR - Personal Accounts</div>
                <div class="mt-1 text-sm text-slate-600">Personal receivables</div>
            </a>
            <a href="{{ route('reports.customer-ledger') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Customer Ledger</div>
                <div class="mt-1 text-sm text-slate-600">Customer transactions</div>
            </a>
            <a href="{{ route('reports.collections') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Collections</div>
                <div class="mt-1 text-sm text-slate-600">Collection reports</div>
            </a>

            <a href="{{ route('reports.purchases') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Purchases</div>
                <div class="mt-1 text-sm text-slate-600">Supplier invoices</div>
            </a>
            <a href="{{ route('reports.accounts-payable') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Accounts Payable</div>
                <div class="mt-1 text-sm text-slate-600">Supplier payables</div>
            </a>
            <a href="{{ route('reports.expense-summary') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Summary of Expenses</div>
                <div class="mt-1 text-sm text-slate-600">Expense accounts</div>
            </a>
            <a href="{{ route('reports.inventory-summary') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Summary of Inventory</div>
                <div class="mt-1 text-sm text-slate-600">Inventory balances</div>
            </a>
            <a href="{{ route('reports.inventory') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Inventory Reports</div>
                <div class="mt-1 text-sm text-slate-600">Item movement & balances</div>
            </a>
            <a href="{{ route('reports.ae-expenses') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Summary of AE Expenses</div>
                <div class="mt-1 text-sm text-slate-600">Admin & employee expenses</div>
            </a>
            <a href="{{ route('reports.transportation-expenses') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Transportation Expenses</div>
                <div class="mt-1 text-sm text-slate-600">Transport & vehicle costs</div>
            </a>
            <a href="{{ route('reports.vat-relief') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">VAT Relief Schedule</div>
                <div class="mt-1 text-sm text-slate-600">Acknowledgment receipts</div>
            </a>
            <a href="{{ route('reports.summary-lists') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Summary Lists</div>
                <div class="mt-1 text-sm text-slate-600">Customer & supplier lists</div>
            </a>
            <a href="{{ route('reports.sales-refunds-summary') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Sales Refunds Summary</div>
                <div class="mt-1 text-sm text-slate-600">Revenue fund refunds</div>
            </a>
            <a href="{{ route('reports.disbursement-journal') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Disbursement Journal</div>
                <div class="mt-1 text-sm text-slate-600">Payments & check vouchers</div>
            </a>
            <a href="{{ route('reports.custom-writer') }}" class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-sm">
                <div class="text-lg font-black text-sky-950">Custom Report Writer</div>
                <div class="mt-1 text-sm text-slate-600">Saved report definitions</div>
            </a>
        </div>
    </x-panel-card>
</div>
@endsection

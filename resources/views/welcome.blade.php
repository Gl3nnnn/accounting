@extends('layouts.default')

@section('content')
@php
    use App\Models\GlAccount;
    use App\Models\Customer;
    use App\Models\Supplier;
    use App\Models\JournalH;

    $stats = [];
    try { $stats['gl_accounts'] = GlAccount::count(); } catch (\Throwable $e) { $stats['gl_accounts'] = 0; }
    try { $stats['customers'] = Customer::count(); } catch (\Throwable $e) { $stats['customers'] = 0; }
    try { $stats['suppliers'] = Supplier::count(); } catch (\Throwable $e) { $stats['suppliers'] = 0; }
    try { $stats['journals'] = JournalH::count(); } catch (\Throwable $e) { $stats['journals'] = 0; }

    $dashboardActionBase = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-2xl border px-5 py-2.5 text-sm font-extrabold leading-5 shadow-sm transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-400';
    $dashboardActionPrimary = $dashboardActionBase . ' border-sky-950 bg-sky-950 text-white shadow-sky-950/10 hover:border-sky-800 hover:bg-sky-800 active:bg-sky-900';
    $dashboardActionSecondary = $dashboardActionBase . ' border-sky-200 bg-white text-sky-950 shadow-sky-950/5 hover:border-sky-300 hover:bg-sky-50 active:bg-sky-100';
    $dashboardActionIcon = 'h-4 w-4 shrink-0';
@endphp

<div class="space-y-8">
    @auth
    {{-- Welcome Banner --}}
    <section class="flex flex-col gap-4 rounded-[1.75rem] border border-sky-100 bg-gradient-to-br from-sky-50 via-white to-white p-6 shadow-sm shadow-sky-950/[0.04] sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="mb-3 flex items-center gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="Compass Accounting" class="h-8 w-auto object-contain">
            </div>
            <h1 class="text-2xl font-black tracking-tight text-sky-950">
                Welcome back, {{ Auth::user()->login_name }}
            </h1>
            <p class="mt-1 text-sm font-medium text-slate-500">
                {{ now()->format('l, F j, Y') }} &middot; {{ Auth::user()->loginType->desc_login_type ?? 'User' }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ url('/posting') }}" class="{{ $dashboardActionPrimary }}">
                <svg class="{{ $dashboardActionIcon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Posting Engine
            </a>
            <a href="{{ url('/reports/trial-balance') }}" class="{{ $dashboardActionSecondary }}">
                <svg class="{{ $dashboardActionIcon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Trial Balance
            </a>
            <a href="{{ url('/reports/income-statement') }}" class="{{ $dashboardActionSecondary }}">
                <svg class="{{ $dashboardActionIcon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                Financial Statements
            </a>
        </div>
    </section>
    @endauth

    {{-- Quick Stats Cards --}}
    @auth
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- GL Accounts --}}
        <div class="group relative overflow-hidden rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 shadow-sm transition hover:shadow-md hover:border-sky-200">
            <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-sky-100/60 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="mb-3 inline-flex items-center justify-center rounded-xl bg-sky-100 p-2.5 text-sky-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div class="text-2xl font-extrabold text-sky-950">{{ number_format($stats['gl_accounts']) }}</div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500 mt-1">GL Accounts</div>
            </div>
        </div>

        {{-- Customers --}}
        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm transition hover:shadow-md hover:border-emerald-200">
            <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-emerald-100/60 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="mb-3 inline-flex items-center justify-center rounded-xl bg-emerald-100 p-2.5 text-emerald-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="text-2xl font-extrabold text-sky-950">{{ number_format($stats['customers']) }}</div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500 mt-1">Customers</div>
            </div>
        </div>

        {{-- Suppliers --}}
        <div class="group relative overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50 to-white p-5 shadow-sm transition hover:shadow-md hover:border-violet-200">
            <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-violet-100/60 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="mb-3 inline-flex items-center justify-center rounded-xl bg-violet-100 p-2.5 text-violet-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                </div>
                <div class="text-2xl font-extrabold text-sky-950">{{ number_format($stats['suppliers']) }}</div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500 mt-1">Suppliers</div>
            </div>
        </div>

        {{-- Journal Entries --}}
        <div class="group relative overflow-hidden rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm transition hover:shadow-md hover:border-amber-200">
            <div class="absolute -right-3 -top-3 h-16 w-16 rounded-full bg-amber-100/60 transition group-hover:scale-110"></div>
            <div class="relative">
                <div class="mb-3 inline-flex items-center justify-center rounded-xl bg-amber-100 p-2.5 text-amber-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="text-2xl font-extrabold text-sky-950">{{ number_format($stats['journals']) }}</div>
                <div class="text-xs font-bold uppercase tracking-widest text-slate-500 mt-1">Journal Entries</div>
            </div>
        </div>
    </section>
    @endauth

    {{-- Modules Section --}}
    @auth
    <section class="rounded-[1.5rem] border border-sky-100 bg-white/90 p-6 shadow-sm shadow-sky-950/[0.04]">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-sm font-extrabold uppercase tracking-[0.16em] text-sky-700">Modules</h2>
                <p class="mt-2 text-sm text-slate-600">Quick access to all system modules.</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            {{-- Accounting --}}
            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-sky-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center justify-center rounded-lg bg-sky-100 p-1.5 text-sky-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </span>
                    <div class="text-sm font-extrabold text-sky-950">Accounting</div>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ url('/gl-accounts') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Chart of Accounts</a>
                    <a href="{{ url('/journal-h') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Journal Entries</a>
                    <a href="{{ url('/posting') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Posting Engine</a>
                </div>
            </div>

            {{-- Customers & Suppliers --}}
            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-sky-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center justify-center rounded-lg bg-emerald-100 p-1.5 text-emerald-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div class="text-sm font-extrabold text-sky-950">Customers & Suppliers</div>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ url('/customers') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Customers</a>
                    <a href="{{ url('/suppliers') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Suppliers</a>
                    <a href="{{ url('/payments') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Payments</a>
                </div>
            </div>

            {{-- Inventory --}}
            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-sky-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center justify-center rounded-lg bg-violet-100 p-1.5 text-violet-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </span>
                    <div class="text-sm font-extrabold text-sky-950">Inventory</div>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ url('/items') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Items</a>
                    <a href="{{ url('/stock-issuances') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Stock Issuances</a>
                    <a href="{{ url('/beginning-inventory') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Beginning Inventory</a>
                </div>
            </div>

            {{-- Banking --}}
            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-sky-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center justify-center rounded-lg bg-cyan-100 p-1.5 text-cyan-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </span>
                    <div class="text-sm font-extrabold text-sky-950">Banking</div>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ url('/bank-accounts') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Bank Accounts</a>
                    <a href="{{ url('/bank-recon') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Bank Reconciliation</a>
                </div>
            </div>

            {{-- Reports --}}
            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-sky-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center justify-center rounded-lg bg-amber-100 p-1.5 text-amber-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                    </span>
                    <div class="text-sm font-extrabold text-sky-950">Financial Reports</div>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ url('/reports/trial-balance') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Trial Balance</a>
                    <a href="{{ url('/reports/income-statement') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Income Statement</a>
                    <a href="{{ url('/reports/balance-sheet') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Balance Sheet</a>
                    <a href="{{ url('/reports/cash-flow') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Cash Flow</a>
                </div>
            </div>

            {{-- Setup --}}
            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-sky-200">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center justify-center rounded-lg bg-slate-100 p-1.5 text-slate-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div class="text-sm font-extrabold text-sky-950">Setup</div>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ url('/cost-centers') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Cost Centers</a>
                    <a href="{{ url('/docs-setup') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">Documents Setup</a>
                    <a href="{{ url('/rates') }}" class="text-sm font-bold text-sky-800 hover:text-sky-950 transition">US Dollar Rates</a>
                </div>
            </div>
        </div>
    </section>
    @endauth
</div>
@endsection

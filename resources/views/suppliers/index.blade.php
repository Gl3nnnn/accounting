@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-sky-950 sm:text-3xl">Suppliers</h1>
            <p class="mt-1.5 text-sm text-slate-400">View and manage suppliers, payment terms, and credentials.</p>
        </div>
        <div>
            <a href="{{ url('/suppliers/create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition duration-150 gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create Supplier
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="rounded-xl bg-emerald-500/10 p-4 border border-emerald-500/20 text-sm text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search Panel -->
    <form method="GET" action="{{ url('/suppliers') }}" class="bg-slate-900/40 border border-slate-800/80 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex-grow flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="w-full sm:w-64">
                <input type="text" name="search_text" value="{{ request('search_text') }}" placeholder="Search supplier info..." class="w-full rounded-lg bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-200 placeholder-slate-600 px-3.5 py-2 text-sm outline-none transition">
            </div>
            <div>
                <select name="field" class="w-full rounded-lg bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-200 px-3.5 py-2 text-sm outline-none transition">
                    @php
                        $searchFields = [
                            'company' => 'Company Name',
                            'supplier_no' => 'Supplier No.',
                            'email' => 'Email',
                            'website' => 'Website',
                            'tin_no' => 'TIN Number',
                        ];
                        $selectedField = request('field', 'company');
                    @endphp
                    @foreach($searchFields as $val => $lbl)
                        <option value="{{ $val }}" {{ $selectedField === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-sm rounded-lg border border-slate-700 transition">
                Search
            </button>
            <a href="{{ url('/suppliers') }}" class="w-full sm:w-auto px-4 py-2 bg-transparent hover:bg-slate-900 text-slate-400 hover:text-slate-300 text-sm font-semibold rounded-lg transition text-center">
                Clear
            </a>
        </div>
    </form>

    <!-- Suppliers Grid/List -->
    <div class="overflow-hidden border border-slate-800 bg-slate-900/60 rounded-xl shadow-xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800 text-left text-sm">
                <thead class="bg-slate-800/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <x-sortable-th column="supplier_no" label="Supplier No." class="px-6 py-4" />
                        <x-sortable-th column="company" label="Company" class="px-6 py-4" />
                        <x-sortable-th column="st_address" label="Address" class="px-6 py-4" />
                        <x-sortable-th column="contact_person" label="Contact Person" class="px-6 py-4" />
                        <x-sortable-th column="terms" label="Terms / Type" class="px-6 py-4" />
                        <x-sortable-th column="accredited" label="Accredited" class="px-6 py-4" />
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-slate-800/20 transition duration-100">
                            <!-- Supplier No -->
                            <td class="px-6 py-4.5 font-semibold text-slate-100">{{ $supplier->supplier_no }}</td>
                            <!-- Company -->
                            <td class="px-6 py-4.5">
                                <div class="font-bold text-white">{{ $supplier->company }}</div>
                                <div class="text-xs text-slate-400">TIN: {{ $supplier->tin_no ?? 'N/A' }}</div>
                            </td>
                            <!-- Address -->
                            <td class="px-6 py-4.5 text-slate-300 truncate max-w-xs">{{ $supplier->st_address ?? 'N/A' }}</td>
                            <!-- Contact Person -->
                            <td class="px-6 py-4.5 text-slate-300">
                                <div>{{ $supplier->contact_fname }} {{ $supplier->contact_lname }}</div>
                                <div class="text-xs text-slate-500">{{ $supplier->mobile ?? $supplier->landline ?? 'No Phone' }}</div>
                            </td>
                            <!-- Terms / Type -->
                            <td class="px-6 py-4.5">
                                <span class="text-slate-100 font-semibold">{{ $supplier->terms }} days</span>
                                <span class="text-xs text-slate-500 block">{{ $supplier->type }}</span>
                            </td>
                            <!-- Accredited -->
                            <td class="px-6 py-4.5">
                                @if($supplier->accredited === 'Y')
                                    <span class="inline-flex items-center rounded-md bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-400 ring-1 ring-inset ring-emerald-500/20">Accredited</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-500 ring-1 ring-inset ring-slate-700/50">Pending</span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="px-6 py-4.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ url('/suppliers/' . $supplier->id . '/edit') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ url('/suppliers/' . $supplier->id) }}" onsubmit="return confirm('Are you sure you want to delete this supplier?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-semibold text-rose-400 hover:text-rose-300 transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                No suppliers found. Click "Create Supplier" to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($suppliers->hasPages())
            <div class="px-6 py-4 bg-slate-900/20 border-t border-slate-800">
                <x-table-summary :paginator="$suppliers" />{{ $suppliers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Customers"
        description="View and manage customer accounts, billing details, and contact points."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Customers', 'href' => url('/customers')]]"
    >
        <a href="{{ url('/customers/create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Create Customer</a>
    </x-page-header>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search & Filter Panel -->
    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ url('/customers') }}" class="grid gap-4 sm:grid-cols-[2fr_1.2fr_auto_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search</label>
                    <input
                        type="text"
                        name="search_text"
                        placeholder="Search customers..."
                        value="{{ request('search_text') }}"
                        class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search Field</label>
                    <select
                        name="field"
                        class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                    >
                        @php
                            $searchFields = [
                                'company' => 'Company Name',
                                'code_customer_h' => 'Customer No.',
                                'owner' => 'Owner',
                                'email' => 'Email',
                                'website' => 'Website',
                                'contact_nos' => 'Phone / Contact',
                            ];
                            $selectedField = request('field', 'company');
                        @endphp
                        @foreach($searchFields as $val => $lbl)
                            <option value="{{ $val }}" {{ $selectedField === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <button
                    type="submit"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800"
                >
                    Search
                </button>

                <a
                    href="{{ url('/customers') }}"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50"
                >
                    Clear
                </a>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-sky-50">
                    <tr class="text-left text-sm font-extrabold text-sky-700">
                        <x-sortable-th column="code_customer_h" label="Customer No." class="px-5 py-3" />
                        <x-sortable-th column="company" label="Company" class="px-5 py-3" />
                        <x-sortable-th column="address" label="Address" class="px-5 py-3" />
                        <x-sortable-th column="contact_info" label="Contact Info" class="px-5 py-3" />
                        <x-sortable-th column="active" label="Status" class="px-5 py-3" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse($customers as $customer)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $customer->code_customer_h }}</td>
                            <td class="px-5 py-3">
                                <div class="font-bold text-sky-950">{{ $customer->company }}</div>
                                <div class="text-xs text-slate-500">{{ $customer->owner }}</div>
                            </td>
                            <td class="px-5 py-3 text-slate-600 truncate max-w-xs">{{ $customer->address ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">
                                <div>{{ $customer->contact_nos ?? '-' }}</div>
                                <div class="text-xs text-indigo-600">{{ $customer->email }}</div>
                            </td>
                            <td class="px-5 py-3">
                                @if($customer->active === 'Y')
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Active</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/10">Inactive</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ url('/customers/' . $customer->id . '/edit') }}"
                                        class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100"
                                    >
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ url('/customers/' . $customer->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this customer? All contacts will be removed.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-white px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-100 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <svg class="h-12 w-12 text-sky-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19.128a9.38 9.38 0 002.656.342M18 19.5c-1.5 0-3-.5-4.5-1.5M18 19.5v-2.25m0 0a9.375 9.375 0 01-4.5 1.5m4.5-1.5v-2.25m0 0a9.375 9.375 0 00-4.5-1.5m4.5 1.5v-2.25m0 0H18M5.25 19.5h13.5m-13.5 0v-2.25m0 2.25h6.75m-6.75 0v-2.25m0 2.25H18M5.25 4.5h13.5m-13.5 0v2.25m0-2.25H18m-13.5 0v2.25m0-2.25H18M5.25 4.5v2.25m0-2.25H18m-3.75 0v13.5"></path>
                                    </svg>
                                    <p class="text-sm font-bold text-slate-500">No customers found.</p>
                                    <a href="{{ url('/customers/create') }}" class="rounded-xl bg-sky-950 px-4 py-2 text-xs font-extrabold text-white transition hover:bg-sky-800">Create Customer</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($customers->hasPages())
            <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
                <x-table-summary :paginator="$customers" />{{ $customers->links() }}
            </div>
        @endif
    </x-panel-card>
</div>
@endsection

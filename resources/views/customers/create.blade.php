@extends('layouts.default')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ url('/customers') }}" class="hover:text-white transition">Customers</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-200">Create Customer</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Create New Customer</h1>
        <p class="text-sm text-slate-400">Fill in the profile details and configure billing specifications.</p>
    </div>

    <!-- Form Panel -->
    <form method="POST" action="{{ url('/customers') }}" class="bg-slate-900/60 border border-slate-800 rounded-xl p-6 shadow-xl space-y-8">
        @csrf

        <!-- General Info Section -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-white">General Information</h3>
                <p class="text-xs text-slate-400">Core identity and communication info for the customer.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Customer No -->
                <div class="space-y-2">
                    <label for="code_customer_h" class="block text-sm font-semibold text-slate-200">Customer Number / Code</label>
                    <input type="text" name="code_customer_h" id="code_customer_h" value="{{ old('code_customer_h') }}" placeholder="e.g. CUST-2026-001" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- Company -->
                <div class="space-y-2">
                    <label for="company" class="block text-sm font-semibold text-slate-200">Company Name</label>
                    <input type="text" name="company" id="company" value="{{ old('company') }}" placeholder="e.g. Acme Corporation" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- Owner -->
                <div class="space-y-2">
                    <label for="owner" class="block text-sm font-semibold text-slate-200">Owner / Representative</label>
                    <input type="text" name="owner" id="owner" value="{{ old('owner') }}" placeholder="e.g. Jane Doe" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition">
                </div>

                <!-- TIN No -->
                <div class="space-y-2">
                    <label for="tin_no" class="block text-sm font-semibold text-slate-200">TIN Number</label>
                    <input type="text" name="tin_no" id="tin_no" value="{{ old('tin_no') }}" placeholder="e.g. 123-456-789-000" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-semibold text-slate-200">Billing Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="e.g. billing@acme.com" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Website -->
                <div class="space-y-2">
                    <label for="website" class="block text-sm font-semibold text-slate-200">Website</label>
                    <input type="text" name="website" id="website" value="{{ old('website') }}" placeholder="e.g. www.acme.com" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Contact Nos -->
                <div class="space-y-2">
                    <label for="contact_nos" class="block text-sm font-semibold text-slate-200">Contact Numbers</label>
                    <input type="text" name="contact_nos" id="contact_nos" value="{{ old('contact_nos') }}" placeholder="e.g. +63 912 345 6789" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Address -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="address" class="block text-sm font-semibold text-slate-200">Billing/Physical Address</label>
                    <textarea name="address" id="address" rows="3" placeholder="Input complete company address details here..." class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-650 px-4 py-2.5 outline-none transition" required>{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        <hr class="border-slate-850">

        <!-- Billing/Terms Section -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-white">Billing Settings</h3>
                <p class="text-xs text-slate-400">Configure withholding tax multipliers, terms, and active states.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Terms -->
                <div class="space-y-2">
                    <label for="terms" class="block text-sm font-semibold text-slate-200">Terms (Days)</label>
                    <input type="number" name="terms" id="terms" value="{{ old('terms', 30) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- Withholding Tax multiplier -->
                <div class="space-y-2">
                    <label for="wtax_mult" class="block text-sm font-semibold text-slate-200">Withholding Tax Multiplier</label>
                    <input type="text" name="wtax_mult" id="wtax_mult" value="{{ old('wtax_mult', '0.02') }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- Active -->
                <div class="space-y-2">
                    <label for="active" class="block text-sm font-semibold text-slate-200">Active Status</label>
                    <select name="active" id="active" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                        <option value="Y" selected>Active</option>
                        <option value="N">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <hr class="border-slate-850">

        <!-- Primary Contact Person (Optional) -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-white">Primary Contact Person (Optional)</h3>
                <p class="text-xs text-slate-400">Add an initial contact person for this customer.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- FName -->
                <div class="space-y-2">
                    <label for="contact_fname" class="block text-sm font-semibold text-slate-200">First Name</label>
                    <input type="text" name="contact_fname" id="contact_fname" value="{{ old('contact_fname') }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- LName -->
                <div class="space-y-2">
                    <label for="contact_lname" class="block text-sm font-semibold text-slate-200">Last Name</label>
                    <input type="text" name="contact_lname" id="contact_lname" value="{{ old('contact_lname') }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Position -->
                <div class="space-y-2">
                    <label for="contact_position" class="block text-sm font-semibold text-slate-200">Position</label>
                    <input type="text" name="contact_position" id="contact_position" value="{{ old('contact_position') }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Mobile/Tel -->
                <div class="space-y-2">
                    <label for="contact_phone" class="block text-sm font-semibold text-slate-200">Contact Number</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone') }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Contact Email -->
                <div class="space-y-2 sm:col-span-2">
                    <label for="contact_email" class="block text-sm font-semibold text-slate-200">Personal Email</label>
                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email') }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ url('/customers') }}" class="px-4 py-2.5 rounded-xl border border-slate-800 hover:border-slate-700 text-slate-400 hover:text-slate-200 transition text-sm font-semibold">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm transition shadow-lg shadow-indigo-600/10">
                Save Customer
            </button>
        </div>
    </form>
</div>
@endsection

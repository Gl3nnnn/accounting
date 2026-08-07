@extends('layouts.default')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="space-y-1">
        <div class="flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ url('/suppliers') }}" class="hover:text-sky-950 transition">Suppliers</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-600">Edit Supplier</span>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-sky-950 sm:text-3xl">Edit Supplier: {{ $supplier->company }}</h1>
        <p class="text-sm text-slate-400">Update credit options, vendor type, or contact person details.</p>
    </div>

    <!-- Form Panel -->
    <form method="POST" action="{{ url('/suppliers/' . $supplier->id) }}" class="bg-slate-900/60 border border-slate-800 rounded-xl p-6 shadow-xl space-y-8">
        @csrf
        @method('PUT')

        <!-- Vendor Profile Section -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-sky-950">Vendor Profile</h3>
                <p class="text-xs text-slate-400">Identity details and tax numbers.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Supplier No -->
                <div class="space-y-2">
                    <label for="supplier_no" class="block text-sm font-semibold text-slate-200">Supplier Account No.</label>
                    <input type="text" name="supplier_no" id="supplier_no" value="{{ old('supplier_no', $supplier->supplier_no) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- Company -->
                <div class="space-y-2">
                    <label for="company" class="block text-sm font-semibold text-slate-200">Company Name</label>
                    <input type="text" name="company" id="company" value="{{ old('company', $supplier->company) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- TIN No -->
                <div class="space-y-2">
                    <label for="tin_no" class="block text-sm font-semibold text-slate-200">TIN Number</label>
                    <input type="text" name="tin_no" id="tin_no" value="{{ old('tin_no', $supplier->tin_no) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Supplier Type -->
                <div class="space-y-2">
                    <label for="type" class="block text-sm font-semibold text-slate-200">Supplier Type</label>
                    <select name="type" id="type" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                        <option value="Private" {{ old('type', $supplier->type) === 'Private' ? 'selected' : '' }}>Private Corporation</option>
                        <option value="Government" {{ old('type', $supplier->type) === 'Government' ? 'selected' : '' }}>Government Entity</option>
                        <option value="Foreign" {{ old('type', $supplier->type) === 'Foreign' ? 'selected' : '' }}>Foreign Vendor</option>
                    </select>
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-semibold text-slate-200">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $supplier->email) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Website -->
                <div class="space-y-2">
                    <label for="website" class="block text-sm font-semibold text-slate-200">Website</label>
                    <input type="text" name="website" id="website" value="{{ old('website', $supplier->website) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Physical Address -->
                <div class="sm:col-span-2 space-y-2">
                    <label for="st_address" class="block text-sm font-semibold text-slate-200">Physical Address</label>
                    <input type="text" name="st_address" id="st_address" value="{{ old('st_address', $supplier->st_address) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>
            </div>
        </div>

        <hr class="border-slate-850">

        <!-- Credit & Payment Settings Section -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-sky-950">Payment & Accounts Settings</h3>
                <p class="text-xs text-slate-400">Configure terms, limits, and vendor accreditation.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Terms -->
                <div class="space-y-2">
                    <label for="terms" class="block text-sm font-semibold text-slate-200">Payment Terms (Days)</label>
                    <input type="number" name="terms" id="terms" value="{{ old('terms', $supplier->terms) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- Credit Limit -->
                <div class="space-y-2">
                    <label for="credit_limit" class="block text-sm font-semibold text-slate-200">Credit Limit ($)</label>
                    <input type="number" step="0.01" name="credit_limit" id="credit_limit" value="{{ old('credit_limit', $supplier->credit_limit) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Accredited -->
                <div class="space-y-2">
                    <label for="accredited" class="block text-sm font-semibold text-slate-200">Accredited Vendor</label>
                    <select name="accredited" id="accredited" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition" required>
                        <option value="Y" {{ old('accredited', $supplier->accredited) === 'Y' ? 'selected' : '' }}>Yes</option>
                        <option value="N" {{ old('accredited', $supplier->accredited) === 'N' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
            </div>
        </div>

        <hr class="border-slate-850">

        <!-- Contact Person Section -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-sky-950">Vendor Contact Person</h3>
                <p class="text-xs text-slate-400">Specific department contact details.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Contact FName -->
                <div class="space-y-2">
                    <label for="contact_fname" class="block text-sm font-semibold text-slate-200">First Name</label>
                    <input type="text" name="contact_fname" id="contact_fname" value="{{ old('contact_fname', $supplier->contact_fname) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Contact LName -->
                <div class="space-y-2">
                    <label for="contact_lname" class="block text-sm font-semibold text-slate-200">Last Name</label>
                    <input type="text" name="contact_lname" id="contact_lname" value="{{ old('contact_lname', $supplier->contact_lname) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition" required>
                </div>

                <!-- Contact Dept -->
                <div class="space-y-2">
                    <label for="contact_dept" class="block text-sm font-semibold text-slate-200">Department</label>
                    <input type="text" name="contact_dept" id="contact_dept" value="{{ old('contact_dept', $supplier->contact_dept) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Mobile -->
                <div class="space-y-2">
                    <label for="mobile" class="block text-sm font-semibold text-slate-200">Mobile Phone</label>
                    <input type="text" name="mobile" id="mobile" value="{{ old('mobile', $supplier->mobile) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>

                <!-- Landline -->
                <div class="space-y-2 sm:col-span-2">
                    <label for="landline" class="block text-sm font-semibold text-slate-200">Landline / Fax</label>
                    <input type="text" name="landline" id="landline" value="{{ old('landline', $supplier->landline) }}" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 px-4 py-2.5 outline-none transition">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ url('/suppliers') }}" class="px-4 py-2.5 rounded-xl border border-slate-800 hover:border-slate-700 text-slate-400 hover:text-slate-200 transition text-sm font-semibold">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm transition shadow-lg shadow-indigo-600/10">
                Update Supplier
            </button>
        </div>
    </form>
</div>
@endsection

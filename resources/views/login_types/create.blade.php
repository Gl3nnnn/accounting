@extends('layouts.default')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
<div class="space-y-1">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Create New Role</h1>
        <p class="text-sm text-slate-500">Establish a role profile and configure module access checkboxes.</p>
    </div>

    <!-- Form Panel -->
    <form method="POST" action="{{ url('/login-types') }}" class="bg-slate-900/60 border border-slate-800 rounded-xl p-6 shadow-xl space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Code -->
            <div class="space-y-2">
                <label for="code_login_type" class="block text-sm font-semibold text-slate-200">Role Code</label>
                <input type="text" name="code_login_type" id="code_login_type" value="{{ old('code_login_type') }}" placeholder="e.g. ACCTNG" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-600 px-4 py-2.5 outline-none transition" required>
            </div>

            <!-- Access Level -->
            <div class="space-y-2">
                <label for="access_level" class="block text-sm font-semibold text-slate-200">Access Level</label>
                <select name="access_level" id="access_level" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                    <option value="1">Level 1 (Lowest)</option>
                    <option value="2">Level 2</option>
                    <option value="3" selected>Level 3 (Default)</option>
                    <option value="4">Level 4</option>
                    <option value="5">Level 5 (Highest)</option>
                </select>
            </div>

            <!-- Description -->
            <div class="sm:col-span-2 space-y-2">
                <label for="desc_login_type" class="block text-sm font-semibold text-slate-200">Role Description</label>
                <input type="text" name="desc_login_type" id="desc_login_type" value="{{ old('desc_login_type') }}" placeholder="e.g. Accounting Department Staff" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-600 px-4 py-2.5 outline-none transition">
            </div>
        </div>

        <hr class="border-slate-800">

        <!-- Permissions Section -->
        <div class="space-y-4">
<div>
                <h3 class="text-base font-semibold text-slate-900">Module Permissions</h3>
                <p class="text-xs text-slate-500">Select which ERP modules are authorized for this role.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <!-- Checkboxes -->
                @php
                    $modules = [
                        'is_admin' => 'Administrator',
                        'accounting' => 'Accounting',
                        'purchasing' => 'Purchasing',
                        'fixed_assets' => 'Fixed Assets',
                        'hris' => 'HRIS / Employees',
                        'documents' => 'Documents System',
                        'services' => 'Services Module',
                        'trading' => 'Trading Module',
                        'manufacturing' => 'Manufacturing',
                        'project' => 'Project Management',
                        'scheduling' => 'Scheduling',
                    ];
                @endphp

                @foreach($modules as $key => $label)
                    <label class="flex items-start gap-3 p-3 rounded-lg border border-slate-200 bg-sky-50/60 hover:bg-sky-50 transition cursor-pointer select-none">
                        <input type="checkbox" name="{{ $key }}" id="{{ $key }}" class="mt-0.5 rounded border-slate-300 bg-white text-indigo-600 focus:ring-indigo-500 focus:ring-offset-2">
                        <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ url('/login-types') }}" class="px-4 py-2.5 rounded-xl border border-slate-800 hover:border-slate-700 text-slate-400 hover:text-slate-200 transition text-sm font-semibold">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm transition shadow-lg shadow-indigo-600/10">
                Save Role
            </button>
        </div>
    </form>
</div>
@endsection

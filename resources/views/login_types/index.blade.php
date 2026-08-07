@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
<h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Roles & Permissions</h1>
            <p class="mt-1.5 text-sm text-slate-500">Define user roles and control access levels across the system modules.</p>
        </div>
        <div>
            <a href="{{ url('/login-types/create') }}" class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition duration-150 gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create Role
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="rounded-xl bg-emerald-500/10 p-4 border border-emerald-500/20 text-sm text-emerald-400">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-500/10 p-4 border border-rose-500/20 text-sm text-rose-400">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Roles Grid/List -->
    <div class="overflow-hidden border border-slate-800 bg-slate-900/60 rounded-xl shadow-xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800 text-left text-sm">
                <thead class="bg-slate-800/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <x-sortable-th column="code_login_type" label="Role Code" class="px-6 py-4" />
                        <x-sortable-th column="desc_login_type" label="Description" class="px-6 py-4" />
                        <x-sortable-th column="access_level" label="Access Level" class="px-6 py-4" />
                        <th class="px-6 py-4">Assigned Users</th>
                        <th class="px-6 py-4">Modules Allowed</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($loginTypes as $role)
                        <tr class="hover:bg-slate-800/20 transition duration-100">
                            <!-- Role Code -->
                            <td class="px-6 py-4.5 font-semibold text-slate-100">{{ $role->code_login_type }}</td>
                            <!-- Description -->
                            <td class="px-6 py-4.5 text-slate-300">{{ $role->desc_login_type ?? 'N/A' }}</td>
                            <!-- Access Level -->
                            <td class="px-6 py-4.5">
                                <span class="inline-flex items-center rounded-md bg-slate-800 px-2 py-1 text-xs font-medium text-slate-400 ring-1 ring-inset ring-slate-700/50">
                                    Lvl {{ $role->access_level }}
                                </span>
                            </td>
                            <!-- Users Count -->
                            <td class="px-6 py-4.5">
                                <span class="inline-flex items-center rounded-md bg-indigo-500/10 px-2.5 py-1 text-xs font-semibold text-indigo-400 ring-1 ring-inset ring-indigo-500/20">
                                    {{ $role->users_count }} user(s)
                                </span>
                            </td>
                            <!-- Permission Modules -->
                            <td class="px-6 py-4.5">
                                <div class="flex flex-wrap gap-1.5 max-w-md">
                                    @if($role->is_admin === 'Y')
                                        <span class="inline-flex items-center rounded-md bg-amber-500/10 px-1.5 py-0.5 text-xs font-medium text-amber-400 ring-1 ring-inset ring-amber-500/20">Admin</span>
                                    @endif
                                    @if($role->accounting === 'Y')
                                        <span class="inline-flex items-center rounded-md bg-blue-500/10 px-1.5 py-0.5 text-xs font-medium text-blue-400 ring-1 ring-inset ring-blue-500/20">Accounting</span>
                                    @endif
                                    @if($role->purchasing === 'Y')
                                        <span class="inline-flex items-center rounded-md bg-teal-500/10 px-1.5 py-0.5 text-xs font-medium text-teal-400 ring-1 ring-inset ring-teal-500/20">Purchasing</span>
                                    @endif
                                    @if($role->fixed_assets === 'Y')
                                        <span class="inline-flex items-center rounded-md bg-purple-500/10 px-1.5 py-0.5 text-xs font-medium text-purple-400 ring-1 ring-inset ring-purple-500/20">Fixed Assets</span>
                                    @endif
                                    @if($role->hris === 'Y')
                                        <span class="inline-flex items-center rounded-md bg-emerald-500/10 px-1.5 py-0.5 text-xs font-medium text-emerald-400 ring-1 ring-inset ring-emerald-500/20">HRIS</span>
                                    @endif
                                    @if($role->services === 'Y')
                                        <span class="inline-flex items-center rounded-md bg-sky-500/10 px-1.5 py-0.5 text-xs font-medium text-sky-400 ring-1 ring-inset ring-sky-500/20">Services</span>
                                    @endif
                                    @if($role->documents === 'Y')
                                        <span class="inline-flex items-center rounded-md bg-slate-500/10 px-1.5 py-0.5 text-xs font-medium text-slate-400 ring-1 ring-inset ring-slate-500/20">Docs</span>
                                    @endif
                                </div>
                            </td>
                            <!-- Actions -->
                            <td class="px-6 py-4.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ url('/login-types/' . $role->id . '/edit') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
                                        Edit
                                    </a>
                                    @if($role->users_count === 0)
                                        <form method="POST" action="{{ url('/login-types/' . $role->id) }}" onsubmit="return confirm('Are you sure you want to delete this role?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-semibold text-rose-400 hover:text-rose-300 transition">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                No roles defined. Click "Create Role" to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

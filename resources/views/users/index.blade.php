@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
<h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">User Management</h1>
            <p class="mt-1.5 text-sm text-slate-500">Manage ERP user credentials, system admin access, and security roles.</p>
        </div>
        <div>
            <a href="{{ url('/users/create') }}" class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-500 transition duration-150 gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Create User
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

    <!-- Users Table -->
    <div class="overflow-hidden border border-slate-800 bg-slate-900/60 rounded-xl shadow-xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800 text-left text-sm">
                <thead class="bg-slate-800/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <tr>
                        <x-sortable-th column="login_name" label="Username" class="px-6 py-4" />
                        <x-sortable-th column="is_admin" label="System Admin" class="px-6 py-4" />
                        <th class="px-6 py-4">Assigned Role</th>
                        <th class="px-6 py-4">Security Level</th>
                        <th class="px-6 py-4">Password Security</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-800/20 transition duration-100">
                            <!-- Username -->
                            <td class="px-6 py-4.5 font-semibold text-slate-100 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-indigo-400 font-bold text-sm uppercase">
                                    {{ substr($user->login_name, 0, 2) }}
                                </div>
                                {{ $user->login_name }}
                            </td>
                            <!-- System Admin -->
                            <td class="px-6 py-4.5">
                                @if($user->isAdmin())
                                    <span class="inline-flex items-center rounded-md bg-amber-500/10 px-2.5 py-1 text-xs font-semibold text-amber-400 ring-1 ring-inset ring-amber-500/20">
                                        Yes
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-500 ring-1 ring-inset ring-slate-700/50">
                                        No
                                    </span>
                                @endif
                            </td>
                            <!-- Assigned Role -->
                            <td class="px-6 py-4.5 text-slate-300">
                                {{ $user->loginType->desc_login_type ?? 'None Assigned' }}
                                <span class="text-xs text-slate-500 block">({{ $user->loginType->code_login_type ?? 'N/A' }})</span>
                            </td>
                            <!-- Security Level -->
                            <td class="px-6 py-4.5 text-slate-400">
                                Lvl {{ $user->loginType->access_level ?? 'N/A' }}
                            </td>
                            <!-- Password Security -->
                            <td class="px-6 py-4.5">
                                @if($user->password)
                                    <span class="inline-flex items-center text-xs font-medium text-emerald-400 gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        Hashed (Laravel)
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-xs font-medium text-amber-400 gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                        Legacy Plain text
                                    </span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="px-6 py-4.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ url('/users/' . $user->id . '/edit') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
                                        Edit
                                    </a>
                                    @if(Auth::user()->id !== $user->id)
                                        <form method="POST" action="{{ url('/users/' . $user->id) }}" onsubmit="return confirm('Are you sure you want to delete this user?');" class="inline">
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
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

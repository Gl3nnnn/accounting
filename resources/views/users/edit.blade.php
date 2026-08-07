@extends('layouts.default')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
<div class="space-y-1">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit User: {{ $user->login_name }}</h1>
        <p class="text-sm text-slate-500">Update account settings, roles, or reset user password.</p>
    </div>

    <!-- Form Panel -->
    <form method="POST" action="{{ url('/users/' . $user->id) }}" class="bg-slate-900/60 border border-slate-800 rounded-xl p-6 shadow-xl space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <!-- Username -->
            <div class="space-y-2">
                <label for="login_name" class="block text-sm font-semibold text-slate-200">Username</label>
                <input type="text" name="login_name" id="login_name" value="{{ old('login_name', $user->login_name) }}" placeholder="e.g. jdoe" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-600 px-4 py-2.5 outline-none transition" required>
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="block text-sm font-semibold text-slate-200">New Password (Optional)</label>
                <input type="password" name="password" id="password" placeholder="Leave blank to keep current password" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 placeholder-slate-600 px-4 py-2.5 outline-none transition">
                <p class="text-xs text-slate-500">Only input if you want to reset or change the user's password.</p>
            </div>

            <!-- Role / Login Type -->
            <div class="space-y-2">
                <label for="login_type_id" class="block text-sm font-semibold text-slate-200">Security Role</label>
                <select name="login_type_id" id="login_type_id" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                    <option value="" disabled>-- Select a Role --</option>
                    @foreach($loginTypes as $role)
                        <option value="{{ $role->id }}" {{ old('login_type_id', $user->login_type_id) === $role->id ? 'selected' : '' }}>
                            {{ $role->code_login_type }} - {{ $role->desc_login_type }} (Lvl {{ $role->access_level }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- System Admin Option -->
            <div class="space-y-2">
                <label for="is_admin" class="block text-sm font-semibold text-slate-200">System Admin Privilege</label>
                <select name="is_admin" id="is_admin" class="w-full rounded-xl bg-slate-950 border border-slate-800 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-slate-100 px-4 py-2.5 outline-none transition" required>
                    <option value="N" {{ old('is_admin', $user->is_admin) === 'N' ? 'selected' : '' }}>No (Standard Role Permissions Only)</option>
                    <option value="Y" {{ old('is_admin', $user->is_admin) === 'Y' ? 'selected' : '' }}>Yes (Bypasses All Security Restrictions)</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ url('/users') }}" class="px-4 py-2.5 rounded-xl border border-slate-800 hover:border-slate-700 text-slate-400 hover:text-slate-200 transition text-sm font-semibold">
                Cancel
            </a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm transition shadow-lg shadow-indigo-600/10">
                Update User
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-100">Employees</h1>
        <a href="{{ route('employees.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-medium">+ New Employee</a>
    </div>

    <form method="GET" class="flex gap-4">
        <input type="text" name="search_text" placeholder="Search employees..." value="{{ request('search_text') }}" 
            class="flex-1 px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-700 text-slate-200">Search</button>
    </form>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-green-500/10 text-green-400">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="border-b border-slate-700">
                <x-sortable-th column="emp_no" label="Employee No" class="text-left py-3 px-4 text-slate-400" />
                <x-sortable-th column="lname" label="Name" class="text-left py-3 px-4 text-slate-400" />
                <x-sortable-th column="position" label="Position" class="text-left py-3 px-4 text-slate-400" />
                <x-sortable-th column="department" label="Department" class="text-left py-3 px-4 text-slate-400" />
                <x-sortable-th column="date_hired" label="Date Hired" class="text-left py-3 px-4 text-slate-400" />
                <x-sortable-th column="sss_no" label="SSS No" class="text-left py-3 px-4 text-slate-400" />
                <x-sortable-th column="tin_no" label="TIN No" class="text-left py-3 px-4 text-slate-400" />
                <x-sortable-th column="philhealth_no" label="PhilHealth No" class="text-left py-3 px-4 text-slate-400" />
                <th class="text-left py-3 px-4 text-slate-400">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $emp)
                <tr class="border-b border-slate-800">
                    <td class="py-3 px-4 text-slate-200">{{ $emp->emp_no }}</td>
                    <td class="py-3 px-4 text-slate-200">{{ $emp->lname }}, {{ $emp->fname }}</td>
                    <td class="py-3 px-4 text-slate-300">{{ $emp->position->name_position ?? '-' }}</td>
                    <td class="py-3 px-4 text-slate-300">{{ $emp->department->name_department ?? '-' }}</td>
                    <td class="py-3 px-4 text-slate-300">{{ $emp->date_hired }}</td>
                    <td class="py-3 px-4 text-slate-200">{{ $emp->sss_no ?? '-' }}</td>
                    <td class="py-3 px-4 text-slate-200">{{ $emp->tin_no ?? '-' }}</td>
                    <td class="py-3 px-4 text-slate-200">{{ $emp->philhealth_no ?? '-' }}</td>
                    <td class="py-3 px-4">
                        <a href="{{ route('employees.edit', $emp->id) }}" class="text-indigo-400 mr-3">Edit</a>
                        <form method="POST" action="{{ route('employees.destroy', $emp->id) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="py-8 text-center text-slate-500">No employees found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <div class="flex justify-center"><x-table-summary :paginator="$employees" />{{ $employees->links() }}</div>
</div>
@endsection

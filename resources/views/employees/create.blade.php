@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-100">New Employee</h1>
        <a href="{{ route('employees.index') }}" class="text-indigo-400">← Back</a>
    </div>

    <form method="POST" action="{{ route('employees.store') }}" class="space-y-6 max-w-2xl">
        @csrf

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">First Name *</label>
                <input type="text" name="fname" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Middle Name</label>
                <input type="text" name="mname" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Last Name *</label>
                <input type="text" name="lname" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Employee No *</label>
                <input type="text" name="emp_no" required class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                <input type="email" name="email" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Position</label>
                <select name="position_id" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
                    <option value="">Select Position</option>
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}">{{ $pos->name_position }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Department</label>
                <select name="department_id" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name_department }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Date Hired</label>
                <input type="date" name="date_hired" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Salary</label>
                <input type="number" name="salary" step="0.01" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">SSS No</label>
                <input type="text" name="sss_no" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">TIN No</label>
                <input type="text" name="tin_no" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">PhilHealth No</label>
                <input type="text" name="philhealth_no" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200">
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 rounded-lg bg-indigo-600 text-white font-medium">Create Employee</button>
            <a href="{{ route('employees.index') }}" class="px-6 py-2 rounded-lg border border-slate-700 text-slate-300">Cancel</a>
        </div>
    </form>
</div>
@endsection
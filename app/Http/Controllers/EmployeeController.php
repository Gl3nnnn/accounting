<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'emp_no');

        if (!empty($searchText)) {
            $allowedFields = ['emp_no', 'fname', 'lname', 'sss_no', 'tin_no', 'philhealth_no', 'date_hired'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('emp_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with(['position', 'department']);

        SortsIndex::apply($query, $request, [
            'emp_no' => 'emp_no',
            'lname' => 'lname',
            'position' => fn ($q, $dir) => $q->orderBy(Position::select('name_position')->whereColumn('position.id', 'employee.position_id'), $dir),
            'department' => fn ($q, $dir) => $q->orderBy(Department::select('name_department')->whereColumn('department.id', 'employee.department_id'), $dir),
            'date_hired' => 'date_hired',
            'sss_no' => 'sss_no',
            'tin_no' => 'tin_no',
            'philhealth_no' => 'philhealth_no',
            'last_update' => 'last_update',
        ], 'last_update');

        $employees = $query->paginate(20)->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $positions = Position::orderBy('name_position')->get();
        $departments = Department::orderBy('name_department')->get();
        return view('employees.create', compact('positions', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'emp_no' => 'required|string|max:20|unique:employee,emp_no',
            'fname' => 'required|string|max:30',
            'mname' => 'nullable|string|max:30',
            'lname' => 'required|string|max:30',
            'st_address' => 'nullable|string|max:100',
            'bdate' => 'nullable|date',
            'sex' => 'nullable|in:M,F',
            'civil_status' => 'nullable|string|max:20',
            'contact_nos' => 'nullable|string|max:20',
            'position_id' => 'nullable|uuid|exists:position,id',
            'department_id' => 'nullable|uuid|exists:department,id',
            'date_hired' => 'nullable|date',
            'reg_rate' => 'nullable|numeric|min:0',
            'tax_type' => 'nullable|string|max:5',
            'sss_no' => 'nullable|string|max:20',
            'tin_no' => 'nullable|string|max:20',
            'philhealth_no' => 'nullable|string|max:20',
            'pagibig_no' => 'nullable|string|max:20',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        Employee::create($validated);

        return redirect('/employees')->with('success', 'Employee created successfully.');
    }

    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $positions = Position::orderBy('name_position')->get();
        $departments = Department::orderBy('name_department')->get();
        return view('employees.edit', compact('employee', 'positions', 'departments'));
    }

    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'emp_no' => 'required|string|max:20|unique:employee,emp_no,' . $id,
            'fname' => 'required|string|max:30',
            'mname' => 'nullable|string|max:30',
            'lname' => 'required|string|max:30',
            'st_address' => 'nullable|string|max:100',
            'bdate' => 'nullable|date',
            'sex' => 'nullable|in:M,F',
            'civil_status' => 'nullable|string|max:20',
            'contact_nos' => 'nullable|string|max:20',
            'position_id' => 'nullable|uuid|exists:position,id',
            'department_id' => 'nullable|uuid|exists:department,id',
            'date_hired' => 'nullable|date',
            'reg_rate' => 'nullable|numeric|min:0',
            'tax_type' => 'nullable|string|max:5',
            'sss_no' => 'nullable|string|max:20',
            'tin_no' => 'nullable|string|max:20',
            'philhealth_no' => 'nullable|string|max:20',
            'pagibig_no' => 'nullable|string|max:20',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? $employee->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $employee->update($validated);

        return redirect('/employees')->with('success', 'Employee updated successfully.');
    }

    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect('/employees')->with('success', 'Employee deleted successfully.');
    }
}
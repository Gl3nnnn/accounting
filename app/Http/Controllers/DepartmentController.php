<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_department');

        if (!empty($searchText)) {
            $allowedFields = ['code_department', 'name_department'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('code_department', 'LIKE', '%' . $searchText . '%');
            }
        }

        SortsIndex::apply($query, $request, [
            'name_department' => 'name_department',
            'code_department' => 'code_department',
            'last_update' => 'last_update',
        ], 'last_update');

        $departments = $query->paginate(20)->withQueryString();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_department' => 'required|string|max:20|unique:department,code_department',
            'name_department' => 'required|string|max:100',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        Department::create($validated);

        return redirect('/departments')->with('success', 'Department created successfully.');
    }

    public function edit(string $id)
    {
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, string $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'code_department' => 'required|string|max:20|unique:department,code_department,' . $id,
            'name_department' => 'required|string|max:100',
        ]);

        $validated['login_id'] = $request->user()->id ?? $department->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $department->update($validated);

        return redirect('/departments')->with('success', 'Department updated successfully.');
    }

    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);

        if ($department->purchaseRequisitions()->count() > 0) {
            return back()->withErrors(['delete' => 'Cannot delete department with requisitions.']);
        }

        $department->delete();

        return redirect('/departments')->with('success', 'Department deleted successfully.');
    }
}
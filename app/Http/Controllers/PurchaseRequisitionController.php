<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionDetail;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class PurchaseRequisitionController extends Controller
{
    private function mapField(string $field): string
    {
        return $field === 'req_no' ? 'pr_no' : $field;
    }

    public function index(Request $request)
    {
        $query = PurchaseRequisition::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'req_no');

        if (!empty($searchText)) {
            $allowedFields = ['req_no', 'status'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($this->mapField($field), 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('pr_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with(['department', 'employee']);

        SortsIndex::apply($query, $request, [
            'req_no' => 'pr_no',
            'req_date' => 'pr_date',
            'department' => fn ($q, $dir) => $q->orderBy(Department::select('name_department')->whereColumn('department.id', 'p_requisition_h.department_id'), $dir),
            'employee' => fn ($q, $dir) => $q->orderBy(Employee::select('lname')->whereColumn('employee.id', 'p_requisition_h.employee_id'), $dir),
            'status' => 'status',
        ], 'req_date');

        $requisitions = $query->paginate(20)->withQueryString();

        return view('purchase-requisitions.index', compact('requisitions'));
    }

    public function create()
    {
        $departments = Department::orderBy('name_department')->get();
        $employees = Employee::orderBy('lname')->get();
        return view('purchase-requisitions.create', compact('departments', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'req_no' => 'nullable|string|max:20|unique:p_requisition_h,pr_no',
            'req_date' => 'nullable|date',
            'department_id' => 'nullable|uuid|exists:department,id',
            'employee_id' => 'nullable|uuid|exists:employee,id',
            'remarks' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        // Auto-generate req_no if not provided
        if (empty($validated['req_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastRequisition = PurchaseRequisition::where('pr_no', 'LIKE', 'PR-' . $year . $month . '-%')
                ->orderByDesc('pr_no')
                ->first();
            
            if ($lastRequisition) {
                $lastNumber = intval(substr($lastRequisition->pr_no, -4));
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }
            
            $validated['pr_no'] = 'PR-' . $year . $month . '-' . $newNumber;
        } else {
            $validated['pr_no'] = $validated['req_no'];
        }

        // Convert empty strings to null
        foreach (['department_id', 'employee_id'] as $field) {
            if (empty($validated[$field])) {
                $validated[$field] = null;
            }
        }

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $requisition = PurchaseRequisition::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Purchase Requisition created successfully.']);
        }

        return redirect('/purchase-requisitions')->with('success', 'Purchase Requisition created successfully.');
    }

    public function show(string $id)
    {
        $requisition = PurchaseRequisition::with(['department', 'employee', 'items.item'])->findOrFail($id);
        return view('purchase-requisitions.show', compact('requisition'));
    }

    public function edit(string $id)
    {
        $requisition = PurchaseRequisition::with('items.item')->findOrFail($id);

        $departments = Department::orderBy('name_department')->get();
        $employees = Employee::orderBy('lname')->get();
        $items = Item::orderBy('desc_item')->get();

        return view('purchase-requisitions.edit', compact('requisition', 'departments', 'employees', 'items'));
    }

    public function update(Request $request, string $id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'req_no' => 'required|string|max:20|unique:p_requisition_h,pr_no,' . $id,
            'req_date' => 'nullable|date',
            'department_id' => 'nullable|uuid|exists:department,id',
            'employee_id' => 'nullable|uuid|exists:employee,id',
            'remarks' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        // Convert empty strings to null
        foreach (['department_id', 'employee_id'] as $field) {
            if (empty($validated[$field])) {
                $validated[$field] = null;
            }
        }

        $validated['login_id'] = $request->user()->id ?? $requisition->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $requisition->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Purchase Requisition updated successfully.']);
        }

        return redirect('/purchase-requisitions')->with('success', 'Purchase Requisition updated successfully.');
    }

    public function addItem(Request $request, string $id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);

        $validated = $request->validate([
            'item_id' => 'required|uuid|exists:item,id',
            'quantity' => 'required|numeric|min:0.001',
            'estimated_price' => 'required|numeric|min:0',
            'status' => 'nullable|string',
        ]);

        // p_requisition_d has no status column; drop it before persisting the line.
        unset($validated['status']);

        $validated['p_requisition_h_id'] = $requisition->id;

        PurchaseRequisitionDetail::create($validated);

        return back()->with('success', 'Item added successfully.');
    }

    public function updateItem(Request $request, string $id, string $itemId)
    {
        $detail = PurchaseRequisitionDetail::where('p_requisition_h_id', $id)->where('id', $itemId)->firstOrFail();

        $validated = $request->validate([
            'item_id' => 'required|uuid|exists:item,id',
            'quantity' => 'required|numeric|min:0.001',
            'estimated_price' => 'required|numeric|min:0',
            'status' => 'nullable|string',
        ]);

        unset($validated['status']);

        $detail->update($validated);

        return back()->with('success', 'Item updated successfully.');
    }

    public function deleteItem(string $id, string $itemId)
    {
        $detail = PurchaseRequisitionDetail::where('p_requisition_h_id', $id)->where('id', $itemId)->firstOrFail();
        $detail->delete();

        return back()->with('success', 'Item deleted successfully.');
    }

    public function destroy(string $id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $requisition->delete();

        return redirect('/purchase-requisitions')->with('success', 'Purchase Requisition deleted successfully.');
    }
}
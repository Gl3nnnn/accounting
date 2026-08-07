<?php

namespace App\Http\Controllers;

use App\Models\StockRequisition;
use App\Models\StockRequisitionDetail;
use App\Models\Department;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class StockRequisitionController extends Controller
{
    public function index(Request $request)
    {
        $query = StockRequisition::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'req_no');

        if (!empty($searchText)) {
            $allowedFields = ['sr_no', 'status', 'remarks'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('sr_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with('department');

        SortsIndex::apply($query, $request, [
            'req_no' => 'sr_no',
            'req_date' => 'req_date',
            'department' => fn ($q, $dir) => $q->orderBy(Department::select('name_department')->whereColumn('department.id', 'stock_requisition_h.department_id'), $dir),
            'status' => 'status',
        ], 'req_date');

        $requisitions = $query->paginate(20)->withQueryString();

        return view('stock_requisitions.index', compact('requisitions'));
    }

    public function create()
    {
        $departments = Department::orderBy('name_department')->get();
        return view('stock_requisitions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'req_no' => 'nullable|string|max:20|unique:stock_requisition_h,sr_no',
            'department_id' => 'required|uuid|exists:department,id',
            'req_date' => 'nullable|date',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        // Auto-generate req_no if not provided
        if (empty($validated['req_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastRequisition = StockRequisition::where('sr_no', 'LIKE', 'SR-' . $year . $month . '-%')
                ->orderByDesc('sr_no')
                ->first();
            
            if ($lastRequisition) {
                $lastNumber = intval(substr($lastRequisition->sr_no, -4));
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }
            
            $validated['req_no'] = 'SR-' . $year . $month . '-' . $newNumber;
        }

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $requisition = StockRequisition::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Stock requisition created successfully.']);
        }

        return redirect('/stock-requisitions')->with('success', 'Stock requisition created successfully.');
    }

    public function edit(string $id)
    {
        $requisition = StockRequisition::with('details.item')->findOrFail($id);
        $departments = Department::orderBy('name_department')->get();
        $items = Item::orderBy('desc_item')->get();
        return view('stock_requisitions.edit', compact('requisition', 'departments', 'items'));
    }

    public function update(Request $request, string $id)
    {
        $requisition = StockRequisition::findOrFail($id);

        $validated = $request->validate([
            'req_no' => 'required|string|max:20|unique:stock_requisition_h,sr_no,' . $id,
            'department_id' => 'required|uuid|exists:department,id',
            'req_date' => 'nullable|date',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $requisition->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $requisition->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Stock requisition updated successfully.']);
        }

        return redirect('/stock-requisitions')->with('success', 'Stock requisition updated successfully.');
    }

    public function addItem(Request $request, string $id)
    {
        $requisition = StockRequisition::findOrFail($id);

        $validated = $request->validate([
            'item_id' => 'required|uuid|exists:item,id',
            'quantity' => 'required|numeric|min:0.001',
            'remarks' => 'nullable|string',
        ]);

        $validated['stock_requisition_h_id'] = $requisition->id;

        StockRequisitionDetail::create($validated);

        return back()->with('success', 'Item added successfully.');
    }

    public function editItem(string $id, string $itemId)
    {
        $requisition = StockRequisition::findOrFail($id);
        $detail = StockRequisitionDetail::where('stock_requisition_h_id', $id)->where('id', $itemId)->firstOrFail();
        $items = Item::orderBy('desc_item')->get();
        
        return view('stock_requisitions.edit-item', compact('requisition', 'detail', 'items'));
    }

    public function updateItem(Request $request, string $id, string $itemId)
    {
        $detail = StockRequisitionDetail::where('stock_requisition_h_id', $id)->where('id', $itemId)->firstOrFail();

        $validated = $request->validate([
            'item_id' => 'required|uuid|exists:item,id',
            'quantity' => 'required|numeric|min:0.001',
            'remarks' => 'nullable|string',
        ]);

        $detail->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Item updated successfully.']);
        }

        return back()->with('success', 'Item updated successfully.');
    }

    public function deleteItem(string $id, string $itemId)
    {
        $detail = StockRequisitionDetail::where('stock_requisition_h_id', $id)->where('id', $itemId)->firstOrFail();
        $detail->delete();

        return back()->with('success', 'Item deleted successfully.');
    }

    public function destroy(string $id)
    {
        $requisition = StockRequisition::findOrFail($id);
        $requisition->delete();

        return redirect('/stock-requisitions')->with('success', 'Stock requisition deleted successfully.');
    }

    public function details(string $id)
    {
        $requisition = StockRequisition::with(['department', 'details.item'])->findOrFail($id);
        return view('stock_requisitions.details', compact('requisition'));
    }
}
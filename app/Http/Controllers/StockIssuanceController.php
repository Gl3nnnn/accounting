<?php

namespace App\Http\Controllers;

use App\Models\StockIssuance;
use App\Models\StockIssuanceDetail;
use App\Models\StockRequisition;
use App\Models\Department;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Support\SortsIndex;

class StockIssuanceController extends Controller
{
    public function index(Request $request)
    {
        $query = StockIssuance::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'si_no');

        if (!empty($searchText)) {
            $allowedFields = ['si_no', 'status', 'remarks'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('si_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with('department');

        SortsIndex::apply($query, $request, [
            'si_no' => 'si_no',
            'issuance_date' => 'issuance_date',
            'department' => fn ($q, $dir) => $q->orderBy(Department::select('name_department')->whereColumn('department.id', 'stock_issuance_h.department_id'), $dir),
            'total_amount' => 'total_amount',
            'status' => 'status',
        ], 'issuance_date');

        $issuances = $query->paginate(20)->withQueryString();

        return view('stock_issuances.index', compact('issuances'));
    }

    public function create()
    {
        $departments = Department::orderBy('name_department')->get();
        $items = Item::orderBy('desc_item')->get();
        $requisitions = StockRequisition::orderBy('sr_no')->get();
        return view('stock_issuances.create', compact('departments', 'items', 'requisitions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'si_no' => 'nullable|string|max:20|unique:stock_issuance_h,si_no',
            'requisition_id' => 'nullable|uuid|exists:stock_requisition_h,id',
            'department_id' => 'nullable|uuid|exists:department,id',
            'total_amount' => 'nullable|numeric|min:0',
            'issuance_date' => 'nullable|date',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['si_no'] = $this->resolveSiNo($validated['si_no'] ?? null);
        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $issuance = StockIssuance::create($validated);

        return redirect('/stock-issuances')->with('success', 'Stock issuance ' . $issuance->si_no . ' created successfully.');
    }

    public function edit(string $id)
    {
        $issuance = StockIssuance::with('details.item')->findOrFail($id);
        $departments = Department::orderBy('name_department')->get();
        $items = Item::orderBy('desc_item')->get();
        $requisitions = StockRequisition::orderBy('sr_no')->get();
        return view('stock_issuances.edit', compact('issuance', 'departments', 'items', 'requisitions'));
    }

    public function update(Request $request, string $id)
    {
        $issuance = StockIssuance::findOrFail($id);

        $validated = $request->validate([
            'si_no' => 'nullable|string|max:20|unique:stock_issuance_h,si_no,' . $id,
            'requisition_id' => 'nullable|uuid|exists:stock_requisition_h,id',
            'department_id' => 'required|uuid|exists:department,id',
            'issuance_date' => 'nullable|date',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['si_no'] = $this->resolveSiNo($validated['si_no'] ?? $issuance->si_no);
        $validated['login_id'] = $request->user()->id ?? $issuance->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $issuance->update($validated);

        return redirect('/stock-issuances')->with('success', 'Stock issuance updated successfully.');
    }

    public function destroy(string $id)
    {
        $issuance = StockIssuance::findOrFail($id);
        $issuance->delete();

        return redirect('/stock-issuances')->with('success', 'Stock issuance deleted successfully.');
    }

    public function details(string $id)
    {
        $issuance = StockIssuance::with(['department', 'requisition', 'updater', 'details.item'])->findOrFail($id);
        return view('stock_issuances.details', compact('issuance'));
    }

    public function addItem(Request $request, string $id)
    {
        $issuance = StockIssuance::findOrFail($id);

        $validated = $request->validate([
            'item_id' => 'required|uuid|exists:item,id',
            'quantity' => 'required|numeric|min:0.001',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        $item = Item::find($validated['item_id']);
        $quantity = (float) $validated['quantity'];

        if ($item && (float) $item->on_hand < $quantity) {
            $message = "Insufficient stock. On hand: {$item->on_hand}, requested: {$quantity}.";

            if (!$request->ajax() && !$request->wantsJson()) {
                return redirect()->route('stock-issuances.edit', $issuance->id)->with('error', $message);
            }

            return response()->json([
                'html' => view('stock_issuances._items', ['issuance' => $issuance->load('details.item')])->render(),
                'total_amount' => round((float) $issuance->total_amount, 2),
                'message' => $message,
                'error' => true,
            ], 422);
        }

        $validated['stock_issuance_h_id'] = $issuance->id;
        $validated['id'] = (string) Str::uuid();
        $validated['total_cost'] = $validated['quantity'] * $validated['unit_cost'];

        StockIssuanceDetail::create($validated);

        if ($item) {
            $item->on_hand = max(0, (float) $item->on_hand - $quantity);
            $item->save();
        }

        $this->recalculateTotal($issuance);

        return $this->respondItems($request, $issuance, 'Item added successfully.');
    }

    public function deleteItem(Request $request, string $id, string $itemId)
    {
        $issuance = StockIssuance::findOrFail($id);

        $detail = StockIssuanceDetail::where('stock_issuance_h_id', $id)
            ->where('id', $itemId)
            ->firstOrFail();

        $item = $detail->item;
        $quantity = (float) $detail->quantity;

        $detail->delete();

        if ($item) {
            $item->on_hand = (float) $item->on_hand + $quantity;
            $item->save();
        }

        $this->recalculateTotal($issuance);

        return $this->respondItems($request, $issuance, 'Item deleted successfully.');
    }

    protected function respondItems(Request $request, StockIssuance $issuance, string $message)
    {
        if (!$request->ajax() && !$request->wantsJson()) {
            return redirect()->route('stock-issuances.edit', $issuance->id)->with('success', $message);
        }

        $issuance = StockIssuance::with('details.item')->findOrFail($issuance->id);

        return response()->json([
            'html' => view('stock_issuances._items', compact('issuance'))->render(),
            'total_amount' => round((float) $issuance->total_amount, 2),
            'message' => $message,
        ]);
    }

    protected function recalculateTotal(StockIssuance $issuance)
    {
        $issuance->total_amount = round((float) $issuance->details()->sum('total_cost'), 2);
        $issuance->last_update = now()->format('Y-m-d H:i:s');
        $issuance->save();
    }

    protected function resolveSiNo(?string $siNo): string
    {
        if (!empty($siNo)) {
            return $siNo;
        }

        $year = date('Y');
        $month = date('m');
        $last = StockIssuance::where('si_no', 'LIKE', 'SI-' . $year . $month . '-%')
            ->orderByDesc('si_no')
            ->first();

        $lastNumber = $last ? intval(substr($last->si_no, -4)) : 0;

        return 'SI-' . $year . $month . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }
}
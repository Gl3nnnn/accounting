<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\Supplier;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchaseOrder::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'po_no');

        if (!empty($searchText)) {
            $allowedFields = ['po_no', 'status', 'remarks'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('po_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with('supplier');

        SortsIndex::apply($query, $request, [
            'po_no' => 'po_no',
            'po_date' => 'po_date',
            'supplier' => fn ($q, $dir) => $q->orderBy(Supplier::select('company')->whereColumn('supplier.id', 'p_order_h.supplier_id'), $dir),
            'total_amount' => 'total_amount',
            'status' => 'status',
        ], 'po_date');

        $orders = $query->paginate(20)->withQueryString();

        return view('purchase_orders.index', compact('orders'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('company')->get();
        return view('purchase_orders.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'po_no' => 'nullable|string|max:20|unique:p_order_h,po_no',
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'po_date' => 'nullable|date',
            'delivery_date' => 'nullable|date',
            'terms' => 'nullable|integer|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        // Auto-generate po_no if not provided
        if (empty($validated['po_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastOrder = PurchaseOrder::where('po_no', 'LIKE', 'PO-' . $year . $month . '-%')
                ->orderByDesc('po_no')
                ->first();

            if ($lastOrder) {
                $lastNumber = intval(substr($lastOrder->po_no, -4));
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }

            $validated['po_no'] = 'PO-' . $year . $month . '-' . $newNumber;
        }

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $order = PurchaseOrder::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Purchase order created successfully.']);
        }

        return redirect('/purchase-orders')->with('success', 'Purchase order created successfully.');
    }

    public function edit(string $id)
    {
        $order = PurchaseOrder::with('items.item')->findOrFail($id);
        $suppliers = Supplier::orderBy('company')->get();
        $items = Item::orderBy('desc_item')->get();
        return view('purchase_orders.edit', compact('order', 'suppliers', 'items'));
    }

    public function update(Request $request, string $id)
    {
        $order = PurchaseOrder::findOrFail($id);

        $validated = $request->validate([
            'po_no' => 'required|string|max:20|unique:p_order_h,po_no,' . $id,
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'po_date' => 'nullable|date',
            'delivery_date' => 'nullable|date',
            'terms' => 'nullable|integer|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $order->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $order->update($validated);

        return redirect('/purchase-orders')->with('success', 'Purchase order updated successfully.');
    }

    public function addItem(Request $request, string $id)
    {
        $order = PurchaseOrder::findOrFail($id);

        $validated = $request->validate([
            'item_id' => 'required|uuid|exists:item,id',
            'quantity' => 'required|numeric|min:0.001',
            'unit_price' => 'nullable|numeric|min:0',
        ]);

        $validated['p_order_h_id'] = $order->id;

        PurchaseOrderDetail::create($validated);

        $this->recalculateTotal($order);

        return back()->with('success', 'Item added successfully.');
    }

    public function deleteItem(string $id, string $itemId)
    {
        $order = PurchaseOrder::findOrFail($id);

        $detail = PurchaseOrderDetail::where('p_order_h_id', $id)->where('id', $itemId)->firstOrFail();
        $detail->delete();

        $this->recalculateTotal($order);

        return back()->with('success', 'Item deleted successfully.');
    }

    protected function recalculateTotal(PurchaseOrder $order)
    {
        $total = $order->items()->get()->sum(function ($detail) {
            return (float) $detail->quantity * (float) $detail->unit_price;
        });

        $order->total_amount = round($total, 2);
        $order->last_update = now()->format('Y-m-d H:i:s');
        $order->save();
    }

    public function destroy(string $id)
    {
        $order = PurchaseOrder::findOrFail($id);
        $order->delete();

        return redirect('/purchase-orders')->with('success', 'Purchase order deleted successfully.');
    }

    public function details(string $id)
    {
        $order = PurchaseOrder::with(['supplier', 'items.item', 'updater'])->findOrFail($id);
        return view('purchase_orders.details', compact('order'));
    }
}

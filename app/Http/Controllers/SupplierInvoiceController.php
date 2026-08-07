<?php

namespace App\Http\Controllers;

use App\Models\SupplierInvoice;
use App\Models\SupplierInvoiceDetail;
use App\Models\Supplier;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class SupplierInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = SupplierInvoice::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'invoice_no');

        if (!empty($searchText)) {
            $allowedFields = ['invoice_no', 'status', 'remarks'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('invoice_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with('supplier');

        SortsIndex::apply($query, $request, [
            'invoice_no' => 'invoice_no',
            'invoice_date' => 'invoice_date',
            'supplier' => fn ($q, $dir) => $q->orderBy(Supplier::select('company')->whereColumn('supplier.id', 'supplier_invoice.supplier_id'), $dir),
            'total_amount' => 'total_amount',
            'status' => 'status',
        ], 'invoice_date');

        $invoices = $query->paginate(20)->withQueryString();

        return view('supplier_invoices.index', compact('invoices'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('company')->get();
        $items = Item::orderBy('desc_item')->get();
        return view('supplier_invoices.create', compact('suppliers', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_no' => 'required|string|max:20|unique:supplier_invoice,invoice_no',
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'invoice_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'terms' => 'nullable|integer|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $invoice = SupplierInvoice::create($validated);

        return redirect('/supplier-invoices')->with('success', 'Supplier invoice created successfully.');
    }

    public function edit(string $id)
    {
        $invoice = SupplierInvoice::with('items.item')->findOrFail($id);
        $suppliers = Supplier::orderBy('company')->get();
        $items = Item::orderBy('desc_item')->get();
        return view('supplier_invoices.edit', compact('invoice', 'suppliers', 'items'));
    }

    public function update(Request $request, string $id)
    {
        $invoice = SupplierInvoice::findOrFail($id);

        $validated = $request->validate([
            'invoice_no' => 'required|string|max:20|unique:supplier_invoice,invoice_no,' . $id,
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'invoice_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'terms' => 'nullable|integer|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $invoice->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $invoice->update($validated);

        return redirect('/supplier-invoices')->with('success', 'Supplier invoice updated successfully.');
    }

    public function destroy(string $id)
    {
        $invoice = SupplierInvoice::findOrFail($id);
        $invoice->delete();

        return redirect('/supplier-invoices')->with('success', 'Supplier invoice deleted successfully.');
    }

    public function details(string $id)
    {
        $invoice = SupplierInvoice::with(['supplier', 'items.item'])->findOrFail($id);
        return view('supplier_invoices.details', compact('invoice'));
    }

    public function addItem(Request $request, string $id)
    {
        $invoice = SupplierInvoice::findOrFail($id);

        $validated = $request->validate([
            'item_id' => 'required|uuid|exists:item,id',
            'quantity' => 'required|numeric|min:0.001',
            'unit_price' => 'nullable|numeric|min:0',
        ]);

        $validated['supplier_invoice_id'] = $invoice->id;
        $validated['unit_price'] = $validated['unit_price'] ?? 0;
        $validated['total_price'] = round((float) $validated['quantity'] * (float) $validated['unit_price'], 2);

        SupplierInvoiceDetail::create($validated);

        $this->recalculateTotal($invoice);

        return back()->with('success', 'Item added successfully.');
    }

    public function deleteItem(string $id, string $itemId)
    {
        $invoice = SupplierInvoice::findOrFail($id);

        $detail = SupplierInvoiceDetail::where('supplier_invoice_id', $id)->where('id', $itemId)->firstOrFail();
        $detail->delete();

        $this->recalculateTotal($invoice);

        return back()->with('success', 'Item deleted successfully.');
    }

    protected function recalculateTotal(SupplierInvoice $invoice)
    {
        $invoice->total_amount = round((float) $invoice->items()->sum('total_price'), 2);
        $invoice->last_update = now()->format('Y-m-d H:i:s');
        $invoice->save();
    }
}
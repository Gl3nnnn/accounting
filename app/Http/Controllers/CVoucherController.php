<?php

namespace App\Http\Controllers;

use App\Models\CVoucher;
use App\Models\CVoucherDetail;
use App\Models\Supplier;
use App\Models\SupplierInvoice;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class CVoucherController extends Controller
{
    public function index(Request $request)
    {
        $query = CVoucher::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'cv_no');

        if (!empty($searchText)) {
            $allowedFields = ['cv_no', 'status'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('cv_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with('supplier');

        SortsIndex::apply($query, $request, [
            'cv_no' => 'cv_no',
            'cv_date' => 'cv_date',
            'supplier' => fn ($q, $dir) => $q->orderBy(Supplier::select('company')->whereColumn('supplier.id', 'c_voucher_h.supplier_id'), $dir),
            'total_amount' => 'total_amount',
            'status' => 'status',
        ], 'cv_date');

        $cvouchers = $query->paginate(20)->withQueryString();

        return view('cvouchers.index', compact('cvouchers'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('company')->get();
        return view('cvouchers.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cv_no' => 'nullable|string|max:20|unique:c_voucher_h,cv_no',
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'cv_date' => 'nullable|date',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:Pending,Posted,Cancelled',
            'net_payment' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        // Auto-generate cv_no if not provided
        if (empty($validated['cv_no'])) {
            $year = date('Y');
            $lastVoucher = CVoucher::where('cv_no', 'LIKE', 'PS' . $year . '-%')
                ->orderByDesc('cv_no')
                ->first();

            if ($lastVoucher) {
                $newNumber = str_pad(intval(substr($lastVoucher->cv_no, -5)) + 1, 5, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '00001';
            }

            $validated['cv_no'] = 'PS' . $year . '-' . $newNumber;
        }

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');
        $validated['void'] = 'N';
        $validated['status'] = $validated['status'] ?? 'Pending';
        $validated['net_payment'] = $validated['net_payment'] ?? 0;

        $cvoucher = CVoucher::create($validated);

        return redirect('/cvouchers')->with('success', 'CVoucher created successfully.');
    }

    public function show(string $id)
    {
        $cvoucher = CVoucher::with(['supplier', 'details.invoice', 'updater'])->findOrFail($id);
        return view('cvouchers.show', compact('cvoucher'));
    }

    public function edit(string $id)
    {
        $cvoucher = CVoucher::with(['details.invoice'])->findOrFail($id);
        $suppliers = Supplier::orderBy('company')->get();
        $invoices = SupplierInvoice::orderBy('invoice_no')->get();
        return view('cvouchers.edit', compact('cvoucher', 'suppliers', 'invoices'));
    }

    public function update(Request $request, string $id)
    {
        $cvoucher = CVoucher::findOrFail($id);

        $validated = $request->validate([
            'cv_no' => 'required|string|max:20|unique:c_voucher_h,cv_no,' . $id,
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'cv_date' => 'nullable|date',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:Pending,Posted,Cancelled',
            'net_payment' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $cvoucher->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $cvoucher->update($validated);

        return redirect('/cvouchers')->with('success', 'CVoucher updated successfully.');
    }

    public function updateStatus(Request $request, string $id)
    {
        $cvoucher = CVoucher::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:Pending,Posted,Cancelled',
        ]);

        $cvoucher->update([
            'status' => $validated['status'],
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);
        return back()->with('success', 'Status updated.');
    }

    public function addItem(Request $request, string $id)
    {
        $cvoucher = CVoucher::findOrFail($id);

        $validated = $request->validate([
            'invoice_id' => 'required|uuid|exists:supplier_invoice,id',
            'amount' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
        ]);

        $validated['c_voucher_h_id'] = $cvoucher->id;
        $validated['total_amount'] = $validated['amount'] + ($validated['tax_amount'] ?? 0);

        CVoucherDetail::create($validated);

        $this->recalculateTotal($cvoucher);

        return back()->with('success', 'Item added.');
    }

    public function deleteItem(string $id, string $itemId)
    {
        $cvoucher = CVoucher::findOrFail($id);

        $detail = CVoucherDetail::where('c_voucher_h_id', $id)->where('id', $itemId)->firstOrFail();
        $detail->delete();

        $this->recalculateTotal($cvoucher);

        return back()->with('success', 'Item deleted.');
    }

    protected function recalculateTotal(CVoucher $cvoucher)
    {
        $total = round((float) $cvoucher->details()->sum('total_amount'), 2);

        $cvoucher->total_amount = $total;
        $cvoucher->net_payment = $total;
        $cvoucher->last_update = now()->format('Y-m-d H:i:s');
        $cvoucher->save();
    }

    public function destroy(string $id)
    {
        $cvoucher = CVoucher::findOrFail($id);
        $cvoucher->delete();

        return redirect('/cvouchers')->with('success', 'CVoucher deleted successfully.');
    }
}
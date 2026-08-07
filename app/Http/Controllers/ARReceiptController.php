<?php

namespace App\Http\Controllers;

use App\Models\ARReceipt;
use App\Models\ARReceiptDetail;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class ARReceiptController extends Controller
{
    public function index(Request $request)
    {
        $query = ARReceipt::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'ar_no');

        if (!empty($searchText)) {
            $allowedFields = ['ar_no', 'check_no', 'status'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('ar_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with('customer');

        SortsIndex::apply($query, $request, [
            'ar_no' => 'ar_no',
            'receipt_date' => 'receipt_date',
            'customer' => fn ($q, $dir) => $q->orderBy(Customer::select('company')->whereColumn('customer_h.id', 'a_receipt_h.customer_id'), $dir),
            'check_no' => 'check_no',
            'total_amount' => 'total_amount',
            'status' => 'status',
        ], 'receipt_date');

        $receipts = $query->paginate(20)->withQueryString();

        return view('ar_receipts.index', compact('receipts'));
    }

    public function create()
    {
        $customers = Customer::orderBy('company')->get();
        return view('ar_receipts.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ar_no' => 'nullable|string|max:20|unique:a_receipt_h,ar_no',
            'customer_id' => 'required|uuid|exists:customer_h,id',
            'receipt_date' => 'nullable|date',
            'check_no' => 'nullable|string|max:20',
            'check_date' => 'nullable|date',
            'bank_name' => 'nullable|string|max:100',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        // Auto-generate ar_no if not provided
        if (empty($validated['ar_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastReceipt = ARReceipt::where('ar_no', 'LIKE', 'AR-' . $year . $month . '-%')
                ->orderByDesc('ar_no')
                ->first();

            if ($lastReceipt) {
                $lastNumber = intval(substr($lastReceipt->ar_no, -4));
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }

            $validated['ar_no'] = 'AR-' . $year . $month . '-' . $newNumber;
        }

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $receipt = ARReceipt::create($validated);

        return redirect('/ar-receipts')->with('success', 'AR Receipt created successfully.');
    }

    public function edit(string $id)
    {
        $receipt = ARReceipt::with('details.statementOfAccount')->findOrFail($id);
        $customers = Customer::orderBy('company')->get();
        $statements = \App\Models\StatementOfAccount::with('customer')->orderBy('soa_no')->get();
        return view('ar_receipts.edit', compact('receipt', 'customers', 'statements'));
    }

    public function update(Request $request, string $id)
    {
        $receipt = ARReceipt::findOrFail($id);

        $validated = $request->validate([
            'ar_no' => 'required|string|max:20|unique:a_receipt_h,ar_no,' . $id,
            'customer_id' => 'required|uuid|exists:customer_h,id',
            'receipt_date' => 'nullable|date',
            'check_no' => 'nullable|string|max:20',
            'check_date' => 'nullable|date',
            'bank_name' => 'nullable|string|max:100',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $receipt->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $receipt->update($validated);

        return redirect('/ar-receipts')->with('success', 'AR Receipt updated successfully.');
    }

    public function destroy(string $id)
    {
        $receipt = ARReceipt::findOrFail($id);
        $receipt->delete();

        return redirect('/ar-receipts')->with('success', 'AR Receipt deleted successfully.');
    }

    public function details(string $id)
    {
        $receipt = ARReceipt::with(['customer', 'details.statementOfAccount'])->findOrFail($id);
        return view('ar_receipts.details', compact('receipt'));
    }

    public function storeDetail(Request $request, string $id)
    {
        $receipt = ARReceipt::findOrFail($id);

        $validated = $request->validate([
            'soa_h_id' => 'required|uuid|exists:soa_h,id',
            'amountApplied' => 'required|numeric|min:0',
        ]);

        ARReceiptDetail::create([
            'a_receipt_h_id' => $receipt->id,
            'soa_h_id' => $validated['soa_h_id'],
            'amountApplied' => $validated['amountApplied'],
        ]);

        $this->recalculateTotal($receipt);

        return back()->with('success', 'Receipt detail added successfully.');
    }

    public function destroyDetail(string $id, string $detailId)
    {
        $receipt = ARReceipt::findOrFail($id);

        $detail = ARReceiptDetail::where('a_receipt_h_id', $id)->findOrFail($detailId);
        $detail->delete();

        $this->recalculateTotal($receipt);

        return back()->with('success', 'Receipt detail removed successfully.');
    }

    protected function recalculateTotal(ARReceipt $receipt)
    {
        $receipt->total_amount = round((float) $receipt->details()->sum('amountApplied'), 2);
        $receipt->last_update = now()->format('Y-m-d H:i:s');
        $receipt->save();
    }
}

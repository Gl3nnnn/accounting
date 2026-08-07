<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentDetail;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'pay_no');

        if (!empty($searchText)) {
            $allowedFields = ['pay_no', 'check_no', 'status'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('pay_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with(['supplier', 'customer']);

        SortsIndex::apply($query, $request, [
            'pay_no' => 'pay_no',
            'or_date' => 'or_date',
            'supplier' => fn ($q, $dir) => $q->orderBy(Supplier::select('company')->whereColumn('supplier.id', 'payment_h.supplier_id'), $dir),
            'check_no' => 'check_no',
            'total_amount' => 'total_amount',
            'status' => 'status',
        ], 'or_date');

        $payments = $query->paginate(20)->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('company')->get();
        return view('payments.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pay_no' => 'nullable|string|max:20|unique:payment_h,pay_no',
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'payment_date' => 'nullable|date',
            'check_no' => 'nullable|string|max:20',
            'check_date' => 'nullable|date',
            'bank_name' => 'nullable|string|max:100',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        // Auto-generate pay_no if not provided
        if (empty($validated['pay_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastPayment = Payment::where('pay_no', 'LIKE', 'PAY-' . $year . $month . '-%')
                ->orderByDesc('pay_no')
                ->first();

            if ($lastPayment) {
                $lastNumber = intval(substr($lastPayment->pay_no, -4));
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }

            $validated['pay_no'] = 'PAY-' . $year . $month . '-' . $newNumber;
        }

        // Keep or_no in sync with pay_no so legacy views/accessors continue to work
        if (empty($validated['or_no'])) {
            $validated['or_no'] = $validated['pay_no'];
        }

        // Avoid inserting NULL into NOT NULL legacy columns (e.g. payment_h.total_amount in sqlite)
        if (! array_key_exists('total_amount', $validated) || $validated['total_amount'] === null || $validated['total_amount'] === '') {
            $validated['total_amount'] = 0;
        }


        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $payment = Payment::create($validated);



        return redirect('/payments')->with('success', 'Payment created successfully.');
    }

    public function edit(string $id)
    {
        $payment = Payment::with('details.invoice')->findOrFail($id);
        $suppliers = Supplier::orderBy('company')->get();
        $invoices = \App\Models\SupplierInvoice::orderBy('invoice_no')->get();
        return view('payments.edit', compact('payment', 'suppliers', 'invoices'));
    }

    public function update(Request $request, string $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'pay_no' => 'required|string|max:20|unique:payment_h,pay_no,' . $id,
            'supplier_id' => 'required|uuid|exists:supplier,id',
            'payment_date' => 'nullable|date',
            'check_no' => 'nullable|string|max:20',
            'check_date' => 'nullable|date',
            'bank_name' => 'nullable|string|max:100',
            'total_amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        if (! array_key_exists('total_amount', $validated) || $validated['total_amount'] === null || $validated['total_amount'] === '') {
            $validated['total_amount'] = 0;
        }

        $validated['login_id'] = $request->user()->id ?? $payment->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $payment->update($validated);


        return redirect('/payments')->with('success', 'Payment updated successfully.');
    }

    public function destroy(string $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect('/payments')->with('success', 'Payment deleted successfully.');
    }

    public function show(string $id)
    {
        $payment = Payment::with(['supplier', 'details.invoice'])->findOrFail($id);
        return view('payments.show', compact('payment'));
    }

    public function details(string $id)
    {
        return $this->show($id);
    }

    public function storeDetail(Request $request, string $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'p_invoice_h_id' => 'required|uuid|exists:supplier_invoice,id',
            'amount' => 'required|numeric|min:0',
        ]);

        PaymentDetail::create([
            'payment_h_id' => $payment->id,
            'p_invoice_h_id' => $validated['p_invoice_h_id'],
            'amount' => $validated['amount'],
        ]);

        $this->recalculateTotal($payment);

        return back()->with('success', 'Invoice allocation added successfully.');
    }

    public function destroyDetail(string $id, string $detailId)
    {
        $payment = Payment::findOrFail($id);

        $detail = PaymentDetail::where('payment_h_id', $id)->findOrFail($detailId);
        $detail->delete();

        $this->recalculateTotal($payment);

        return back()->with('success', 'Invoice allocation removed successfully.');
    }

    protected function recalculateTotal(Payment $payment)
    {
        $payment->total_amount = round((float) $payment->details()->sum('amount'), 2);
        $payment->last_update = now()->format('Y-m-d H:i:s');
        $payment->save();
    }
}

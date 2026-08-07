<?php

namespace App\Http\Controllers;

use App\Models\StatementOfAccount;
use App\Models\StatementOfAccountDetail;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class StatementOfAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = StatementOfAccount::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'soa_no');

        if (!empty($searchText)) {
            $allowedFields = ['soa_no', 'status', 'remarks'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('soa_no', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with('customer');

        SortsIndex::apply($query, $request, [
            'soa_no' => 'soa_no',
            'soa_date' => 'soa_date',
            'customer' => fn ($q, $dir) => $q->orderBy(Customer::select('company')->whereColumn('customer_h.id', 'soa_h.customer_h_id'), $dir),
            'status' => 'status',
        ], 'soa_date');

        $statements = $query->paginate(20)->withQueryString();

        return view('statements.index', compact('statements'));
    }

    public function create()
    {
        $customers = Customer::orderBy('company')->get();
        return view('statements.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'soa_no' => 'nullable|string|max:20|unique:soa_h,soa_no',
            'customer_h_id' => 'required|uuid|exists:customer_h,id',
            'soa_date' => 'nullable|date',
            'period_from' => 'nullable|date',
            'period_to' => 'nullable|date',
            'total_charges' => 'nullable|numeric|min:0',
            'total_credits' => 'nullable|numeric|min:0',
            'total_amount_due' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'soa_h_remarks' => 'nullable|string',
        ]);

        // Default status to Draft if not provided
        if (empty($validated['status'])) {
            $validated['status'] = 'Draft';
        }

        // Auto-generate soa_no if not provided
        if (empty($validated['soa_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastStatement = StatementOfAccount::where('soa_no', 'LIKE', 'SOA-' . $year . $month . '-%')
                ->orderByDesc('soa_no')
                ->first();

            if ($lastStatement) {
                $lastNumber = intval(substr($lastStatement->soa_no, -4));
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }

            $validated['soa_no'] = 'SOA-' . $year . $month . '-' . $newNumber;
        }

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $statement = StatementOfAccount::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Statement of Account created successfully.']);
        }

        return redirect('/statements')->with('success', 'Statement of Account created successfully.');
    }

    public function edit(string $id)
    {
        $statement = StatementOfAccount::with('details')->findOrFail($id);
        $customers = Customer::orderBy('company')->get();
        return view('statements.edit', compact('statement', 'customers'));
    }

    public function update(Request $request, string $id)
    {
        $statement = StatementOfAccount::findOrFail($id);

        $validated = $request->validate([
            'soa_no' => 'required|string|max:20|unique:soa_h,soa_no,' . $id,
            'customer_h_id' => 'required|uuid|exists:customer_h,id',
            'soa_date' => 'nullable|date',
            'period_from' => 'nullable|date',
            'period_to' => 'nullable|date',
            'total_charges' => 'nullable|numeric|min:0',
            'total_credits' => 'nullable|numeric|min:0',
            'total_amount_due' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
            'soa_h_remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $statement->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $statement->update($validated);

        return redirect('/statements')->with('success', 'Statement of Account updated successfully.');
    }

    public function destroy(string $id)
    {
        $statement = StatementOfAccount::findOrFail($id);
        $statement->delete();

        return redirect('/statements')->with('success', 'Statement of Account deleted successfully.');
    }

    public function storeDetail(Request $request, string $id)
    {
        $statement = StatementOfAccount::findOrFail($id);

        $validated = $request->validate([
            'trans_type' => 'required|string|max:50',
            'trans_no' => 'nullable|string|max:50',
            'trans_date' => 'nullable|date',
            'charges' => 'nullable|numeric|min:0',
            'credits' => 'nullable|numeric|min:0',
        ]);

        StatementOfAccountDetail::create([
            'soa_h_id' => $statement->id,
            'trans_type' => $validated['trans_type'],
            'trans_no' => $validated['trans_no'] ?? null,
            'trans_date' => $validated['trans_date'] ?? null,
            'charges' => $validated['charges'] ?? 0,
            'credits' => $validated['credits'] ?? 0,
            'balance' => ($validated['charges'] ?? 0) - ($validated['credits'] ?? 0),
        ]);

        $this->recalculateTotals($statement);

        return back()->with('success', 'Ledger line added successfully.');
    }

    public function destroyDetail(string $id, string $detailId)
    {
        $statement = StatementOfAccount::findOrFail($id);

        $detail = StatementOfAccountDetail::where('soa_h_id', $id)->findOrFail($detailId);
        $detail->delete();

        $this->recalculateTotals($statement);

        return back()->with('success', 'Ledger line removed successfully.');
    }

    protected function recalculateTotals(StatementOfAccount $statement)
    {
        $charges = round((float) $statement->details()->sum('charges'), 2);
        $credits = round((float) $statement->details()->sum('credits'), 2);

        $statement->total_charges = $charges;
        $statement->total_credits = $credits;
        $statement->total_amount_due = round($charges - $credits, 2);
        $statement->last_update = now()->format('Y-m-d H:i:s');
        $statement->save();
    }

    public function details(string $id)
    {
        $statement = StatementOfAccount::with(['customer', 'details'])->findOrFail($id);
        return view('statements.details', compact('statement'));
    }

    public function show(string $id)
    {
        $statement = StatementOfAccount::with(['customer', 'details'])->findOrFail($id);
        return view('statements.details', compact('statement'));
    }
}
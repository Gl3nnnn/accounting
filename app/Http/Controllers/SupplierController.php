<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Support\SortsIndex;
use App\Traits\ExportsCsv;

class SupplierController extends Controller
{
    use ExportsCsv;

    public function index(Request $request)
    {
        $query = Supplier::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'company');

        if (!empty($searchText)) {
            $allowedFields = ['company', 'supplier_no', 'email', 'website', 'tin_no'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('company', 'LIKE', '%' . $searchText . '%');
            }
        }

        SortsIndex::apply($query, $request, [
            'supplier_no' => 'supplier_no',
            'company' => 'company',
            'st_address' => 'st_address',
            'contact_person' => 'contact_lname',
            'terms' => 'terms',
            'accredited' => 'accredited',
            'last_update' => 'last_update',
        ], 'last_update');

        $suppliers = $query->paginate(20)->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_no' => 'required|string|max:20|unique:supplier,supplier_no',
            'company' => 'required|string|max:100',
            'st_address' => 'nullable|string|max:100',
            'tin_no' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'type' => 'required|in:Private,Government,Foreign',
            'terms' => 'required|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'contact_fname' => 'nullable|string|max:20',
            'contact_lname' => 'required|string|max:20',
            'contact_dept' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:100',
            'landline' => 'nullable|string|max:100',
            'accredited' => 'required|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id;

        Supplier::create($validated);

        return redirect('/suppliers')->with('success', 'Supplier created successfully.');
    }

    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'supplier_no' => 'required|string|max:20|unique:supplier,supplier_no,' . $id,
            'company' => 'required|string|max:100',
            'st_address' => 'nullable|string|max:100',
            'tin_no' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'type' => 'required|in:Private,Government,Foreign',
            'terms' => 'required|integer|min:0',
            'credit_limit' => 'nullable|numeric|min:0',
            'contact_fname' => 'nullable|string|max:20',
            'contact_lname' => 'required|string|max:20',
            'contact_dept' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:100',
            'landline' => 'nullable|string|max:100',
            'accredited' => 'required|in:Y,N',
        ]);

        $supplier->update($validated);

        return redirect('/suppliers')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect('/suppliers')->with('success', 'Supplier deleted successfully.');
    }

    public function exportCsv()
    {
        $rows = Supplier::orderBy('company')->get(['supplier_no', 'company', 'st_address', 'tin_no', 'email', 'mobile', 'landline', 'accredited']);
        return $this->streamCsv($rows, ['No', 'Company', 'Address', 'TIN', 'Email', 'Mobile', 'Landline', 'Accredited'], 'suppliers.csv');
    }
}

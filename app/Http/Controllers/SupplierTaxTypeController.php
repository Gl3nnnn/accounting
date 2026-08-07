<?php

namespace App\Http\Controllers;

use App\Models\SupplierTaxType;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class SupplierTaxTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = SupplierTaxType::query();

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where('code_supplier_tax_type', 'LIKE', '%' . $searchText . '%')
                 ->orWhere('desc_supplier_tax_type', 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'code_supplier_tax_type' => 'code_supplier_tax_type',
            'desc_supplier_tax_type' => 'desc_supplier_tax_type',
            'tax_pct' => 'tax_pct',
            'last_update' => 'last_update',
        ], 'last_update');

        $supplierTaxTypes = $query->paginate(20)->withQueryString();

        return view('supplier_tax_types.index', compact('supplierTaxTypes'));
    }

    public function create()
    {
        return view('supplier_tax_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_supplier_tax_type' => 'required|string|max:20|unique:supplier_tax_type,code_supplier_tax_type',
            'desc_supplier_tax_type' => 'required|string|max:100',
            'tax_pct' => 'nullable|numeric|min:0|max:100',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        SupplierTaxType::create($validated);

        return redirect('/supplier-tax-types')->with('success', 'Supplier tax type created successfully.');
    }

    public function edit(string $id)
    {
        $supplierTaxType = SupplierTaxType::findOrFail($id);
        return view('supplier_tax_types.edit', compact('supplierTaxType'));
    }

    public function update(Request $request, string $id)
    {
        $supplierTaxType = SupplierTaxType::findOrFail($id);

        $validated = $request->validate([
            'code_supplier_tax_type' => 'required|string|max:20|unique:supplier_tax_type,code_supplier_tax_type,' . $id,
            'desc_supplier_tax_type' => 'required|string|max:100',
            'tax_pct' => 'nullable|numeric|min:0|max:100',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? $supplierTaxType->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $supplierTaxType->update($validated);

        return redirect('/supplier-tax-types')->with('success', 'Supplier tax type updated successfully.');
    }

    public function destroy(string $id)
    {
        $supplierTaxType = SupplierTaxType::findOrFail($id);
        $supplierTaxType->delete();

        return redirect('/supplier-tax-types')->with('success', 'Supplier tax type deleted successfully.');
    }
}
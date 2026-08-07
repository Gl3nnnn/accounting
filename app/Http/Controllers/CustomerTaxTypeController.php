<?php

namespace App\Http\Controllers;

use App\Models\CustomerTaxType;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class CustomerTaxTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = CustomerTaxType::query();

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where('code_customer_tax_type', 'LIKE', '%' . $searchText . '%')
                 ->orWhere('desc_customer_tax_type', 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'code_customer_tax_type' => 'code_customer_tax_type',
            'desc_customer_tax_type' => 'desc_customer_tax_type',
            'tax_pct' => 'tax_pct',
            'last_update' => 'last_update',
        ], 'last_update');

        $customerTaxTypes = $query->paginate(20)->withQueryString();

        return view('customer_tax_types.index', compact('customerTaxTypes'));
    }

    public function create()
    {
        return view('customer_tax_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_customer_tax_type' => 'required|string|max:20|unique:customer_tax_type,code_customer_tax_type',
            'desc_customer_tax_type' => 'required|string|max:100',
            'tax_pct' => 'nullable|numeric|min:0|max:100',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        CustomerTaxType::create($validated);

        return redirect('/customer-tax-types')->with('success', 'Customer tax type created successfully.');
    }

    public function edit(string $id)
    {
        $customerTaxType = CustomerTaxType::findOrFail($id);
        return view('customer_tax_types.edit', compact('customerTaxType'));
    }

    public function update(Request $request, string $id)
    {
        $customerTaxType = CustomerTaxType::findOrFail($id);

        $validated = $request->validate([
            'code_customer_tax_type' => 'required|string|max:20|unique:customer_tax_type,code_customer_tax_type,' . $id,
            'desc_customer_tax_type' => 'required|string|max:100',
            'tax_pct' => 'nullable|numeric|min:0|max:100',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? $customerTaxType->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $customerTaxType->update($validated);

        return redirect('/customer-tax-types')->with('success', 'Customer tax type updated successfully.');
    }

    public function destroy(string $id)
    {
        $customerTaxType = CustomerTaxType::findOrFail($id);
        $customerTaxType->delete();

        return redirect('/customer-tax-types')->with('success', 'Customer tax type deleted successfully.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\CostCenter;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class CostCenterController extends Controller
{
    public function index(Request $request)
    {
        $query = CostCenter::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_cost_center');

        if (!empty($searchText)) {
            $allowedFields = ['code_cost_center', 'name_cost_center'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('code_cost_center', 'LIKE', '%' . $searchText . '%');
            }
        }

        SortsIndex::apply($query, $request, [
            'code_cost_center' => 'code_cost_center',
            'name_cost_center' => 'name_cost_center',
            'active' => 'active',
            'last_update' => 'last_update',
        ], 'last_update');

        $costCenters = $query->paginate(20)->withQueryString();

        return view('cost_centers.index', compact('costCenters'));
    }

    public function create()
    {
        return view('cost_centers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_cost_center' => 'required|string|max:20|unique:cost_center,code_cost_center',
            'name_cost_center' => 'required|string|max:100',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        CostCenter::create($validated);

        return redirect('/cost-centers')->with('success', 'Cost center created successfully.');
    }

    public function edit(string $id)
    {
        $costCenter = CostCenter::findOrFail($id);
        return view('cost_centers.edit', compact('costCenter'));
    }

    public function update(Request $request, string $id)
    {
        $costCenter = CostCenter::findOrFail($id);

        $validated = $request->validate([
            'code_cost_center' => 'required|string|max:20|unique:cost_center,code_cost_center,' . $id,
            'name_cost_center' => 'required|string|max:100',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? $costCenter->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $costCenter->update($validated);

        return redirect('/cost-centers')->with('success', 'Cost center updated successfully.');
    }

    public function destroy(string $id)
    {
        $costCenter = CostCenter::findOrFail($id);
        $costCenter->delete();

        return redirect('/cost-centers')->with('success', 'Cost center deleted successfully.');
    }
}
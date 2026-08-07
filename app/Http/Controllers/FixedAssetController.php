<?php

namespace App\Http\Controllers;

use App\Models\FixedAsset;
use App\Models\AssetCategory;
use App\Models\FixedAssetLocation;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class FixedAssetController extends Controller
{
    public function index(Request $request)
    {
        $query = FixedAsset::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_fixed_asset');

        if (!empty($searchText)) {
            $allowedFields = ['code_fixed_asset', 'desc_fixed_asset', 'status'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('code_fixed_asset', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with(['category', 'location']);

        SortsIndex::apply($query, $request, [
            'code_fixed_asset' => 'code_fixed_asset',
            'desc_fixed_asset' => 'desc_fixed_asset',
            'category' => fn ($q, $dir) => $q->orderBy(AssetCategory::select('name_asset_category')->whereColumn('asset_category.id', 'fixed_asset.asset_category_id'), $dir),
            'acquisition_cost' => 'acquisition_cost',
            'location' => fn ($q, $dir) => $q->orderBy(FixedAssetLocation::select('name_fixed_asset_location')->whereColumn('fixed_asset_location.id', 'fixed_asset.fixed_asset_location_id'), $dir),
            'status' => 'status',
            'last_update' => 'last_update',
        ], 'last_update');

        $assets = $query->paginate(20)->withQueryString();

        return view('fixed_assets.index', compact('assets'));
    }

    public function create()
    {
        $categories = AssetCategory::orderBy('name_asset_category')->get();
        $locations = FixedAssetLocation::orderBy('name_fixed_asset_location')->get();
        return view('fixed_assets.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_fixed_asset' => 'required|string|max:20|unique:fixed_asset,code_fixed_asset',
            'desc_fixed_asset' => 'required|string|max:255',
            'asset_category_id' => 'nullable|uuid|exists:asset_category,id',
            'fixed_asset_location_id' => 'nullable|uuid|exists:fixed_asset_location,id',
            'date_acquired' => 'nullable|date',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'useful_life' => 'nullable|integer|min:0',
            'depreciation_method' => 'nullable|string|max:20',
            'depreciation_rate' => 'nullable|numeric|min:0',
            'accumulated_depreciation' => 'nullable|numeric|min:0',
            'book_value' => 'nullable|numeric|min:0',
            'salvage_value' => 'nullable|numeric|min:0',
            'debit_gl_account_id' => 'nullable|uuid|exists:gl_account,id',
            'credit_gl_account_id' => 'nullable|uuid|exists:gl_account,id',
            'depreciation_gl_account_id' => 'nullable|uuid|exists:gl_account,id',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        FixedAsset::create($validated);

        return redirect('/fixed-assets')->with('success', 'Fixed asset created successfully.');
    }

    public function edit(string $id)
    {
        $asset = FixedAsset::findOrFail($id);
        $categories = AssetCategory::orderBy('name_asset_category')->get();
        $locations = FixedAssetLocation::orderBy('name_fixed_asset_location')->get();
        return view('fixed_assets.edit', compact('asset', 'categories', 'locations'));
    }

    public function update(Request $request, string $id)
    {
        $asset = FixedAsset::findOrFail($id);

        $validated = $request->validate([
            'code_fixed_asset' => 'required|string|max:20|unique:fixed_asset,code_fixed_asset,' . $id,
            'desc_fixed_asset' => 'required|string|max:255',
            'asset_category_id' => 'nullable|uuid|exists:asset_category,id',
            'fixed_asset_location_id' => 'nullable|uuid|exists:fixed_asset_location,id',
            'date_acquired' => 'nullable|date',
            'acquisition_cost' => 'nullable|numeric|min:0',
            'useful_life' => 'nullable|integer|min:0',
            'depreciation_method' => 'nullable|string|max:20',
            'depreciation_rate' => 'nullable|numeric|min:0',
            'accumulated_depreciation' => 'nullable|numeric|min:0',
            'book_value' => 'nullable|numeric|min:0',
            'salvage_value' => 'nullable|numeric|min:0',
            'debit_gl_account_id' => 'nullable|uuid|exists:gl_account,id',
            'credit_gl_account_id' => 'nullable|uuid|exists:gl_account,id',
            'depreciation_gl_account_id' => 'nullable|uuid|exists:gl_account,id',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $asset->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $asset->update($validated);

        return redirect('/fixed-assets')->with('success', 'Fixed asset updated successfully.');
    }

    public function destroy(string $id)
    {
        $asset = FixedAsset::findOrFail($id);
        $asset->delete();

        return redirect('/fixed-assets')->with('success', 'Fixed asset deleted successfully.');
    }
}
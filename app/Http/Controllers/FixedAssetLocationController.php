<?php

namespace App\Http\Controllers;

use App\Models\FixedAssetLocation;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class FixedAssetLocationController extends Controller
{
    public function index(Request $request)
    {
        $query = FixedAssetLocation::query();

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where('name_fixed_asset_location', 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'name_fixed_asset_location' => 'name_fixed_asset_location',
            'desc_fixed_asset_location' => 'desc_fixed_asset_location',
            'last_update' => 'last_update',
        ], 'last_update');

        $locations = $query->paginate(20)->withQueryString();

        return view('fixed_asset_locations.index', compact('locations'));
    }

    public function create()
    {
        return view('fixed_asset_locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_fixed_asset_location' => 'required|string|max:100',
            'desc_fixed_asset_location' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        FixedAssetLocation::create($validated);

        return redirect('/fixed-asset-locations')->with('success', 'Location created successfully.');
    }

    public function edit(string $id)
    {
        $location = FixedAssetLocation::findOrFail($id);
        return view('fixed_asset_locations.edit', compact('location'));
    }

    public function update(Request $request, string $id)
    {
        $location = FixedAssetLocation::findOrFail($id);

        $validated = $request->validate([
            'name_fixed_asset_location' => 'required|string|max:100',
            'desc_fixed_asset_location' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $location->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');
        $validated['updated_at'] = now();

        $location->update($validated);

        return redirect('/fixed-asset-locations')->with('success', 'Location updated successfully.');
    }

    public function destroy(string $id)
    {
        $location = FixedAssetLocation::findOrFail($id);
        $location->delete();

        return redirect('/fixed-asset-locations')->with('success', 'Location deleted successfully.');
    }
}
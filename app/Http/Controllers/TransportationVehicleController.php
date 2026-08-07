<?php

namespace App\Http\Controllers;

use App\Models\TransportationVehicle;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class TransportationVehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = TransportationVehicle::query();

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where('plate_no', 'LIKE', '%' . $searchText . '%')
                  ->orWhere('vehicle_name', 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'plate_no' => 'plate_no',
            'vehicle_name' => 'vehicle_name',
            'model' => 'model',
            'make' => 'make',
            'status' => 'status',
            'last_update' => 'last_update',
        ], 'last_update');

        $vehicles = $query->paginate(20)->withQueryString();

        return view('transportation-vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('transportation-vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_no' => 'required|string|max:20|unique:transportation_vehicle,plate_no',
            'vehicle_name' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:50',
            'make' => 'nullable|string|max:50',
            'year' => 'nullable|integer|min:1900|max:2100',
            'color' => 'nullable|string|max:30',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        TransportationVehicle::create($validated);

        return redirect('/transportation-vehicles')->with('success', 'Vehicle created successfully.');
    }

    public function show(string $id)
    {
        $vehicle = TransportationVehicle::with('updater')->findOrFail($id);
        return view('transportation-vehicles.show', compact('vehicle'));
    }

    public function edit(string $id)
    {
        $vehicle = TransportationVehicle::findOrFail($id);
        return view('transportation-vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, string $id)
    {
        $vehicle = TransportationVehicle::findOrFail($id);

        $validated = $request->validate([
            'plate_no' => 'required|string|max:20|unique:transportation_vehicle,plate_no,' . $id,
            'vehicle_name' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:50',
            'make' => 'nullable|string|max:50',
            'year' => 'nullable|integer|min:1900|max:2100',
            'color' => 'nullable|string|max:30',
            'status' => 'nullable|string|max:20',
            'remarks' => 'nullable|string',
        ]);

        $validated['login_id'] = $request->user()->id ?? $vehicle->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $vehicle->update($validated);

        return redirect('/transportation-vehicles')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(string $id)
    {
        $vehicle = TransportationVehicle::findOrFail($id);
        $vehicle->delete();

        return redirect('/transportation-vehicles')->with('success', 'Vehicle deleted successfully.');
    }
}
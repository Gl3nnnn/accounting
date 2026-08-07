<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        $query = Position::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_position');

        if (!empty($searchText)) {
            $allowedFields = ['code_position', 'name_position'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('code_position', 'LIKE', '%' . $searchText . '%');
            }
        }

        SortsIndex::apply($query, $request, [
            'code_position' => 'code_position',
            'name_position' => 'name_position',
            'desc_position' => 'desc_position',
            'last_update' => 'last_update',
        ], 'last_update');

        $positions = $query->paginate(20)->withQueryString();

        return view('positions.index', compact('positions'));
    }

    public function create()
    {
        return view('positions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_position' => 'required|string|max:20|unique:position,code_position',
            'name_position' => 'required|string|max:100',
            'rate' => 'nullable|numeric|min:0',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        Position::create($validated);

        return redirect('/positions')->with('success', 'Position created successfully.');
    }

    public function edit(string $id)
    {
        $position = Position::findOrFail($id);
        return view('positions.edit', compact('position'));

    }

    public function update(Request $request, string $id)
    {
        $position = Position::findOrFail($id);

        $validated = $request->validate([
            'code_position' => 'required|string|max:20|unique:position,code_position,' . $id,
            'name_position' => 'required|string|max:100',
            'desc_position' => 'nullable|string|max:255',
            'rate' => 'nullable|numeric|min:0',
        ]);



        $validated['login_id'] = $request->user()->id ?? $position->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');


        $position->update($validated);

        return redirect('/positions')->with('success', 'Position updated successfully.');
    }

    public function destroy(string $id)
    {
        $position = Position::findOrFail($id);

        if ($position->employees()->count() > 0) {
            return back()->withErrors(['delete' => 'Cannot delete position with assigned employees.']);
        }

        $position->delete();

        return redirect('/positions')->with('success', 'Position deleted successfully.');
    }
}
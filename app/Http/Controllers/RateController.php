<?php

namespace App\Http\Controllers;

use App\Models\Rate;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class RateController extends Controller
{
    public function index(Request $request)
    {
        $query = Rate::query();

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where(function ($query) use ($searchText) {
                $query->where('as_of', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('dollar_rate', 'LIKE', '%' . $searchText . '%');
            });
        }

        SortsIndex::apply($query, $request, [
            'as_of' => 'as_of',
            'dollar_rate' => 'dollar_rate',
        ], 'as_of');

        $rates = $query->paginate(20)->withQueryString();

        return view('rates.index', compact('rates'));
    }

    public function create()
    {
        return view('rates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'as_of' => 'nullable|date',
            'dollar_rate' => 'required|numeric|min:0',
        ]);

        Rate::create($validated);

        return redirect('/rates')->with('success', 'Rate created successfully.');
    }

    public function show(string $id)
    {
        $rate = Rate::findOrFail($id);
        return view('rates.show', compact('rate'));
    }

    public function edit(string $id)
    {
        $rate = Rate::findOrFail($id);
        return view('rates.edit', compact('rate'));
    }

    public function update(Request $request, string $id)
    {
        $rate = Rate::findOrFail($id);

        $validated = $request->validate([
            'as_of' => 'nullable|date',
            'dollar_rate' => 'required|numeric|min:0',
        ]);

        $rate->update($validated);

        return redirect('/rates')->with('success', 'Rate updated successfully.');
    }

    public function destroy(string $id)
    {
        $rate = Rate::findOrFail($id);
        $rate->delete();

        return redirect('/rates')->with('success', 'Rate deleted successfully.');
    }
}

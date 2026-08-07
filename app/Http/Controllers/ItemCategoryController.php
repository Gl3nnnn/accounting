<?php

namespace App\Http\Controllers;

use App\Models\ItemCategory;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class ItemCategoryController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');

        $query = ItemCategory::withCount('items')
            ->when($searchText, function ($query, $searchText) {
                $query->where('name_item_category', 'LIKE', "%{$searchText}%")
                    ->orWhere('desc_item_category', 'LIKE', "%{$searchText}%");
            });

        SortsIndex::apply($query, $request, [
            'name_item_category' => 'name_item_category',
            'desc_item_category' => 'desc_item_category',
            'last_update' => 'last_update',
        ], 'last_update');

        $categories = $query->paginate(20)->withQueryString();

        return view('item-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('item-categories.create', ['category' => new ItemCategory()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now();

        ItemCategory::create($validated);

        return redirect()->route('item-categories.index')->with('success', 'Supply category created successfully.');
    }

    public function show(ItemCategory $itemCategory)
    {
        $itemCategory->load(['items' => fn ($query) => $query->orderByDesc('last_update')]);

        return view('item-categories.show', ['category' => $itemCategory]);
    }

    public function edit(ItemCategory $itemCategory)
    {
        return view('item-categories.edit', ['category' => $itemCategory]);
    }

    public function update(Request $request, ItemCategory $itemCategory)
    {
        $validated = $this->validated($request);
        $validated['login_id'] = $request->user()->id ?? $itemCategory->login_id;
        $validated['last_update'] = now();

        $itemCategory->update($validated);

        return redirect()->route('item-categories.index')->with('success', 'Supply category updated successfully.');
    }

    public function destroy(ItemCategory $itemCategory)
    {
        $itemCategory->delete();

        return redirect()->route('item-categories.index')->with('success', 'Supply category deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name_item_category' => 'required|string|max:100',
            'desc_item_category' => 'nullable|string',
        ]);
    }
}

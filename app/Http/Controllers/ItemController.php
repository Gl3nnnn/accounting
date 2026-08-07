<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use App\Support\SortsIndex;
use App\Traits\ExportsCsv;

class ItemController extends Controller
{
    use ExportsCsv;

    public function index(Request $request)
    {
        $query = Item::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_item');

        if (!empty($searchText)) {
            $allowedFields = ['code_item', 'desc_item', 'unit', 'brand'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('code_item', 'LIKE', '%' . $searchText . '%');
            }
        }

        $query->with(['category', 'balances']);

        SortsIndex::apply($query, $request, [
            'code_item' => 'code_item',
            'desc_item' => 'desc_item',
            'brand' => 'brand',
            'unit' => 'unit',
            'on_hand' => 'on_hand',
            'reorder' => 'reorder',
            'unit_cost' => 'unit_cost',
            'category' => fn ($q, $dir) => $q->orderBy(ItemCategory::select('name_item_category')->whereColumn('item_category.id', 'item.item_category_id'), $dir),
            'last_update' => 'last_update',
        ], 'last_update');

        $items = $query->paginate(20)->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        $categories = ItemCategory::orderBy('name_item_category')->get();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_item' => 'required|string|max:20|unique:item,code_item',
            'desc_item' => 'required|string|max:255',
            'unit' => 'nullable|string|max:20',
            'unit_cost' => 'nullable|numeric|min:0',
            'item_category_id' => 'nullable|uuid|exists:item_category,id',
            'brand' => 'nullable|string|max:20',
            'reorder' => 'nullable|integer|min:0',
            'overstock' => 'nullable|integer|min:0',
            'on_hand' => 'nullable|integer|min:0',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');
        $validated['on_hand'] = $validated['on_hand'] ?? 0;
        $validated['overstock'] = $validated['overstock'] ?? 0;
        $validated['reorder'] = $validated['reorder'] ?? 0;

        Item::create($validated);

        return redirect('/items')->with('success', 'Item created successfully.');
    }

    public function edit(string $id)
    {
        $item = Item::findOrFail($id);
        $categories = ItemCategory::orderBy('name_item_category')->get();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'code_item' => 'required|string|max:20|unique:item,code_item,' . $id,
            'desc_item' => 'required|string|max:255',
            'unit' => 'nullable|string|max:20',
            'unit_cost' => 'nullable|numeric|min:0',
            'item_category_id' => 'nullable|uuid|exists:item_category,id',
            'brand' => 'nullable|string|max:20',
            'reorder' => 'nullable|integer|min:0',
            'overstock' => 'nullable|integer|min:0',
            'on_hand' => 'nullable|integer|min:0',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? $item->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $item->update($validated);

        return redirect('/items')->with('success', 'Item updated successfully.');
    }

    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect('/items')->with('success', 'Item deleted successfully.');
    }

    public function details(string $id)
    {
        $item = Item::with('category')->findOrFail($id);
        return view('items.details', compact('item'));
    }

    public function search(Request $request)
    {
        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_item');

        $query = Item::query();

        if (!empty($searchText)) {
            $allowedFields = ['code_item', 'desc_item', 'unit', 'brand'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('code_item', 'LIKE', '%' . $searchText . '%');
            }
        }

        $items = $query->orderBy('code_item')->limit(50)->get();

        return view('items.search', compact('items'));
    }

    public function exportCsv()
    {
        $rows = Item::orderBy('code_item')->get(['code_item', 'desc_item', 'unit', 'unit_cost', 'brand', 'reorder', 'on_hand', 'active']);
        return $this->streamCsv($rows, ['Code', 'Description', 'Unit', 'Unit Cost', 'Brand', 'Reorder Level', 'On Hand', 'Active'], 'items.csv');
    }
}
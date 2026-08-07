<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemBal;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BeginningInventoryController extends Controller
{
    public function index(Request $request)
    {
        // Mirror legacy _item_bal.php behavior:
        // - select item category OR search by item code
        // - provide an "as_of" date
        // - ensure item_bal rows exist for that date (calculated from prior balances + in/out movements)
        // - display balances and allow save/delete POST (legacy used AJAX-less form submit)

        $categories = ItemCategory::orderBy('name_item_category')->get();

        $itemCategoryId = $request->input('item_category_id');
        $itemCode = $request->input('item_code');
        $asOf = $request->input('as_of');

        // If not provided, show empty screen.
        if ((empty($itemCategoryId) && empty($itemCode)) || empty($asOf)) {
            return view('beginning_inventory.index', [
                'categories' => $categories,
                'itemCategoryId' => $itemCategoryId,
                'itemCode' => $itemCode,
                'asOf' => $asOf,
                'rows' => collect(),
            ]);
        }

        $rows = $this->ensureBalancesExist($itemCategoryId, $itemCode, $asOf);

        return view('beginning_inventory.index', [
            'categories' => $categories,
            'itemCategoryId' => $itemCategoryId,
            'itemCode' => $itemCode,
            'asOf' => $asOf,
            'rows' => $rows,
        ]);
    }

    public function store(Request $request)
    {
        $itemCategoryId = $request->input('item_category_id');
        $itemCode = $request->input('item_code');
        $asOf = $request->input('as_of');

        if ((empty($itemCategoryId) && empty($itemCode)) || empty($asOf)) {
            return redirect()->route('beginning-inventory.index')->with('error', 'Item category or Item Code and As Of date are required.');
        }

        // Every bal_* input must be a non-negative number. Without this a
        // non-numeric value would throw a QueryException (HTTP 500) when saved.
        $rules = [];
        foreach ($request->keys() as $key) {
            if (str_starts_with($key, 'bal_')) {
                $rules[$key] = 'required|numeric|min:0';
            }
        }
        $validated = $request->validate($rules);

        // Check if balances exist - only create if none exist yet
        $existingCheck = $this->balQuery($asOf, $itemCategoryId, $itemCode)->count();

        if ($existingCheck === 0) {
            $this->ensureBalancesExist($itemCategoryId, $itemCode, $asOf);
        }

        // Delete checked
        $existing = $this->balQuery($asOf, $itemCategoryId, $itemCode)->get();

        $deletedAny = false;
        foreach ($existing as $row) {
            $delKey = 'del_' . $row->id;
            if ($request->has($delKey)) {
                $row->delete();
                $deletedAny = true;
            }
        }

        // Update balances for rows included
        $updatedAny = false;
        foreach ($existing as $row) {
            $balKey = 'bal_' . $row->id;
            if ($request->has($balKey)) {
                $newBal = $validated[$balKey];
                $row->bal = $newBal;
                $row->save();
                $updatedAny = true;

                // Also update the item's on_hand
                $item = Item::find($row->item_id);
                if ($item) {
                    $item->on_hand = $newBal;
                    $item->save();
                }
            }
        }

        $message = $deletedAny ? 'Record(s) deleted.' : 'Changes saved.';
        if (!$deletedAny && !$updatedAny) {
            $message = 'No changes.';
        }

        $redirectParams = ['as_of' => $asOf];
        if (!empty($itemCategoryId)) {
            $redirectParams['item_category_id'] = $itemCategoryId;
        }
        if (!empty($itemCode)) {
            $redirectParams['item_code'] = $itemCode;
        }

        return redirect()->route('beginning-inventory.index', $redirectParams)->with('success', $message);
    }

    private function balQuery(string $asOf, ?string $itemCategoryId, ?string $itemCode)
    {
        $query = ItemBal::query()->where('as_of', 'like', $asOf . '%');

        if (!empty($itemCode)) {
            $query->join('item', 'item_bal.item_id', '=', 'item.id')
                ->where('item.code_item', $itemCode);
        } elseif (!empty($itemCategoryId)) {
            $query->where('item_bal.item_category_id', $itemCategoryId);
        }

        return $query;
    }

    private function ensureBalancesExist(?string $itemCategoryId, ?string $itemCode, string $asOf)
    {
        // Convert as_of to datetime for proper comparison
        $asOfDate = $asOf . ' 00:00:00';

        // Build query based on category OR item code
        $itemQuery = Item::where('active', 'Y');

        if (!empty($itemCode)) {
            // Search by exact item code
            $itemQuery->where('code_item', $itemCode);
        } elseif (!empty($itemCategoryId)) {
            // Search by category
            $itemQuery->where('item_category_id', $itemCategoryId);
        }

        $items = $itemQuery->orderBy('code_item')->get(['id', 'code_item', 'item_category_id', 'unit', 'on_hand']);

        // Create missing balances
        foreach ($items as $item) {
            // Check if any row exists for this item at as_of
            $existingRow = ItemBal::where('item_id', $item->id)
                ->where('as_of', 'like', $asOf . '%')
                ->first();

            if ($existingRow) {
                continue; // Skip if already exists
            }

            // Use item's on_hand as the base balance (this is the beginning inventory value)
            $bal = $item->on_hand ?? 0;

            ItemBal::create([
                'id' => (string) Str::uuid(),
                'item_id' => $item->id,
                'item_category_id' => $item->item_category_id,
                'as_of' => $asOf,
                'unit' => $item->unit,
                'bal' => $bal,
                'active' => 'Y',
            ]);
        }

        // Build the return query
        $balQuery = ItemBal::query()
            ->select('item_bal.*', 'item.code_item', 'item.desc_item')
            ->join('item', 'item_bal.item_id', '=', 'item.id')
            ->where('item_bal.active', 'Y')
            ->where('item_bal.as_of', 'like', $asOf . '%');

        if (!empty($itemCode)) {
            $balQuery->where('item.code_item', $itemCode);
        } elseif (!empty($itemCategoryId)) {
            $balQuery->where('item_bal.item_category_id', $itemCategoryId);
        }

        return $balQuery->orderBy('item.code_item')->get();
    }
}


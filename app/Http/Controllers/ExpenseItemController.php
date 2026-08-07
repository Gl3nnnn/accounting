<?php

namespace App\Http\Controllers;

use App\Models\ExpenseItem;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class ExpenseItemController extends Controller
{
    public function index(Request $request)
    {
        $query = ExpenseItem::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_expense_item');

        if (!empty($searchText)) {
            $allowedFields = ['code_expense_item', 'desc_expense_item'];
            if (in_array($field, $allowedFields, true)) {
                $query->where($field, 'LIKE', '%' . $searchText . '%');
            } else {
                $query->where('code_expense_item', 'LIKE', '%' . $searchText . '%');
            }
        }

        SortsIndex::apply($query, $request, [
            'code_expense_item' => 'code_expense_item',
            'desc_expense_item' => 'desc_expense_item',
            'max_budget' => 'max_budget',
            'std_budget' => 'std_budget',
            'last_update' => 'last_update',
        ], 'last_update');

        $expenseItems = $query->paginate(20)->withQueryString();

        return view('expense_items.index', compact('expenseItems'));
    }

    public function create()
    {
        return view('expense_items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_expense_item' => 'required|string|max:20|unique:expense_item,code_expense_item',
            'desc_expense_item' => 'required|string|max:100',
            'max_budget' => 'nullable|numeric|min:0',
            'std_budget' => 'nullable|numeric|min:0',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        ExpenseItem::create($validated);

        return redirect('/expense-items')->with('success', 'Expense item created successfully.');
    }

    public function edit(string $id)
    {
        $expenseItem = ExpenseItem::findOrFail($id);
        return view('expense_items.edit', compact('expenseItem'));
    }

    public function update(Request $request, string $id)
    {
        $expenseItem = ExpenseItem::findOrFail($id);

        $validated = $request->validate([
            'code_expense_item' => 'required|string|max:20|unique:expense_item,code_expense_item,' . $id,
            'desc_expense_item' => 'required|string|max:100',
            'max_budget' => 'nullable|numeric|min:0',
            'std_budget' => 'nullable|numeric|min:0',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? $expenseItem->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $expenseItem->update($validated);

        return redirect('/expense-items')->with('success', 'Expense item updated successfully.');
    }

    public function destroy(string $id)
    {
        $expenseItem = ExpenseItem::findOrFail($id);
        $expenseItem->delete();

        return redirect('/expense-items')->with('success', 'Expense item deleted successfully.');
    }
}
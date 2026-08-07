<?php

namespace App\Http\Controllers;

use App\Models\GlExpenseCategory;
use App\Models\GlAccount;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class GlExpenseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = GlExpenseCategory::query()->with('parentAccount');

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where('desc_gl_expense_cat', 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'desc_gl_expense_cat' => 'desc_gl_expense_cat',
            'parent' => fn ($q, $dir) => $q->orderBy(GlAccount::select('title_gl_account')->whereColumn('gl_account.id', 'gl_expense_cat.parent_gl_account_id'), $dir),
        ], 'desc_gl_expense_cat', 'asc');

        $categories = $query->paginate(20)->withQueryString();

        return view('gl-expense-categories.index', compact('categories'));
    }

    public function create()
    {
        $accounts = GlAccount::orderBy('code_gl_account')->get();
        return view('gl-expense-categories.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'desc_gl_expense_cat' => 'required|string|max:50|unique:gl_expense_cat,desc_gl_expense_cat',
        ]);

        $validated['parent_gl_account_id'] = $request->input('parent_gl_account_id') ?: null;

        GlExpenseCategory::create($validated);

        return redirect('/gl-expense-categories')->with('success', 'GL Expense Category created successfully.');
    }

    public function show(string $id)
    {
        $category = GlExpenseCategory::with('parentAccount', 'updater')->findOrFail($id);
        return view('gl-expense-categories.show', compact('category'));
    }

    public function edit(string $id)
    {
        $category = GlExpenseCategory::findOrFail($id);
        $accounts = GlAccount::orderBy('code_gl_account')->get();
        return view('gl-expense-categories.edit', compact('category', 'accounts'));
    }

    public function update(Request $request, string $id)
    {
        $category = GlExpenseCategory::findOrFail($id);

        $validated = $request->validate([
            'desc_gl_expense_cat' => 'required|string|max:50|unique:gl_expense_cat,desc_gl_expense_cat,' . $id,
        ]);

        $validated['parent_gl_account_id'] = $request->input('parent_gl_account_id') ?: null;

        $category->update($validated);

        return redirect('/gl-expense-categories')->with('success', 'GL Expense Category updated successfully.');
    }

    public function destroy(string $id)
    {
        $category = GlExpenseCategory::findOrFail($id);
        $category->delete();

        return redirect('/gl-expense-categories')->with('success', 'GL Expense Category deleted successfully.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\AccountingCourseCategory;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class AccountingCourseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');

        $query = AccountingCourseCategory::withCount('courses')
            ->when($searchText, fn ($query, $searchText) => $query->where('name_acctng_course_cat', 'LIKE', "%{$searchText}%"));

        SortsIndex::apply($query, $request, [
            'name_acctng_course_cat' => 'name_acctng_course_cat',
            'prio' => 'prio',
        ], 'prio', 'asc');

        $categories = $query->paginate(20)->withQueryString();

        return view('accounting-course-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('accounting-course-categories.create', ['category' => new AccountingCourseCategory()]);
    }

    public function store(Request $request)
    {
        AccountingCourseCategory::create($this->validated($request));

        return redirect()->route('accounting-course-categories.index')->with('success', 'Accounting course category created successfully.');
    }

    public function edit(AccountingCourseCategory $accountingCourseCategory)
    {
        return view('accounting-course-categories.edit', ['category' => $accountingCourseCategory]);
    }

    public function update(Request $request, AccountingCourseCategory $accountingCourseCategory)
    {
        $accountingCourseCategory->update($this->validated($request));

        return redirect()->route('accounting-course-categories.index')->with('success', 'Accounting course category updated successfully.');
    }

    public function destroy(AccountingCourseCategory $accountingCourseCategory)
    {
        $accountingCourseCategory->delete();

        return redirect()->route('accounting-course-categories.index')->with('success', 'Accounting course category deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name_acctng_course_cat' => 'required|string|max:100',
            'prio' => 'nullable|integer|min:0',
        ]);
    }
}

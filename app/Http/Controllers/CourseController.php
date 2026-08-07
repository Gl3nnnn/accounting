<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\AccountingCourseCategory;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');

$query = Course::query()
            ->when($searchText, function ($query, $searchText) {
                $query->where('code_course_h', 'LIKE', "%{$searchText}%")
                    ->orWhere('desc_course_h', 'LIKE', "%{$searchText}%");
            });

        SortsIndex::apply($query, $request, [
            'code_course_h' => 'code_course_h',
            'desc_course_h' => 'desc_course_h',
            'course_category_id' => 'course_category_id',
            'std_fee' => 'std_fee',
            'active' => 'active',
            'last_update' => 'last_update',
        ], 'last_update');

        $courses = $query->with('category')->paginate(20)->withQueryString();

        return view('courses.index', compact('courses'));
    }

public function create()
    {
        $categories = CourseCategory::orderBy('desc_course_category')->get();
        $accountingCategories = AccountingCourseCategory::orderBy('prio')->orderBy('name_acctng_course_cat')->get();

        return view('courses.create', [
            'course' => new Course(),
            'categories' => $categories,
            'accountingCategories' => $accountingCategories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['updated_by'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d');

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load('materials');

        return view('courses.show', compact('course'));
    }

public function edit(Course $course)
    {
        $categories = CourseCategory::orderBy('desc_course_category')->get();
        $accountingCategories = AccountingCourseCategory::orderBy('prio')->orderBy('name_acctng_course_cat')->get();

        return view('courses.edit', compact('course', 'categories', 'accountingCategories'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $this->validated($request, $course->id);
        $validated['updated_by'] = $request->user()->id ?? $course->updated_by;
        $validated['last_update'] = now()->format('Y-m-d');

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    private function validated(Request $request, ?string $courseId = null): array
    {
        return $request->validate([
            'code_course_h' => 'required|string|max:20|unique:course_h,code_course_h,' . $courseId,
'desc_course_h' => 'nullable|string|max:200',
            'desc_short' => 'nullable|string',
'course_category_id' => 'nullable|exists:course_category,id',
            'acctng_course_cat_id' => 'nullable|exists:acctng_course_cat,id',
            'tcroa' => 'nullable|string|max:20',
            'doc_id' => 'nullable|string|max:20',
            'no_of_days' => 'nullable|numeric|min:0',
            'no_of_hours' => 'nullable|integer|min:0',
            'min_students' => 'nullable|integer|min:0',
            'max_students' => 'nullable|integer|min:0',
            'std_fee' => 'required|numeric|min:0',
            'non_mem_rate' => 'nullable|numeric|min:0',
            'mem_rate' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'dollar_rate' => 'nullable|numeric|min:0',
            'active' => 'required|in:Y,N',
            'on_hold' => 'required|in:Y,N',
            'allow_promo' => 'required|in:Y,N',
            'dollar' => 'required|in:Y,N',
            'w_sat' => 'required|in:Y,N',
            'in_quota' => 'required|in:Y,N',
            'featured' => 'required|in:Y,N',
            'cert_course_title' => 'nullable|string',
            'cert_body_header' => 'nullable|string',
            'cert_body_text' => 'nullable|string',
            'modules' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);
    }
}

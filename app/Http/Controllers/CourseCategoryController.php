<?php

namespace App\Http\Controllers;

use App\Models\CourseCategory;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class CourseCategoryController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');

        $query = CourseCategory::withCount('courses')
            ->when($searchText, function ($query, $searchText) {
                $query->where('code_course_category', 'LIKE', "%{$searchText}%")
                    ->orWhere('desc_course_category', 'LIKE', "%{$searchText}%")
                    ->orWhere('remarks', 'LIKE', "%{$searchText}%");
            });

        SortsIndex::apply($query, $request, [
            'code_course_category' => 'code_course_category',
            'desc_course_category' => 'desc_course_category',
            'last_update' => 'last_update',
        ], 'last_update');

        $categories = $query->paginate(20)->withQueryString();

        return view('course-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('course-categories.create', ['category' => new CourseCategory()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['updated_by'] = $request->user()->id ?? null;
        $validated['last_update'] = now();

        CourseCategory::create($validated);

        return redirect()->route('course-categories.index')->with('success', 'Course category created successfully.');
    }

    public function show(CourseCategory $courseCategory)
    {
        $courseCategory->load(['courses' => fn ($query) => $query->orderByDesc('last_update')]);

        return view('course-categories.show', ['category' => $courseCategory]);
    }

    public function edit(CourseCategory $courseCategory)
    {
        return view('course-categories.edit', ['category' => $courseCategory]);
    }

    public function update(Request $request, CourseCategory $courseCategory)
    {
        $validated = $this->validated($request);
        $validated['updated_by'] = $request->user()->id ?? $courseCategory->updated_by;
        $validated['last_update'] = now();

        $courseCategory->update($validated);

        return redirect()->route('course-categories.index')->with('success', 'Course category updated successfully.');
    }

    public function destroy(CourseCategory $courseCategory)
    {
        $courseCategory->delete();

        return redirect()->route('course-categories.index')->with('success', 'Course category deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'code_course_category' => 'required|string|max:20',
            'desc_course_category' => 'required|string|max:100',
            'remarks' => 'nullable|string|max:150',
            'photo_file' => 'nullable|string|max:150',
        ]);
    }
}

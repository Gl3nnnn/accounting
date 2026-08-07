<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TrainingMaterial;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class TrainingMaterialController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');

        $query = TrainingMaterial::with('course')
            ->when($searchText, function ($query, $searchText) {
                $query->where('file_name', 'LIKE', "%{$searchText}%")
                    ->orWhere('file_desc', 'LIKE', "%{$searchText}%")
                    ->orWhere('file_category', 'LIKE', "%{$searchText}%")
                    ->orWhereHas('course', fn ($course) => $course->where('code_course_h', 'LIKE', "%{$searchText}%"));
            });

        SortsIndex::apply($query, $request, [
            'file_name' => 'file_name',
            'course' => fn ($q, $dir) => $q->orderBy(Course::select('code_course_h')->whereColumn('course_h.id', 'course_h_file.course_h_id'), $dir),
            'file_category' => 'file_category',
            'day_no' => 'day_no',
            'revision_no' => 'revision_no',
            'added' => 'added',
        ], 'added');

        $materials = $query->paginate(20)->withQueryString();

        return view('training-materials.index', compact('materials'));
    }

    public function create()
    {
        return view('training-materials.create', [
            'material' => new TrainingMaterial(['day_no' => 1, 'revision_no' => '1']),
            'courses' => $this->courses(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (!isset($data['file_name'])) {
            return back()->with('error', 'File is required.')->withInput();
        }
        unset($data['file']);
        TrainingMaterial::create($data);

        return redirect()->route('training-materials.index')->with('success', 'Training material created successfully.');
    }

    public function show(TrainingMaterial $trainingMaterial)
    {
        $trainingMaterial->load('course');

        return view('training-materials.show', ['material' => $trainingMaterial]);
    }

    public function edit(TrainingMaterial $trainingMaterial)
    {
        return view('training-materials.edit', [
            'material' => $trainingMaterial,
            'courses' => $this->courses(),
        ]);
    }

    public function update(Request $request, TrainingMaterial $trainingMaterial)
    {
        $trainingMaterial->update($this->validated($request, $trainingMaterial));

        return redirect()->route('training-materials.index')->with('success', 'Training material updated successfully.');
    }

    public function destroy(TrainingMaterial $trainingMaterial)
    {
        $trainingMaterial->delete();

        return redirect()->route('training-materials.index')->with('success', 'Training material deleted successfully.');
    }

    public function download(TrainingMaterial $trainingMaterial)
    {
        $fileName = $trainingMaterial->file_name;

        // Check common upload directories
        $paths = [
            storage_path('app/training-materials/' . basename($fileName)),
            storage_path('app/uploads/' . $fileName),
            storage_path('app/public/' . $fileName),
            public_path('uploads/' . $fileName),
            public_path('uploads/training-materials/' . basename($fileName)),
            public_path($fileName),
            public_path('storage/' . $fileName),
        ];

        foreach ($paths as $path) {
            if (file_exists($path)) {
                return response()->download($path);
            }
        }

        // File not found
        abort(404, 'File not found: ' . $fileName);
    }

    private function validated(Request $request, ?TrainingMaterial $material = null): array
    {
        $rules = [
            'file_desc' => 'required|string',
            'course_h_id' => 'nullable|exists:course_h,id',
            'day_no' => 'nullable|integer|min:1',
            'added' => 'nullable|date',
            'file_category' => 'nullable|string|max:50',
            'revision_no' => 'nullable|string|max:10',
        ];

        // File required on create, optional on update
        if (!$material) {
            $rules['file'] = 'required|file|max:51200|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,zip,rar,txt'; // 50MB max with allowed types
        } else {
            $rules['file'] = 'nullable|file|max:51200|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,zip,rar,txt';
        }

        $data = $request->validate($rules);

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());

            // Store outside the web root so files are only served via the authenticated route
            $uploadPath = storage_path('app/training-materials');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file->move($uploadPath, $fileName);
            $data['file_name'] = $fileName;
        }

        // Auto-set file_name if not provided
        if (!isset($data['file_name']) && $material) {
            $data['file_name'] = $material->file_name;
        }

        return $data;
    }

    private function courses()
    {
        return Course::orderBy('code_course_h')->get(['id', 'code_course_h', 'desc_course_h']);
    }
}

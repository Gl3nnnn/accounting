<?php

namespace App\Http\Controllers;

use App\Models\DocsSetup;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class DocsSetupController extends Controller
{
    public function index(Request $request)
    {
        $query = DocsSetup::query();

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where('doc_name', 'LIKE', '%' . $searchText . '%')
                  ->orWhere('doc_type', 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'doc_type' => 'doc_type',
            'doc_name' => 'doc_name',
            'prefix' => 'prefix',
            'next_no' => 'next_no',
            'active' => 'active',
            'last_update' => 'last_update',
        ], 'last_update');

        $docs = $query->paginate(20)->withQueryString();

        return view('docs-setup.index', compact('docs'));
    }

    public function create()
    {
        return view('docs-setup.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doc_type' => 'required|string|max:50|unique:docs_setup,doc_type',
            'doc_name' => 'required|string|max:100',
            'prefix' => 'nullable|string|max:20',
            'next_no' => 'nullable|integer|min:1',
            'min_length' => 'nullable|integer|min:1|max:20',
            'suffix' => 'nullable|string|max:20',
            'auto_series' => 'nullable|boolean',
            'active' => 'nullable|boolean',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        DocsSetup::create($validated);

        return redirect('/docs-setup')->with('success', 'Document Setup created successfully.');
    }

    public function show(string $id)
    {
        $doc = DocsSetup::with('updater')->findOrFail($id);
        return view('docs-setup.show', compact('doc'));
    }

    public function edit(string $id)
    {
        $doc = DocsSetup::findOrFail($id);
        return view('docs-setup.edit', compact('doc'));
    }

    public function update(Request $request, string $id)
    {
        $doc = DocsSetup::findOrFail($id);

        $validated = $request->validate([
            'doc_type' => 'required|string|max:50|unique:docs_setup,doc_type,' . $id,
            'doc_name' => 'required|string|max:100',
            'prefix' => 'nullable|string|max:20',
            'next_no' => 'nullable|integer|min:1',
            'min_length' => 'nullable|integer|min:1|max:20',
            'suffix' => 'nullable|string|max:20',
            'auto_series' => 'nullable|boolean',
            'active' => 'nullable|boolean',
        ]);

        $validated['login_id'] = $request->user()->id ?? $doc->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $doc->update($validated);

        return redirect('/docs-setup')->with('success', 'Document Setup updated successfully.');
    }

    public function destroy(string $id)
    {
        $doc = DocsSetup::findOrFail($id);
        $doc->delete();

        return redirect('/docs-setup')->with('success', 'Document Setup deleted successfully.');
    }
}
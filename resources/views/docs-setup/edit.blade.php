@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Document Setup</h1>

    <form method="POST" action="{{ route('docs-setup.update', $doc->id) }}" class="bg-white rounded-lg shadow p-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Doc Type *</label>
                <input type="text" name="doc_type" value="{{ old('doc_type', $doc->doc_type) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Doc Name *</label>
                <input type="text" name="doc_name" value="{{ old('doc_name', $doc->doc_name) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prefix</label>
                <input type="text" name="prefix" value="{{ old('prefix', $doc->prefix) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Next Number</label>
                <input type="number" name="next_no" value="{{ old('next_no', $doc->next_no) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Min Length</label>
                <input type="number" name="min_length" value="{{ old('min_length', $doc->min_length) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Suffix</label>
                <input type="text" name="suffix" value="{{ old('suffix', $doc->suffix) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="auto_series" value="1" {{ old('auto_series', $doc->auto_series) ? 'checked' : '' }} class="rounded">
                <label class="text-sm font-medium text-gray-700">Auto Series</label>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="active" value="1" {{ old('active', $doc->active) ? 'checked' : '' }} class="rounded">
                <label class="text-sm font-medium text-gray-700">Active</label>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">Update</button>
            <a href="{{ route('docs-setup.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>
@endsection
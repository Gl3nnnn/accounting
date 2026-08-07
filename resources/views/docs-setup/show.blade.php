@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Document: {{ $doc->doc_name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('docs-setup.edit', $doc->id) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('docs-setup.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <dl class="grid grid-cols-2 gap-4">
            <dt class="text-gray-500">Doc Type</dt>
            <dd class="text-gray-900">{{ $doc->doc_type }}</dd>

            <dt class="text-gray-500">Doc Name</dt>
            <dd class="text-gray-900">{{ $doc->doc_name }}</dd>

            <dt class="text-gray-500">Prefix</dt>
            <dd class="text-gray-900">{{ $doc->prefix ?? '-' }}</dd>

            <dt class="text-gray-500">Next Number</dt>
            <dd class="text-gray-900">{{ $doc->next_no }}</dd>

            <dt class="text-gray-500">Min Length</dt>
            <dd class="text-gray-900">{{ $doc->min_length }}</dd>

            <dt class="text-gray-500">Suffix</dt>
            <dd class="text-gray-900">{{ $doc->suffix ?? '-' }}</dd>

            <dt class="text-gray-500">Auto Series</dt>
            <dd class="text-gray-900">{{ $doc->auto_series ? 'Yes' : 'No' }}</dd>

            <dt class="text-gray-500">Status</dt>
            <dd class="text-gray-900">
                <span class="px-2 py-1 text-xs rounded-full {{ $doc->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $doc->active ? 'Active' : 'Inactive' }}
                </span>
            </dd>
        </dl>
    </div>
</div>
@endsection
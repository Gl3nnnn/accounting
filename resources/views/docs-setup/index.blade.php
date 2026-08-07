@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Document Setup</h1>
        <a href="{{ route('docs-setup.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">New Document</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <form method="GET" action="{{ route('docs-setup.index') }}" class="p-4 bg-gray-50 border-b">
            <div class="flex gap-4">
                <input type="text" name="search_text" value="{{ request('search_text') }}" placeholder="Search..." class="border rounded px-3 py-2 flex-1">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Search</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <x-sortable-th column="doc_type" label="Doc Type" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="doc_name" label="Doc Name" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="prefix" label="Prefix" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="next_no" label="Next No" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <x-sortable-th column="active" label="Active" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase" />
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($docs as $doc)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('docs-setup.show', $doc->id) }}" class="text-blue-600 hover:underline">{{ $doc->doc_type }}</a>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $doc->doc_name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $doc->prefix }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $doc->next_no }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $doc->active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $doc->active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('docs-setup.edit', $doc->id) }}" class="text-green-600 hover:underline mr-3">Edit</a>
                        <form method="POST" action="{{ route('docs-setup.destroy', $doc->id) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No documents found.</td></tr>
                @endforelse
            </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t"><x-table-summary :paginator="$docs" />{{ $docs->links() }}</div>
    </div>
</div>
@endsection

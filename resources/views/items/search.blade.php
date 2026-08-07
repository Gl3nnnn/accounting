@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-100">Item Search</h1>
        <a href="{{ route('items.index') }}" class="text-indigo-400 hover:text-indigo-300">← Back to Items</a>
    </div>

    <form method="GET" class="flex gap-4">
        <input type="text" name="search_text" placeholder="Search items..." value="{{ request('search_text') }}"
            class="flex-1 px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
        <select name="field" class="px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            <option value="code_item" {{ request('field') == 'code_item' ? 'selected' : '' }}>Code</option>
            <option value="desc_item" {{ request('field') == 'desc_item' ? 'selected' : '' }}>Description</option>
            <option value="unit" {{ request('field') == 'unit' ? 'selected' : '' }}>Unit</option>
            <option value="brand" {{ request('field') == 'brand' ? 'selected' : '' }}>Brand</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-200 font-medium">Search</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-700">
                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Code</th>
                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Description</th>
                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Unit</th>
                    <th class="text-left py-3 px-4 text-slate-400 font-medium">On Hand</th>
                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="border-b border-slate-800 hover:bg-slate-800/50">
                        <td class="py-3 px-4 text-slate-200">{{ $item->code_item }}</td>
                        <td class="py-3 px-4 text-slate-200">{{ $item->desc_item }}</td>
                        <td class="py-3 px-4 text-slate-300">{{ $item->unit ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-300">{{ $item->on_hand ?? 0 }}</td>
                        <td class="py-3 px-4">
                            <a href="{{ route('items.show', $item->id) }}" class="text-indigo-400 hover:text-indigo-300 mr-3">View</a>
                            <a href="{{ route('items.edit', $item->id) }}" class="text-indigo-400 hover:text-indigo-300">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500">No items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

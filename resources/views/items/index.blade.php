@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-100">Items</h1>
        <a href="{{ route('items.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-medium text-sm transition duration-200">
            + New Item
        </a>
    </div>

    <form method="GET" class="flex gap-4">
        <input type="text" name="search_text" placeholder="Search items..." value="{{ request('search_text') }}" 
            class="flex-1 px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500">
        <select name="field" class="px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            <option value="code_item" {{ request('field') == 'code_item' ? 'selected' : '' }}>Code</option>
            <option value="desc_item" {{ request('field') == 'desc_item' ? 'selected' : '' }}>Description</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-200 font-medium">Search</button>
    </form>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-700">
                    <x-sortable-th column="code_item" label="Code" class="text-left py-3 px-4 text-slate-400 font-medium" />
                    <x-sortable-th column="desc_item" label="Description" class="text-left py-3 px-4 text-slate-400 font-medium" />
                    <x-sortable-th column="brand" label="Brand" class="text-left py-3 px-4 text-slate-400 font-medium" />
                    <x-sortable-th column="unit" label="Unit" class="text-left py-3 px-4 text-slate-400 font-medium" />
                    <x-sortable-th column="on_hand" label="On Hand" class="text-right py-3 px-4 text-slate-400 font-medium" />
                    <x-sortable-th column="reorder" label="Reorder" class="text-right py-3 px-4 text-slate-400 font-medium" />
                    <x-sortable-th column="unit_cost" label="Unit Cost" class="text-right py-3 px-4 text-slate-400 font-medium" />
                    <x-sortable-th column="category" label="Category" class="text-left py-3 px-4 text-slate-400 font-medium" />
                    <th class="text-left py-3 px-4 text-slate-400 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="border-b border-slate-800 hover:bg-slate-800/50">
                        <td class="py-3 px-4 text-slate-200">{{ $item->code_item }}</td>
                        <td class="py-3 px-4 text-slate-200">{{ $item->desc_item }}</td>
                        <td class="py-3 px-4 text-slate-300">{{ $item->brand ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-300">{{ $item->unit }}</td>
                        <td class="py-3 px-4 text-slate-300 text-right">{{ $item->on_hand ?? 0 }}</td>
                        <td class="py-3 px-4 text-slate-300 text-right">{{ $item->reorder ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-300 text-right">₱{{ number_format($item->unit_cost, 2) }}</td>
                        <td class="py-3 px-4 text-slate-300">{{ $item->category->name_item_category ?? '-' }}</td>
                        <td class="py-3 px-4">
                            <a href="{{ route('items.edit', $item->id) }}" class="text-indigo-400 hover:text-indigo-300 mr-3">Edit</a>
                            <form method="POST" action="{{ route('items.destroy', $item->id) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('Delete this item?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-8 text-center text-slate-500">No items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-center">
        <x-table-summary :paginator="$items" />{{ $items->links() }}
    </div>
</div>
@endsection

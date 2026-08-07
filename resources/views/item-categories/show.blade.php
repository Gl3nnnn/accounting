@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">{{ $category->name_item_category }}</h1>
            <p class="text-slate-400">{{ $category->desc_item_category }}</p>
        </div>
        <a href="{{ route('item-categories.edit', $category) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Edit</a>
    </div>

    <section class="rounded-xl border border-slate-800 bg-slate-950/60 p-5">
        <h2 class="mb-3 text-lg font-semibold text-slate-100">Items</h2>
        <div class="divide-y divide-slate-800">
            @forelse($category->items as $item)
                <div class="flex items-center justify-between py-3 text-sm">
                    <div>
                        <span class="font-semibold text-indigo-200">{{ $item->code_item }}</span>
                        <div class="text-slate-400">{{ $item->desc_item }}</div>
                    </div>
                    <span class="text-slate-500">{{ $item->unit }}</span>
                </div>
            @empty
                <div class="py-6 text-center text-sm text-slate-500">No items assigned to this category.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection

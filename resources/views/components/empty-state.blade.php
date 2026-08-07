@props(['title' => 'No records found', 'message' => 'Try adjusting your filters or create a new item to get started.', 'icon' => '•'])

<div class="flex flex-col items-center justify-center rounded-[1.5rem] border border-dashed border-sky-200 bg-sky-50/60 px-6 py-12 text-center">
    <div class="mb-4 grid h-14 w-14 place-items-center rounded-2xl bg-white text-xl font-black text-sky-950 shadow-sm">
        {{ $icon }}
    </div>
    <h3 class="text-lg font-black tracking-tight text-sky-950">{{ $title }}</h3>
    <p class="mt-2 max-w-md text-sm leading-6 text-slate-600">{{ $message }}</p>
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>

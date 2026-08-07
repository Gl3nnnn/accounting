@props(['action' => null, 'searchName' => 'search_text', 'searchValue' => null, 'placeholder' => 'Search...', 'showClear' => true])

<div class="rounded-lg border border-sky-100 bg-white/90 p-4 shadow-sm shadow-sky-950/[0.04]">
    <form method="GET" action="{{ $action ?? request()->url() }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search</label>
            <input
                type="text"
                name="{{ $searchName }}"
                value="{{ $searchValue ?? request($searchName) }}"
                placeholder="{{ $placeholder }}"
                class="w-full rounded-lg border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none transition focus:border-sky-400 focus:ring-2 focus:ring-sky-300/70"
            >
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{ $slot }}
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">
                Search
            </button>
            @if ($showClear && request()->filled($searchName))
                <a href="{{ $action ?? request()->url() }}" class="inline-flex items-center justify-center rounded-lg border border-sky-200 bg-white px-4 py-2.5 text-sm font-extrabold text-sky-900 transition hover:bg-sky-50">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

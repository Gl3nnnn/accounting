@props(['items' => []])

<nav aria-label="Breadcrumb" class="mb-6">
    <ol class="flex items-center gap-1.5 text-sm">
        {{-- Home icon --}}
        <li>
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1 rounded-lg px-2 py-1 font-semibold text-sky-600 transition hover:bg-sky-50 hover:text-sky-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 12 2-2m0 0 7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11 2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6"/></svg>
            </a>
        </li>

        @foreach($items as $item)
            {{-- Chevron separator --}}
            <li class="text-slate-300" aria-hidden="true">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
            </li>

            @if($loop->last)
                {{-- Current page (not clickable) --}}
                <li aria-current="page">
                    <span class="rounded-lg px-2 py-1 font-bold text-sky-950">{{ $item['label'] }}</span>
                </li>
            @else
                {{-- Ancestor page (clickable) --}}
                <li>
                    <a href="{{ $item['href'] ?? '#' }}" class="rounded-lg px-2 py-1 font-semibold text-sky-600 transition hover:bg-sky-50 hover:text-sky-800">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endif
        @endforeach
    </ol>
</nav>

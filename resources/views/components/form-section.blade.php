@props(['title' => null, 'description' => null, 'actions' => null])

<section class="rounded-[1.5rem] border border-sky-100 bg-white/90 p-5 shadow-sm shadow-sky-950/[0.04] sm:p-6">
    @if ($title || $description)
        <div class="mb-5 border-b border-sky-100/80 pb-4">
            @if ($title)
                <h2 class="text-lg font-black tracking-tight text-sky-950">{{ $title }}</h2>
            @endif
            @if ($description)
                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="space-y-4">
        {{ $slot }}
    </div>

    @if ($actions)
        <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-sky-100/80 pt-4">{{ $actions }}</div>
    @endif
</section>

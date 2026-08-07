@props(['title', 'description' => null, 'actions' => null, 'breadcrumbs' => [], 'eyebrow' => null])

<div class="space-y-4">
    @if (!empty($breadcrumbs))
        <x-breadcrumbs :items="$breadcrumbs" />
    @endif

    <div class="flex flex-col gap-4 rounded-lg border border-sky-100 bg-white/90 p-5 shadow-sm shadow-sky-950/[0.04] sm:flex-row sm:items-end sm:justify-between">
        <div class="space-y-1.5">
            @if ($eyebrow)
                <p class="text-[11px] font-extrabold uppercase tracking-[0.24em] text-sky-700">{{ $eyebrow }}</p>
            @endif
            <h1 class="text-2xl font-black tracking-tight text-sky-950 sm:text-3xl">{{ $title }}</h1>
            @if ($description)
                <p class="max-w-2xl text-sm leading-6 text-slate-600">{{ $description }}</p>
            @endif
        </div>

        @if ($actions || $slot->isNotEmpty())
            <div class="page-header-actions flex flex-wrap items-center gap-2">
                @if ($actions)
                    {{ $actions }}
                @endif
                {{ $slot }}
            </div>
        @endif
    </div>
</div>

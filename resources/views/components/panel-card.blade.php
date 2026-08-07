@props(['title' => null, 'description' => null, 'padding' => 'p-5', 'class' => ''])

<section class="rounded-lg border border-sky-100 bg-white/90 shadow-sm shadow-sky-950/[0.04] {{ $class }}">
    @if ($title || $description)
        <div class="{{ $padding }} border-b border-sky-100/80">
            @if ($title)
                <h2 class="text-lg font-black tracking-tight text-sky-950">{{ $title }}</h2>
            @endif
            @if ($description)
                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</section>

@auth
<div id="search-palette" class="fixed inset-0 z-[2000] hidden items-start justify-center px-4 pt-[12vh]" role="dialog" aria-modal="true" aria-label="Search">
    <div class="absolute inset-0 bg-sky-950/50 backdrop-blur-sm" data-sp-close></div>
    <div class="relative w-full max-w-xl overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-2xl shadow-sky-950/30 ring-1 ring-white/40">
        <div class="flex items-center gap-3 border-b border-sky-100 px-4 py-3">
            <i data-lucide="search" class="h-5 w-5 shrink-0 stroke-[2] text-sky-600"></i>
            <input type="text" class="sp-input w-full border-none bg-transparent text-base font-semibold text-sky-950 outline-none placeholder:text-slate-400" placeholder="Search modules, reports, setup..." autocomplete="off" spellcheck="false" />
            <span class="sp-status shrink-0 rounded-md bg-sky-50 px-2 py-1 text-[11px] font-bold text-sky-700 ring-1 ring-sky-100"></span>
        </div>
        <div class="sp-list max-h-[50vh] overflow-y-auto p-2"></div>
        <div class="flex items-center gap-4 border-t border-sky-100 bg-sky-50/60 px-4 py-2 text-[11px] font-semibold text-slate-500">
            <span class="flex items-center gap-1.5">
                <kbd class="rounded border border-sky-200 bg-white px-1.5 py-0.5 text-[10px] font-bold text-slate-600">Ctrl</kbd>
                <kbd class="rounded border border-sky-200 bg-white px-1.5 py-0.5 text-[10px] font-bold text-slate-600">K</kbd>
                to open
            </span>
            <span class="flex items-center gap-1.5"><kbd class="rounded border border-sky-200 bg-white px-1.5 py-0.5 text-[10px] font-bold text-slate-600">Enter</kbd> open</span>
            <span class="flex items-center gap-1.5"><kbd class="rounded border border-sky-200 bg-white px-1.5 py-0.5 text-[10px] font-bold text-slate-600">Esc</kbd> close</span>
        </div>
    </div>
</div>

<script src="{{ asset('js/search-palette.js') }}?v=20260805-3" defer></script>
@endauth

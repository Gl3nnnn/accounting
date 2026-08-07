@extends('layouts.default')

@section('content')
<div class="space-y-6">
    @unless(request()->boolean('modal'))
        <x-page-header title="Create Journal Entry" description="Record and manage journal transactions." :breadcrumbs="[['label' => 'Journals', 'href' => '/journal-h'], ['label' => 'Create', 'href' => '#']]">
            <a href="/journal-h" class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">← Back</a>
        </x-page-header>
    @endunless

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3">
            <div class="text-sm font-extrabold text-rose-800">Please fix the following:</div>
            <div class="mt-2 space-y-1 text-sm font-semibold text-rose-700">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="/journal-h" class="space-y-6">
        @csrf
        <x-form-section title="Journal entry details" description="Journal voucher header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">JV No</label>
                    <input name="jv_no" value="{{ old('jv_no') }}" maxlength="20" placeholder="Auto-generated if empty" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                    <p class="mt-1 text-xs font-semibold text-slate-400">Format: JV-YYYYMM-XXXX (e.g., JV-202608-0001) or leave empty to auto-generate</p>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Trans Date</label>
                    <input type="date" name="trans_date" value="{{ old('trans_date') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
            </div>
            <div class="mt-4">
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                <textarea name="remarks" rows="4" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('remarks') }}</textarea>
            </div>
        </x-form-section>

        <div class="flex flex-wrap items-center gap-3">
            <a href="/journal-h" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Cancel</a>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save</button>
        </div>
    </form>
</div>
@endsection

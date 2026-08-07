@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Journal Entry: {{ $journal->jv_no }}"
        description="Review the journal header and its debit/credit lines."
    />

    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <x-panel-card title="Journal details" description="Header information for this journal entry.">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">JV No</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $journal->jv_no }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Trans Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $journal->trans_date ? \Carbon\Carbon::parse($journal->trans_date)->format('M d, Y') : '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                    <dd class="mt-1">
                        <x-status-badge :tone="($journal->is_posted ?? 'N') === 'Y' ? 'emerald' : 'slate'" :value="($journal->is_posted ?? 'N') === 'Y' ? 'Posted' : 'Unposted'" />
                    </dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Last Update</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $journal->last_update ? \Carbon\Carbon::parse($journal->last_update)->setTimezone('Asia/Manila')->format('m/d/Y H:i') : '-' }}</dd>
                </div>
                @if(!empty($journal->remarks))
                    <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4 sm:col-span-2">
                        <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $journal->remarks }}</dd>
                    </div>
                @endif
            </dl>
        </x-panel-card>

        <x-panel-card title="Audit trail" description="Who last touched this journal entry.">
            <dl class="space-y-3">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Created By</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $journal->updater?->login_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Posted</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ ($journal->is_posted ?? 'N') === 'Y' ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>
        </x-panel-card>
    </div>

    <x-panel-card title="Journal Lines" description="Debit and credit entries for this journal.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Debit Account</th>
                        <th class="px-4 py-3 text-right">Debit</th>
                        <th class="px-4 py-3">Credit Account</th>
                        <th class="px-4 py-3 text-right">Credit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($journal->details as $i => $detail)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3">{{ $i + 1 }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->debGlAccount->code_gl_account ?? '-' }} - {{ $detail->debGlAccount->title_gl_account ?? '' }}</td>
                            <td class="px-4 py-3 text-right">₱{{ number_format((float)($detail->deb_amount ?? 0), 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->credGlAccount->code_gl_account ?? '-' }} - {{ $detail->credGlAccount->title_gl_account ?? '' }}</td>
                            <td class="px-4 py-3 text-right">₱{{ number_format((float)($detail->cred_amount ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-600">No journal lines found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>
</div>
@endsection

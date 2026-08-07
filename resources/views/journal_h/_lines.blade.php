<div class="overflow-x-auto">
    <table id="journal-lines-table" class="w-full border-collapse">
        <thead class="bg-sky-50">
            <tr class="text-left text-sm font-extrabold text-sky-700">
                <th class="px-5 py-3">#</th>
                <th class="px-5 py-3">Debit Account</th>
                <th class="px-5 py-3 text-right">Debit</th>
                <th class="px-5 py-3">Credit Account</th>
                <th class="px-5 py-3 text-right">Credit</th>
                <th class="px-5 py-3">Action</th>
            </tr>
        </thead>
        <tbody class="text-sm font-semibold text-slate-900">
            @forelse($journal->details ?? [] as $i => $detail)
                <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                    <td class="px-5 py-3">{{ $i + 1 }}</td>
                    <td class="px-5 py-3">{{ $detail->debGlAccount->code_gl_account ?? '-' }} - {{ $detail->debGlAccount->title_gl_account ?? '' }}</td>
                    <td class="px-5 py-3 text-right">₱{{ number_format($detail->deb_amount, 2) }}</td>
                    <td class="px-5 py-3">{{ $detail->credGlAccount->code_gl_account ?? '-' }} - {{ $detail->credGlAccount->title_gl_account ?? '' }}</td>
                    <td class="px-5 py-3 text-right">₱{{ number_format($detail->cred_amount, 2) }}</td>
                    <td class="px-5 py-3">
                        <form method="POST" action="/journal-d/{{ $detail->id }}" class="delete-line-form" data-confirm="Delete this journal line?">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-xl bg-rose-50 px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-200 hover:bg-rose-100">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-10 text-center text-sm font-bold text-slate-500">No journal lines yet. Add debit/credit entries above.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="overflow-x-auto">
    <table id="stock-issuance-items-table" class="min-w-full divide-y divide-sky-100">
        <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Item</th>
                <th class="px-4 py-3">Quantity</th>
                <th class="px-4 py-3 text-right">Unit Cost</th>
                <th class="px-4 py-3 text-right">Total</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
            @forelse($issuance->details as $i => $detail)
                <tr class="hover:bg-sky-50/80">
                    <td class="px-4 py-3">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->item?->desc_item ?? '-' }}</td>
                    <td class="px-4 py-3">{{ rtrim(rtrim(number_format((float)$detail->quantity, 3), '0'), '.') }}</td>
                    <td class="px-4 py-3 text-right">₱{{ number_format((float)($detail->unit_cost ?? 0), 2) }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-slate-900">₱{{ number_format((float)($detail->total_cost ?? 0), 2) }}</td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('stock-issuances.deleteItem', [$issuance->id, $detail->id]) }}" class="inline delete-item-form" data-confirm="Delete this item?">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-600">No items added yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

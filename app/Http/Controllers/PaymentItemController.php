<?php

namespace App\Http\Controllers;

use App\Models\PaymentItem;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class PaymentItemController extends Controller
{
    public function index(Request $request)
    {
        $query = PaymentItem::query();

        $searchText = $request->input('search_text');
        if (!empty($searchText)) {
            $query->where('desc_payment_item', 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'desc_payment_item' => 'desc_payment_item',
            'active' => 'active',
            'last_update' => 'last_update',
        ], 'last_update');

        $paymentItems = $query->paginate(20)->withQueryString();

        return view('payment_items.index', compact('paymentItems'));
    }

    public function create()
    {
        return view('payment_items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'desc_payment_item' => 'required|string|max:100|unique:payment_item,desc_payment_item',
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        PaymentItem::create($validated);

        return redirect('/payment-items')->with('success', 'Payment item created successfully.');
    }

    public function edit(string $id)
    {
        $paymentItem = PaymentItem::findOrFail($id);
        return view('payment_items.edit', compact('paymentItem'));
    }

    public function update(Request $request, string $id)
    {
        $paymentItem = PaymentItem::findOrFail($id);

        $validated = $request->validate([
            'desc_payment_item' => 'required|string|max:100|unique:payment_item,desc_payment_item,' . $id,
            'active' => 'nullable|in:Y,N',
        ]);

        $validated['login_id'] = $request->user()->id ?? $paymentItem->login_id;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        $paymentItem->update($validated);

        return redirect('/payment-items')->with('success', 'Payment item updated successfully.');
    }

    public function destroy(string $id)
    {
        $paymentItem = PaymentItem::findOrFail($id);
        $paymentItem->delete();

        return redirect('/payment-items')->with('success', 'Payment item deleted successfully.');
    }
}
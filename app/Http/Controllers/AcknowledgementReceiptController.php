<?php

namespace App\Http\Controllers;

use App\Models\AcknowledgementReceipt;
use App\Models\CostCenter;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class AcknowledgementReceiptController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');

        $query = AcknowledgementReceipt::with(['supplier', 'costCenter'])
            ->when($searchText, function ($query, $searchText) {
                $query->where('ack_rec_no', 'LIKE', "%{$searchText}%")
                    ->orWhere('particulars', 'LIKE', "%{$searchText}%")
                    ->orWhere('sup_si_no_ar', 'LIKE', "%{$searchText}%")
                    ->orWhere('sup_or_no_ar', 'LIKE', "%{$searchText}%")
                    ->orWhereHas('supplier', fn ($supplier) => $supplier->where('company', 'LIKE', "%{$searchText}%"));
            });

        SortsIndex::apply($query, $request, [
            'ack_rec_no' => 'ack_rec_no',
            'date_ack_rec' => 'date_ack_rec',
            'supplier' => fn ($q, $dir) => $q->orderBy(Supplier::select('company')->whereColumn('supplier.id', 'ack_rec.supplier_id'), $dir),
            'vatable' => 'vatable_amt',
            'input_vat' => 'input_vat',
        ], 'date_ack_rec');

        $receipts = $query->paginate(20)->withQueryString();

        return view('acknowledgement-receipts.index', compact('receipts'));
    }

    public function create()
    {
        return view('acknowledgement-receipts.create', $this->formData(new AcknowledgementReceipt()));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        // Auto-generate ack_rec_no if not provided
        if (empty($validated['ack_rec_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastReceipt = AcknowledgementReceipt::where('ack_rec_no', 'LIKE', 'AR-' . $year . $month . '-%')
                ->orderByDesc('ack_rec_no')
                ->first();

            if ($lastReceipt) {
                $lastNumber = intval(substr($lastReceipt->ack_rec_no, -4));
                $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '0001';
            }

            $validated['ack_rec_no'] = 'AR-' . $year . $month . '-' . $newNumber;
        }

        AcknowledgementReceipt::create($validated);

        return redirect()->route('acknowledgement-receipts.index')->with('success', 'Acknowledgement receipt created successfully.');
    }

    public function show(AcknowledgementReceipt $acknowledgementReceipt)
    {
        $acknowledgementReceipt->load(['supplier', 'costCenter']);

        return view('acknowledgement-receipts.show', ['receipt' => $acknowledgementReceipt]);
    }

    public function edit(AcknowledgementReceipt $acknowledgementReceipt)
    {
        return view('acknowledgement-receipts.edit', $this->formData($acknowledgementReceipt));
    }

    public function update(Request $request, AcknowledgementReceipt $acknowledgementReceipt)
    {
        $acknowledgementReceipt->update($this->validated($request));

        return redirect()->route('acknowledgement-receipts.index')->with('success', 'Acknowledgement receipt updated successfully.');
    }

    public function destroy(AcknowledgementReceipt $acknowledgementReceipt)
    {
        $acknowledgementReceipt->delete();

        return redirect()->route('acknowledgement-receipts.index')->with('success', 'Acknowledgement receipt deleted successfully.');
    }

    private function formData(AcknowledgementReceipt $receipt): array
    {
        return [
            'receipt' => $receipt,
            // TEMP: load all columns to verify supplier query/column names
            'suppliers' => Supplier::query()->orderBy('company')->get(['id', 'company']),
            'costCenters' => CostCenter::orderBy('code_cost_center')->get(['id', 'code_cost_center', 'name_cost_center']),
        ];
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'ack_rec_no' => 'nullable|string|max:50',
            'date_ack_rec' => 'required|date',
            'particulars' => 'nullable|string',
            'vat_amt' => 'nullable|numeric|min:0',
            'non_vat_amt' => 'nullable|numeric|min:0',
            'vatable_amt' => 'nullable|numeric|min:0',
            'input_vat' => 'nullable|numeric|min:0',
            'cost_center_id' => 'nullable|uuid|exists:cost_center,id',
            'supplier_id' => 'nullable|uuid|exists:supplier,id',
            'sup_si_no_ar' => 'nullable|string|max:100',
            'sup_or_no_ar' => 'nullable|string|max:100',
        ]);

        // sqlite/legacy schema requires NOT NULL for some audit fields
        $userId = $request->user()?->id;

        $validated['prepared_by_id'] = $userId ?? $validated['prepared_by_id'] ?? null;
        $validated['received_by_id'] = $userId ?? $validated['received_by_id'] ?? null;
        $validated['noted_by_id'] = $userId ?? $validated['noted_by_id'] ?? null;

        return $validated;
    }
}

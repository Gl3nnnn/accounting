<?php

namespace App\Http\Controllers;

use App\Models\JournalH;
use App\Models\GlAccount;
use App\Services\PostingService;
use Illuminate\Http\Request;
use App\Support\SortsIndex;
use Illuminate\Support\Facades\DB;

class JournalHController extends Controller
{
    protected $postingService;

    public function __construct(PostingService $postingService)
    {
        $this->postingService = $postingService;
    }
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');
        $field = $request->input('field', 'jv_no');

        // Legacy allowed arbitrary fields; we restrict to known columns.
        $allowedFields = [
            'jv_no',
            'trans_date',
            'remarks',
            'last_update',
        ];
        if (!in_array($field, $allowedFields, true)) {
            $field = 'jv_no';
        }

        $query = JournalH::query();
if ($searchText !== null && $searchText !== '') {
            $query->where($field, 'LIKE', '%' . $searchText . '%');
        } else {
            // Exclude system-generated rows but keep those with NULL/empty remarks.
            $query->where(function ($q) {
                $q->where('remarks', 'NOT LIKE', 'System generated%')
                    ->orWhereNull('remarks')
                    ->orWhere('remarks', '');
            });
        }

        SortsIndex::apply($query, $request, [
            'jv_no' => 'jv_no',
            'trans_date' => 'trans_date',
            'remarks' => 'remarks',
            'last_update' => 'last_update',
        ], 'last_update');

        $rows = $query->paginate(20)->withQueryString();

        return view('journal_h.index', ['journals' => $rows]);
    }

    public function create()
    {
        return view('journal_h.create');
    }

    public function edit(string $id)
    {
        // Manual find to handle string IDs
        $journal = JournalH::with('details')->where('id', $id)->firstOrFail();
        $glAccounts = GlAccount::orderBy('code_gl_account')->get();
        return view('journal_h.edit', ['journal' => $journal, 'glAccounts' => $glAccounts]);
    }

    public function details(string $id)
    {
        $journal = JournalH::with('details.debGlAccount', 'details.credGlAccount', 'updater')
            ->where('id', $id)
            ->firstOrFail();

        return view('journal_h.details', ['journal' => $journal]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jv_no' => 'nullable|string|max:20',
            'trans_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        // jv_no is NOT NULL in the database; auto-generate when not provided.
        if (empty($validated['jv_no'])) {
            $year = date('Y');
            $month = date('m');
            $lastJournal = JournalH::where('jv_no', 'LIKE', 'JV-' . $year . $month . '-%')
                ->orderByDesc('jv_no')
                ->first();

            $lastNumber = $lastJournal ? intval(substr($lastJournal->jv_no, -4)) : 0;
            $validated['jv_no'] = 'JV-' . $year . $month . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        }

        $journal = JournalH::create([
            'jv_no' => $validated['jv_no'],
            'trans_date' => $validated['trans_date'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'login_id' => $request->user()->id ?? null,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        return redirect('/journal-h')->with('success', 'Record saved.');
    }

    public function update(Request $request, string $id)
    {
        $journal = JournalH::findOrFail($id);

        $validated = $request->validate([
            'jv_no' => 'nullable|string|max:20',
            'trans_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        $journal->fill([
            'jv_no' => $validated['jv_no'] ?? $journal->jv_no,
            'trans_date' => $validated['trans_date'] ?? $journal->trans_date,
            'remarks' => $validated['remarks'] ?? $journal->remarks,
            'login_id' => $request->user()->id ?? $journal->login_id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $journal->save();

        return redirect('/journal-h')->with('success', 'Record updated.');
    }

    public function destroy(Request $request, string $id)
    {
        $journal = JournalH::where('id', $id)->firstOrFail();

        // Posted journals must be unposted first; deleting them would leave
        // orphaned ledger rows and silently corrupt the general ledger.
        if ($journal->is_posted === 'Y') {
            return redirect('/journal-h')->with('error', 'Cannot delete a posted journal. Unpost it first.');
        }

        // Legacy uses generic delete_data(journal_h,id), which deletes header only.
        // But GlAccountController cascade deletion expects that journal_d/journal_h are cleaned.
        // We'll delete journal_d first.
        DB::transaction(function () use ($id) {
            DB::table('journal_d')->where('journal_h_id', (string)$id)->delete();
            DB::table('journal_h')->where('id', $id)->delete();
        });

        return redirect('/journal-h')->with('success', 'Record deleted.');
    }

    /**
     * Post a journal voucher to the General Ledger
     */
    public function post(Request $request, string $id)
    {
        $result = $this->postingService->postJournal((string)$id);

        if ($result['success']) {
            return redirect('/journal-h')->with('success', $result['message']);
        }

        return redirect('/journal-h')->with('error', $result['message']);
    }

    /**
     * Unpost a journal voucher from the General Ledger
     */
    public function unpost(Request $request, string $id)
    {
        $result = $this->postingService->unpostJournal((string)$id);

        if ($result['success']) {
            return redirect('/journal-h')->with('success', $result['message']);
        }

        return redirect('/journal-h')->with('error', $result['message']);
    }
}


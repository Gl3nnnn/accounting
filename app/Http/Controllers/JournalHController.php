<?php

namespace App\Http\Controllers;

use App\Models\JournalH;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalHController extends Controller
{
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
            $query->where('remarks', 'NOT LIKE', 'System generated%')
                ->orderByDesc('last_update');
        }

        $rows = $query->limit(100)->get();

        return view('journal_h.index', ['journals' => $rows]);
    }

    public function create()
    {
        return view('journal_h.create');
    }

    public function edit(int $id)
    {
        $journal = JournalH::findOrFail($id);
        return view('journal_h.edit', ['journal' => $journal]);
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $journal = JournalH::create([
            'jv_no' => $data['jv_no'] ?? null,
            'trans_date' => $data['trans_date'] ?? null,
            'remarks' => $data['remarks'] ?? null,
            'login_id' => $data['login_id'] ?? null,
            'last_update' => now(),
        ]);

        return redirect('/journal-h')->with('success', 'Record saved.');
    }

    public function update(Request $request, int $id)
    {
        $journal = JournalH::findOrFail($id);
        $data = $request->all();

        $journal->fill([
            'jv_no' => $data['jv_no'] ?? $journal->jv_no,
            'trans_date' => $data['trans_date'] ?? $journal->trans_date,
            'remarks' => $data['remarks'] ?? $journal->remarks,
            'login_id' => $data['login_id'] ?? $journal->login_id,
            'last_update' => now(),
        ]);

        $journal->save();

        return redirect('/journal-h')->with('success', 'Record updated.');
    }

    public function destroy(Request $request, int $id)
    {
        // Legacy uses generic delete_data(journal_h,id), which deletes header only.
        // But GlAccountController cascade deletion expects that journal_d/journal_h are cleaned.
        // We'll delete journal_d first.
        DB::transaction(function () use ($id) {
            DB::table('journal_d')->where('journal_h_id', (string)$id)->delete();
            DB::table('journal_h')->where('id', $id)->delete();
        });

        return redirect('/journal-h')->with('success', 'Record deleted.');
    }
}


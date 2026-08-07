<?php

namespace App\Http\Controllers;

use App\Models\BankRecon;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class BankReconController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');
        $field = $request->input('field', 'id');

        $query = BankRecon::query();

        if ($searchText !== null && $searchText !== '') {
            // Keep it minimal/safe.
            if ($field === 'bank_account_id') {
                $query->where('bank_account_id', 'LIKE', '%' . $searchText . '%');
            }
        }

        SortsIndex::apply($query, $request, [
            'date_stmnt' => 'date_stmnt',
            'bank_account_id' => 'bank_account_id',
            'balance_beg' => 'balance_beg',
            'balance_end' => 'balance_end',
            'last_update' => 'last_update',
        ], 'last_update');

        $rows = $query->paginate(15)->withQueryString();
        return view('bank_recon.index', ['recons' => $rows]);
    }

    public function create()
    {
        return view('bank_recon.create');
    }

    public function editRedirect()
    {
        return redirect('/bank-recon');
    }

    public function edit(string $id)
    {
        $recon = BankRecon::findOrFail($id);
        return view('bank_recon.edit', ['recon' => $recon]);
    }

    public function store(Request $request)
    {
        $recon = BankRecon::create([
            'date_stmnt' => $request->input('date_stmnt'),
            'bank_account_id' => $request->input('bank_account_id'),
            'date_begin' => $request->input('date_begin'),
            'balance_beg' => $request->input('balance_beg'),
            'balance_end' => $request->input('balance_end'),
            'service_charge' => $request->input('service_charge'),
            'service_gl_account_id' => $request->input('service_gl_account_id'),
            'interest_earned' => $request->input('interest_earned'),
            'interest_gl_account_id' => $request->input('interest_gl_account_id'),
            'login_id' => $request->input('login_id'),
            'last_update' => now(),
        ]);

        return redirect('/bank-recon')->with('success', 'Record saved.');
    }

    public function update(Request $request, string $id)
    {
        $recon = BankRecon::findOrFail($id);
        $recon->fill([
            'date_stmnt' => $request->input('date_stmnt'),
            'bank_account_id' => $request->input('bank_account_id'),
            'date_begin' => $request->input('date_begin'),
            'balance_beg' => $request->input('balance_beg'),
            'balance_end' => $request->input('balance_end'),
            'service_charge' => $request->input('service_charge'),
            'service_gl_account_id' => $request->input('service_gl_account_id'),
            'interest_earned' => $request->input('interest_earned'),
            'interest_gl_account_id' => $request->input('interest_gl_account_id'),
            'login_id' => $request->input('login_id'),
            'last_update' => now(),
        ]);
        $recon->save();

        return redirect('/bank-recon')->with('success', 'Record updated.');
    }

    public function destroy(string $id)
    {
        $recon = BankRecon::findOrFail($id);
        $recon->delete();
        return redirect('/bank-recon')->with('success', 'Record deleted.');
    }
}


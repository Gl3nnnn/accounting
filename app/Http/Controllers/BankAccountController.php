<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use App\Support\SortsIndex;
use Illuminate\Support\Facades\DB;

class BankAccountController extends Controller
{
    public function index(Request $request)
    {
        // Minimal index with optional search.
        $searchText = $request->input('search_text');
        $field = $request->input('field', 'bank_acct_no');

        $allowedFields = ['bank_acct_no', 'bank_acct_name', 'name_bank', 'bank_address'];
        if (!in_array($field, $allowedFields, true)) {
            $field = 'bank_acct_no';
        }

        $query = BankAccount::query();
        if ($searchText !== null && $searchText !== '') {
            $query->where($field, 'LIKE', '%' . $searchText . '%');
        }

        SortsIndex::apply($query, $request, [
            'bank_acct_no' => 'bank_acct_no',
            'bank_acct_name' => 'bank_acct_name',
            'name_bank' => 'name_bank',
            'bank_address' => 'bank_address',
            'last_update' => 'last_update',
        ], 'last_update');

        $rows = $query->paginate(15)->withQueryString();

        return view('bank_accounts.index', ['accounts' => $rows]);
    }

    public function create()
    {
        return view('bank_accounts.create');
    }

    public function details(string $id)
    {
        $account = BankAccount::findOrFail($id);
        return view('bank_accounts.details', ['account' => $account]);
    }

    public function edit(string $id)
    {
        $account = BankAccount::findOrFail($id);
        return view('bank_accounts.edit', ['account' => $account]);
    }


    public function store(Request $request)
    {
        $data = $request->all();

        // Legacy behavior: block if Cash GL account not set up.
        // In this incremental port, gl_accounts_setup table may not exist yet.
        // We'll attempt the legacy check only if the table exists.
        if (DB::getSchemaBuilder()->hasTable('gl_accounts_setup')) {
            // If needed, implement the exact legacy cash subaccount auto-creation later.
        }

        $account = BankAccount::create([
            'bank_acct_no' => $data['bank_acct_no'] ?? null,
            'bank_acct_name' => $data['bank_acct_name'] ?? null,
            'gl_account_id' => $data['gl_account_id'] ?? null,
            'name_bank' => $data['name_bank'] ?? null,
            'bank_address' => $data['bank_address'] ?? null,
            'login_id' => $data['login_id'] ?? null,
            'last_update' => now(),
        ]);

        return redirect('/bank-accounts')->with('success', 'Record saved.');
    }

    public function update(Request $request, string $id)
    {
        $account = BankAccount::findOrFail($id);
        $data = $request->all();

        $account->fill([
            'bank_acct_no' => $data['bank_acct_no'] ?? $account->bank_acct_no,
            'bank_acct_name' => $data['bank_acct_name'] ?? $account->bank_acct_name,
            'gl_account_id' => $data['gl_account_id'] ?? $account->gl_account_id,
            'name_bank' => $data['name_bank'] ?? $account->name_bank,
            'bank_address' => $data['bank_address'] ?? $account->bank_address,
            'login_id' => $data['login_id'] ?? $account->login_id,
            'last_update' => now(),
        ]);

        $account->save();

        return redirect('/bank-accounts')->with('success', 'Record updated.');
    }

    public function destroy(Request $request, string $id)
    {
        $account = BankAccount::findOrFail($id);

        // Legacy delete restriction:
        // block if journal_d references this bank account's GL account.
        $glId = (string)($account->gl_account_id ?? '');
        $blocked = $glId !== '' && DB::table('journal_d')
            ->where(function ($q) use ($glId) {
                $q->where('deb_gl_account_id', $glId)
                  ->orWhere('cred_gl_account_id', $glId);
            })
            ->exists();

        if ($blocked) {
            return back()->withErrors(['delete' => 'A related record exists in the Journal Entries. This record cannot be deleted.']);
        }

        // Minimal delete (legacy also deletes gl_account and then child deletion logs).
        // In this incremental port we delete only bank_account for now.
        $account->delete();

        return redirect('/bank-accounts')->with('success', 'Record deleted.');
    }
}


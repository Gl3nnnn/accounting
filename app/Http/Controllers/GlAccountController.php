<?php

namespace App\Http\Controllers;

use App\Models\GlAccount;
use Illuminate\Database\Query\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GlAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = GlAccount::query();


        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_gl_account');

        if ($searchText !== null && $searchText !== '') {
            // Legacy allows field selection; in Laravel we must restrict to known columns.
            $allowedFields = [
                'code_gl_account',
                'title_gl_account',
                'gl_account_type',
                'currency',
                'notes',
                'parent_gl_account_id',
                'dep_gl_account_id',
                'contra_gl_account_id',
            ];

            if (!in_array($field, $allowedFields, true)) {
                $field = 'code_gl_account';
            }

            $query->where($field, 'LIKE', '%' . $searchText . '%');
        }

        $rows = $query->orderBy('code_gl_account')->get();

        return view('gl_accounts.index', [
            'accounts' => $rows,
        ]);
    }

    public function create()
    {
        return view('gl_accounts.create');
    }

    public function edit(int $id)
    {
        $account = GlAccount::findOrFail($id);
        return view('gl_accounts.edit', ['account' => $account]);
    }

    public function store(Request $request)
    {
        $data = $request->all();


        $account = GlAccount::create([
            'code_gl_account' => $data['code_gl_account'] ?? null,
            'title_gl_account' => $data['title_gl_account'] ?? null,
            'gl_account_type' => $data['gl_account_type'] ?? null,
            'parent_gl_account_id' => $data['parent_gl_account_id'] ?? null,
            'dep_gl_account_id' => $data['dep_gl_account_id'] ?? null,
            'contra_gl_account_id' => $data['contra_gl_account_id'] ?? null,
            'notes' => $data['notes'] ?? null,
            'currency' => $data['currency'] ?? null,
            'login_id' => $data['login_id'] ?? null,
        ]);

        return redirect('/gl-accounts')->with('success', 'Record saved.');
    }

    public function update(Request $request, int $id)
    {
        $account = GlAccount::findOrFail($id);
        $data = $request->all();

        $account->fill([
            'code_gl_account' => $data['code_gl_account'] ?? $account->code_gl_account,
            'title_gl_account' => $data['title_gl_account'] ?? $account->title_gl_account,
            'gl_account_type' => $data['gl_account_type'] ?? $account->gl_account_type,
            'parent_gl_account_id' => $data['parent_gl_account_id'] ?? $account->parent_gl_account_id,
            'dep_gl_account_id' => $data['dep_gl_account_id'] ?? $account->dep_gl_account_id,
            'contra_gl_account_id' => $data['contra_gl_account_id'] ?? $account->contra_gl_account_id,
            'notes' => $data['notes'] ?? $account->notes,
            'currency' => $data['currency'] ?? $account->currency,
            'login_id' => $data['login_id'] ?? $account->login_id,
        ]);

        $account->save();

        return redirect('/gl-accounts')->with('success', 'Record updated.');
    }

    public function destroy(Request $request, int $id)
    {
        $account = GlAccount::findOrFail($id);

        // Legacy delete restrictions + cascade
        // 1) Related accounts exist (parent/dep/contra) => block
        $relatedCnt = GlAccount::query()
            ->where('parent_gl_account_id', (string)$account->id)
            ->orWhere('dep_gl_account_id', (string)$account->id)
            ->orWhere('contra_gl_account_id', (string)$account->id)
            ->count();

        if ($relatedCnt > 0) {
            return back()->withErrors(['delete' => 'A related account exists for this account. This record cannot be deleted.']);
        }

        // 2) Referenced in journal_d => block
        $blocked = DB::table('journal_d')
            ->where('deb_gl_account_id', (string)$account->id)
            ->orWhere('cred_gl_account_id', (string)$account->id)
            ->exists();

        if ($blocked) {
            return back()->withErrors(['delete' => 'A related record exists in the Journal Entries. This record cannot be deleted.']);
        }

        DB::transaction(function () use ($account) {
            // Delete journal headers + details for this account
            DB::table('journal_h')
                ->whereIn('id', function ($q) use ($account) {
                    $q->select('journal_h_id')
                        ->from('journal_d')
                        ->where('deb_gl_account_id', (string)$account->id)
                        ->orWhere('cred_gl_account_id', (string)$account->id);
                })
                ->delete();

            DB::table('journal_d')
                ->where('deb_gl_account_id', (string)$account->id)
                ->orWhere('cred_gl_account_id', (string)$account->id)
                ->delete();

            DB::table('bank_account')
                ->where('gl_account_id', (string)$account->id)
                ->delete();

            DB::table('service')
                ->where('gl_account_id', (string)$account->id)
                ->delete();

            $account->delete();
        });

        return redirect('/gl-accounts')->with('success', 'Record deleted.');
    }
}


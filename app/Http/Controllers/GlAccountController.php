<?php

namespace App\Http\Controllers;

use App\Models\GlAccount;
use Illuminate\Http\Request;
use App\Support\SortsIndex;
use Illuminate\Support\Facades\DB;
use App\Traits\ExportsCsv;

class GlAccountController extends Controller
{
    use ExportsCsv;

    /**
     * Valid GL account type codes.
     * These match the codes used throughout the application
     * (FinancialReportService, legacy data, etc.).
     */
    public const ACCOUNT_TYPES = [
        'AC'  => 'Asset - Current',
        'AL'  => 'Asset - Fixed/Long',
        'AO'  => 'Asset - Other',
        'LC'  => 'Liability - Current',
        'LL'  => 'Liability - Long',
        'EC'  => 'Equity',
        'R'   => 'Revenue',
        'X'   => 'Expense',
    ];

    /**
     * Validation rules shared by store and update.
     */
    private function rules(): array
    {
        return [
            'code_gl_account' => ['required', 'string', 'max:255'],
            'title_gl_account' => ['required', 'string', 'max:255'],
            'gl_account_type' => ['nullable', 'string', 'max:255', 'in:AC,AL,AO,LC,LL,EC,R,X,Asset,Revenue,Expense,Liability,Equity'],
            'parent_gl_account_id' => ['nullable', 'string', 'max:255'],
            'dep_gl_account_id' => ['nullable', 'string', 'max:255'],
            'contra_gl_account_id' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'currency' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function index(Request $request)
    {
        $query = GlAccount::query();

        $searchText = $request->input('search_text');
        $field = $request->input('field', 'code_gl_account');

        if ($searchText !== null && $searchText !== '') {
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

        SortsIndex::apply($query, $request, [
            'code_gl_account' => 'code_gl_account',
            'title_gl_account' => 'title_gl_account',
            'gl_account_type' => 'gl_account_type',
            'currency' => 'currency',
            'last_update' => 'last_update',
        ], 'last_update');

        $rows = $query->paginate(15)->withQueryString();

        return view('gl_accounts.index', [
            'accounts' => $rows,
        ]);
    }

    public function create()
    {
        return view('gl_accounts.create', ['accountTypes' => self::ACCOUNT_TYPES]);
    }

    public function edit(string $id)
    {
        $account = GlAccount::findOrFail($id);
        return view('gl_accounts.edit', ['account' => $account, 'accountTypes' => self::ACCOUNT_TYPES]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $validated['login_id'] = $request->user()->id ?? null;

        GlAccount::create($validated);

        return redirect('/gl-accounts')->with('success', 'Record saved.');
    }

    public function update(Request $request, string $id)
    {
        $account = GlAccount::findOrFail($id);

        $validated = $request->validate($this->rules());

        $validated['login_id'] = $request->user()->id ?? $account->login_id;

        $account->fill($validated);

        $account->save();

        return redirect('/gl-accounts')->with('success', 'Record updated.');
    }

    public function destroy(Request $request, string $id)
    {
        $account = GlAccount::findOrFail($id);

        $relatedCnt = GlAccount::query()
            ->where('parent_gl_account_id', (string)$account->id)
            ->orWhere('dep_gl_account_id', (string)$account->id)
            ->orWhere('contra_gl_account_id', (string)$account->id)
            ->count();

        if ($relatedCnt > 0) {
            return back()->withErrors(['delete' => 'A related account exists for this account. This record cannot be deleted.']);
        }

        $blocked = DB::table('journal_d')
            ->where('deb_gl_account_id', (string)$account->id)
            ->orWhere('cred_gl_account_id', (string)$account->id)
            ->exists();

        if ($blocked) {
            return back()->withErrors(['delete' => 'A related record exists in the Journal Entries. This record cannot be deleted.']);
        }

        DB::transaction(function () use ($account) {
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

    public function exportCsv()
    {
        $rows = GlAccount::orderBy('code_gl_account')->get(['code_gl_account', 'title_gl_account', 'gl_account_type', 'currency', 'notes']);
        return $this->streamCsv($rows, ['Code', 'Title', 'Type', 'Currency', 'Notes'], 'gl_accounts.csv');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\JournalD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalDController extends Controller
{
    public function upsert(Request $request)
    {
        // Legacy endpoint (journal_d.php) uses POST:
        // - id (journal_d_id)
        // - journal_h_id
        // - deb_gl_account_id, deb_amount, cred_gl_account_id, cred_amount
        $journalHId = $request->input('journal_h_id');
        $journalDId = $request->input('journal_d_id');

        $debGlAccountId = $request->input('deb_gl_account_id');
        $debAmount = $request->input('deb_amount', 0);

        $credGlAccountId = $request->input('cred_gl_account_id');
        $credAmount = $request->input('cred_amount', 0);

        if (empty($journalDId)) {
            $row = JournalD::create([
                'journal_h_id' => (string)$journalHId,
                'deb_gl_account_id' => $debGlAccountId,
                'deb_amount' => $debAmount,
                'cred_gl_account_id' => $credGlAccountId,
                'cred_amount' => $credAmount,
            ]);
        } else {
            $row = JournalD::findOrFail((int)$journalDId);
            $row->fill([
                'journal_h_id' => (string)$journalHId,
                'deb_gl_account_id' => $debGlAccountId,
                'deb_amount' => $debAmount,
                'cred_gl_account_id' => $credGlAccountId,
                'cred_amount' => $credAmount,
            ])->save();
        }

        return response()->json(['success' => true, 'id' => $row->id]);
    }

    public function destroy(Request $request, int $id)
    {
        $deleted = false;
        DB::transaction(function () use ($id, &$deleted) {
            $deleted = (DB::table('journal_d')->where('id', $id)->delete() > 0);
        });

        return response()->json(['success' => $deleted]);
    }
}


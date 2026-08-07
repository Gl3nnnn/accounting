<?php

namespace App\Http\Controllers;

use App\Models\JournalD;
use App\Models\JournalH;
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

        if (empty($debGlAccountId) && empty($credGlAccountId)) {
            $message = 'Select a debit or credit account.';
            if ($this->isAjax($request)) {
                return response()->json(['message' => $message, 'errors' => true], 422);
            }
            return redirect("/journal-h/{$journalHId}/edit")->with('error', $message);
        }

        if (empty($journalDId)) {
            JournalD::create([
                'journal_h_id' => (string)$journalHId,
                'deb_gl_account_id' => $debGlAccountId,
                'deb_amount' => $debAmount,
                'cred_gl_account_id' => $credGlAccountId,
                'cred_amount' => $credAmount,
            ]);
            $message = 'Journal line added.';
        } else {
            $row = JournalD::findOrFail($journalDId);
            $row->fill([
                'journal_h_id' => (string)$journalHId,
                'deb_gl_account_id' => $debGlAccountId,
                'deb_amount' => $debAmount,
                'cred_gl_account_id' => $credGlAccountId,
                'cred_amount' => $credAmount,
            ])->save();
            $message = 'Journal line updated.';
        }

        return $this->respond($request, $journalHId, $message);
    }

    public function destroy(Request $request, string $id)
    {
        // Get the journal_h_id before deleting
        $journalLine = DB::table('journal_d')->where('id', $id)->first();
        $journalHId = $journalLine?->journal_h_id;

        $deleted = false;
        DB::transaction(function () use ($id, &$deleted) {
            $deleted = (DB::table('journal_d')->where('id', $id)->delete() > 0);
        });

        if ($journalHId && $deleted) {
            return $this->respond($request, $journalHId, 'Journal line deleted.');
        }

        return redirect('/journal-h')->with('error', 'Journal line could not be deleted.');
    }

    protected function isAjax(Request $request): bool
    {
        return $request->ajax() || $request->wantsJson();
    }

    protected function respond(Request $request, string $journalHId, string $message)
    {
        if (!$this->isAjax($request)) {
            return redirect("/journal-h/{$journalHId}/edit")->with('success', $message);
        }

        $journal = JournalH::with('details.debGlAccount', 'details.credGlAccount')
            ->where('id', $journalHId)
            ->firstOrFail();

        return response()->json([
            'html' => view('journal_h._lines', ['journal' => $journal])->render(),
            'message' => $message,
        ]);
    }
}

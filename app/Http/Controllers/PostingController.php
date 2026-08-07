<?php

namespace App\Http\Controllers;

use App\Services\PostingService;
use Illuminate\Http\Request;

class PostingController extends Controller
{
    public function index(Request $request)
    {
        return view('posting.index');
    }

    public function post(Request $request, PostingService $service)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $results = $service->postJournalVouchers($validated['month'], $validated['year']);

        return back()->with('success', "Posted {$results['posted']} journals. " . 
            (empty($results['errors']) ? '' : 'Errors: ' . implode(', ', $results['errors'])));
    }

    public function trialBalance(Request $request, PostingService $service)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $balances = $service->generateTrialBalance($validated['month'], $validated['year']);

        return view('posting.trial_balance', [
            'balances' => $balances,
            'month' => $validated['month'],
            'year' => $validated['year'],
        ]);
    }

    public function repost(Request $request, PostingService $service)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $results = $service->repostPeriod($validated['month'], $validated['year']);

        return back()->with('success', "Reposted {$results['posted']} journals for period {$validated['month']}/{$validated['year']}.");
    }
}

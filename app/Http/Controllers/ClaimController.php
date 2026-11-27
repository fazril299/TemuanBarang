<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClaimRequest;
use App\Models\Claim;
use App\Models\Report;
use App\Services\ClaimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class ClaimController extends Controller
{
    public function __construct(private readonly ClaimService $claimService) {}

    public function myActivities(): View
    {
        $user = auth()->user();

        $myReports = Report::with(['category', 'room', 'primaryPhoto'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $myClaims = Claim::with(['report.category', 'report.primaryPhoto', 'histories.changedBy', 'itemReturn.returnedBy'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('pages.my-activities', compact('myReports', 'myClaims'));
    }

    public function store(StoreClaimRequest $request, Report $report): RedirectResponse
    {
        try {
            $this->claimService->submitClaim(
                $report,
                $request->user(),
                $request->validated(),
                $request->file('proof_photo')
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['claim' => $e->getMessage()]);
        }

        return redirect()
            ->route('my.activities')
            ->with('success', 'Bukti klaim kepemilikan berhasil dikirim dan akan segera diperiksa oleh Admin.');
    }
}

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

        // ambil laporan milik user dari Model Report.php + relasinya
        $myReports = Report::with(['category', 'room', 'primaryPhoto'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // ambil klaim milik user dari Model Claim.php + histori & bukti serah terima (ItemReturn.php)
        $myClaims = Claim::with(['report.category', 'report.primaryPhoto', 'histories.changedBy', 'itemReturn.returnedBy'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // kirim ke view resources/views/halaman/laporan-saya.blade.php
        return view('halaman.laporan-saya', compact('myReports', 'myClaims'));
    }

    public function store(StoreClaimRequest $request, Report $report): RedirectResponse
    {
        try {
            // input divalidasi dulu di StoreClaimRequest.php -> proses klaim lewat ClaimService@submitClaim
            $this->claimService->submitClaim(
                $report,
                $request->user(),
                $request->validated(),
                $request->file('proof_photo')
            );
        } catch (InvalidArgumentException $e) {
            // tangkap error aturan klaim dari ClaimService.php
            return back()->withErrors(['claim' => $e->getMessage()]);
        }

        // sukses -> arahin ke route my.activities (halaman/laporan-saya.blade.php)
        return redirect()
            ->route('my.activities')
            ->with('success', 'Bukti klaim kepemilikan berhasil dikirim dan akan segera diperiksa oleh Admin.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReturnRequest;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ItemReturn;
use App\Models\Report;
use App\Models\User;
use App\Services\ClaimService;
use App\Services\ReportService;
use App\Services\ReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class DashboardController extends Controller
{
    // suntikkan 3 service yang dipake dashboard admin: ReportService, ClaimService, ReturnService
    public function __construct(
        private readonly ReportService $reportService,
        private readonly ClaimService $claimService,
        private readonly ReturnService $returnService
    ) {}

    public function index(): View
    {
        // ambil laporan baru yang masih pending dari Model Report.php buat diverifikasi admin
        $pendingReports = Report::with(['user', 'category', 'room', 'primaryPhoto'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        // ambil semua klaim dari Model Claim.php lalu urutkan: pending -> disetujui belum diambil -> udah diambil -> ditolak
        $activeClaims = Claim::with(['report.category', 'report.primaryPhoto', 'user', 'itemReturn.returnedBy'])
            ->latest()
            ->get()
            ->sortBy(function (Claim $claim): int {
                if ($claim->status === 'pending') {
                    return 0;
                }
                if ($claim->status === 'approved' && ! $claim->itemReturn) {
                    return 1;
                }
                if ($claim->itemReturn) {
                    return 2;
                }

                return 3;
            })
            ->values();

        // ambil barang temuan published yang bisa langsung di-ACC pengambilannya via input NIS
        $readyFoundReports = Report::with(['category', 'room', 'user', 'linkedLostReport.user:id,name,nis'])
            ->where('type', 'found')
            ->where('status', 'published')
            ->latest()
            ->get();

        // ambil 5 riwayat serah terima terbaru dari Model ItemReturn.php (tabel returns)
        $recentReturns = ItemReturn::with(['claim.report', 'returnedBy', 'receivedBy'])
            ->latest('return_date')
            ->take(5)
            ->get();

        // hitung 4 angka ringkasan buat kartu atas dashboard admin
        $summary = [
            'pending_reports' => $pendingReports->count(),
            'pending_claims' => Claim::where('status', 'pending')->count(),
            'ready_handover' => Claim::where('status', 'approved')->whereDoesntHave('itemReturn')->count(),
            'unclaimed_found' => $readyFoundReports->count(),
        ];

        $categories = Category::orderBy('name')->get();

        // kirim semua datanya ke view resources/views/halaman/admin/klaim-dan-verifikasi.blade.php
        return view('halaman.admin.klaim-dan-verifikasi', compact(
            'pendingReports',
            'activeClaims',
            'readyFoundReports',
            'recentReturns',
            'summary',
            'categories'
        ));
    }

    public function verifyReport(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:published,rejected'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        // panggil ReportService@updateStatus buat ACC/tolak laporan + catat ke ReportHistory.php
        $this->reportService->updateStatus($report, $request->user(), $validated['status'], $validated['note'] ?? null);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function reviewClaim(Request $request, Claim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            // panggil ClaimService@reviewClaim buat ACC/tolak klaim + catat ke ClaimHistory.php
            $this->claimService->reviewClaim($claim, $request->user(), $validated['decision'], $validated['note'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['claim' => $e->getMessage()]);
        }

        return back()->with('success', 'Keputusan verifikasi klaim telah dicatat ke riwayat audit.');
    }

    public function recordReturn(StoreReturnRequest $request, Claim $claim): RedirectResponse
    {
        try {
            // input divalidasi StoreReturnRequest.php -> catat serah terima lewat ReturnService@recordHandover
            $this->returnService->recordHandover($claim, $request->user(), $request->validated());
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['return' => $e->getMessage()]);
        }

        return back()->with('success', 'Berita acara serah terima fisik barang berhasil disimpan.');
    }

    public function recordDirectReturn(Request $request, Report $report): RedirectResponse
    {
        // cek NIS penerima harus ada di tabel users (Model User.php)
        $validated = $request->validate([
            'receiver_nis' => ['required', 'string', 'exists:users,nis'],
            'return_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'receiver_nis.exists' => 'NIS pemilik tidak ditemukan dalam daftar akun siswa.',
        ]);

        $receiver = User::where('nis', $validated['receiver_nis'])->firstOrFail();

        try {
            // panggil ReturnService@recordDirectHandover buat bikin klaim + berita acara returns sekaligus
            $this->returnService->recordDirectHandover($report, $request->user(), $receiver, $validated);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['return' => $e->getMessage()]);
        }

        return back()->with('success', "Barang berhasil ditandai sudah diambil oleh {$receiver->name} (NIS: {$receiver->nis}).");
    }
}

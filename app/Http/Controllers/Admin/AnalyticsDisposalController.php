<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDisposalRequest;
use App\Models\Report;
use App\Services\DisposalAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class AnalyticsDisposalController extends Controller
{
    public function __construct(private readonly DisposalAnalyticsService $analyticsService) {}

    public function index(): View
    {
        // panggil DisposalAnalyticsService.php buat ambil data ranking & riwayat penyaluran
        $topCategories = $this->analyticsService->getTopLostCategories();
        $hotspotRooms = $this->analyticsService->getHotspotRooms();
        $eligibleReports = $this->analyticsService->getEligibleUnclaimedReports();
        $disposalHistory = $this->analyticsService->getDisposalHistory();

        // kirim ke view resources/views/halaman/admin/penyaluran-dan-analitik.blade.php
        return view('halaman.admin.penyaluran-dan-analitik', compact(
            'topCategories',
            'hotspotRooms',
            'eligibleReports',
            'disposalHistory'
        ));
    }

    public function storeDisposal(StoreDisposalRequest $request): RedirectResponse
    {
        // input divalidasi StoreDisposalRequest.php -> cari barangnya di Model Report.php
        $report = Report::findOrFail($request->validated('report_id'));

        try {
            // catat penyaluran lewat DisposalAnalyticsService@recordDisposal
            $this->analyticsService->recordDisposal(
                $report,
                $request->user(),
                $request->validated()
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['disposal' => $e->getMessage()]);
        }

        return back()->with('success', 'Data penyaluran/donasi/pemusnahan barang tak bertuan berhasil disimpan.');
    }
}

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
        $topCategories = $this->analyticsService->getTopLostCategories();
        $hotspotRooms = $this->analyticsService->getHotspotRooms();
        $eligibleReports = $this->analyticsService->getEligibleUnclaimedReports();
        $disposalHistory = $this->analyticsService->getDisposalHistory();

        return view('pages.admin.analytics-disposal', compact(
            'topCategories',
            'hotspotRooms',
            'eligibleReports',
            'disposalHistory'
        ));
    }

    public function storeDisposal(StoreDisposalRequest $request): RedirectResponse
    {
        $report = Report::findOrFail($request->validated('report_id'));

        try {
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

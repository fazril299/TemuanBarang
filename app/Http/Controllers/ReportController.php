<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    public function index(Request $request): View
    {
        $reports = $this->reportService->searchPublicReports(
            $request->only(['type', 'category_id', 'room_id', 'status', 'q']),
            9
        );
        $categories = Category::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();

        return view('pages.reports.index', compact('reports', 'categories', 'rooms'));
    }

    public function create(Request $request): View
    {
        $defaultType = in_array($request->query('type'), ['lost', 'found'], true)
            ? $request->query('type')
            : 'lost';

        $categories = Category::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();
        $sourceReport = $request->filled('from_report')
            ? Report::where('type', 'lost')->find($request->integer('from_report'))
            : null;

        return view('pages.reports.create', compact('defaultType', 'categories', 'rooms', 'sourceReport'));
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        $report = $this->reportService->createReport(
            $request->user(),
            $request->validated(),
            $request->file('photos', [])
        );

        $message = $report->status === 'published'
            ? 'Laporan berhasil dibuat dan langsung dipublikasikan.'
            : 'Laporan berhasil dikirim dan menunggu verifikasi Admin.';

        return redirect()->route('reports.show', $report)->with('success', $message);
    }

    public function show(Report $report): View
    {
        Gate::authorize('view', $report);

        $report->load(['category', 'room', 'user', 'linkedLostReport.user:id,name,nis', 'photos', 'histories.changedBy']);
        $smartMatches = $this->reportService->findSmartMatches($report, 3);

        // Hanya tampilkan klaim milik user yang sedang login (privasi terjaga)
        $myClaim = auth()->check()
            ? $report->claims()->with('histories.changedBy')->where('user_id', auth()->id())->latest()->first()
            : null;

        // Tampilkan identitas + NIS pengklaim & status ambil (Belum/Sudah Diambil) ke publik jika sudah disetujui Admin
        $approvedClaim = $report->claims()
            ->with(['user:id,name,nis', 'itemReturn.returnedBy:id,name'])
            ->where('status', 'approved')
            ->latest()
            ->first();

        $linkedFoundReport = $report->type === 'lost'
            ? $report->linkedFoundReports()
                ->with([
                    'user:id,name,nis',
                    'claims' => fn ($q) => $q->where('status', 'approved')->with(['user:id,name,nis', 'itemReturn.returnedBy:id,name']),
                ])
                ->whereIn('status', ['published', 'claimed', 'returned'])
                ->latest()
                ->first()
            : null;

        return view('pages.reports.show', compact('report', 'smartMatches', 'myClaim', 'approvedClaim', 'linkedFoundReport'));
    }

    public function edit(Report $report): View
    {
        Gate::authorize('update', $report);

        $categories = Category::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();

        return view('pages.reports.edit', compact('report', 'categories', 'rooms'));
    }

    public function update(UpdateReportRequest $request, Report $report): RedirectResponse
    {
        Gate::authorize('update', $report);

        $this->reportService->updateReport($report, $request->user(), $request->validated());

        return redirect()->route('reports.show', $report)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        Gate::authorize('delete', $report);

        $this->reportService->deleteReport($report);

        return redirect()->route('my.activities')->with('success', 'Laporan berhasil dihapus.');
    }
}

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
        // panggil ReportService@searchPublicReports buat filter & paginasi laporan
        $reports = $this->reportService->searchPublicReports(
            $request->only(['type', 'category_id', 'room_id', 'status', 'q']),
            9
        );
        // ambil daftar kategori & ruangan buat dropdown filter dari Model Category.php & Room.php
        $categories = Category::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();

        // lempar ke view resources/views/halaman/laporan/barang-hilang-temuan.blade.php
        return view('halaman.laporan.barang-hilang-temuan', compact('reports', 'categories', 'rooms'));
    }

    public function create(Request $request): View
    {
        // tentuin tab awal 'lost' atau 'found' dari URL ?type=
        $defaultType = in_array($request->query('type'), ['lost', 'found'], true)
            ? $request->query('type')
            : 'lost';

        $categories = Category::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();
        // kalo klik '+ Laporkan Penemuan Barang' dari detail barang hilang, ambil data asalnya dari Model Report.php
        $sourceReport = $request->filled('from_report')
            ? Report::where('type', 'lost')->find($request->integer('from_report'))
            : null;

        // lempar ke view resources/views/halaman/laporan/buat-laporan.blade.php
        return view('halaman.laporan.buat-laporan', compact('defaultType', 'categories', 'rooms', 'sourceReport'));
    }

    public function store(StoreReportRequest $request): RedirectResponse
    {
        // input divalidasi dulu di StoreReportRequest.php -> kirim ke ReportService@createReport
        $report = $this->reportService->createReport(
            $request->user(),
            $request->validated(),
            $request->file('photos', [])
        );

        $message = $report->status === 'published'
            ? 'Laporan berhasil dibuat dan langsung dipublikasikan.'
            : 'Laporan berhasil dikirim dan menunggu verifikasi Admin.';

        // arahin ke route reports.show (detail-barang.blade.php)
        return redirect()->route('reports.show', $report)->with('success', $message);
    }

    public function show(Report $report): View
    {
        // cek hak akses lihat di ReportPolicy.php@view (kalo masih pending cuma pemilik/admin yang boleh lihat)
        Gate::authorize('view', $report);

        $report->load(['category', 'room', 'user', 'linkedLostReport.user:id,name,nis', 'photos', 'histories.changedBy']);
        // panggil ReportService@findSmartMatches buat cari 3 rekomendasi barang yang mirip
        $smartMatches = $this->reportService->findSmartMatches($report, 3);

        // ambil klaim milik user yang lagi login aja dari relasi claims() di Report.php
        $myClaim = auth()->check()
            ? $report->claims()->with('histories.changedBy')->where('user_id', auth()->id())->latest()->first()
            : null;

        // kalo udah di-ACC admin, ambil nama & NIS pengklaim + bukti serah terima (itemReturn)
        $approvedClaim = $report->claims()
            ->with(['user:id,name,nis', 'itemReturn.returnedBy:id,name'])
            ->where('status', 'approved')
            ->latest()
            ->first();

        // kalo ini laporan hilang, cek apakah udah ada laporan temuan yang nyambung lewat linkedFoundReports()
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

        // lempar semua data ke view resources/views/halaman/laporan/detail-barang.blade.php
        return view('halaman.laporan.detail-barang', compact('report', 'smartMatches', 'myClaim', 'approvedClaim', 'linkedFoundReport'));
    }

    public function edit(Report $report): View
    {
        // cek izin edit di ReportPolicy.php@update
        Gate::authorize('update', $report);

        $categories = Category::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();

        // lempar ke view resources/views/halaman/laporan/edit-laporan.blade.php
        return view('halaman.laporan.edit-laporan', compact('report', 'categories', 'rooms'));
    }

    public function update(UpdateReportRequest $request, Report $report): RedirectResponse
    {
        // input divalidasi UpdateReportRequest.php + cek ReportPolicy.php@update -> simpan lewat ReportService@updateReport
        Gate::authorize('update', $report);

        $this->reportService->updateReport($report, $request->user(), $request->validated());

        return redirect()->route('reports.show', $report)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        // cek izin hapus di ReportPolicy.php@delete -> hapus laporan & fotonya lewat ReportService@deleteReport
        Gate::authorize('delete', $report);

        $this->reportService->deleteReport($report);

        // balik ke halaman Laporan Saya (routes/web.php -> my.activities)
        return redirect()->route('my.activities')->with('success', 'Laporan berhasil dihapus.');
    }
}

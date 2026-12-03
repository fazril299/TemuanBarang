<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Dependency Injection: Laravel otomatis menyuntikkan ReportService ke controller ini
    public function __construct(private readonly ReportService $reportService) {}

    public function index(Request $request): View
    {
        // panggil ReportService.php buat ambil 4 angka statistik & 6 laporan terbaru
        $stats = $this->reportService->getHomeStatistics();
        $reports = $this->reportService->searchPublicReports($request->only(['type', 'category_id', 'room_id', 'q']), 6);

        // kirim ke view resources/views/halaman/beranda.blade.php
        return view('halaman.beranda', compact('stats', 'reports'));
    }
}

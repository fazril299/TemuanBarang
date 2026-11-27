<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    public function index(Request $request): View
    {
        $stats = $this->reportService->getHomeStatistics();
        $reports = $this->reportService->searchPublicReports($request->only(['type', 'category_id', 'room_id', 'q']), 6);

        return view('pages.home', compact('stats', 'reports'));
    }
}

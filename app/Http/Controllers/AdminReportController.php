<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function revenue(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        $data = $this->reportService->getRevenueReport($dateFrom, $dateTo);

        return view('admin.reports.revenue', compact('data', 'dateFrom', 'dateTo'));
    }

    public function profitLoss(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        $data = $this->reportService->getProfitLoss($dateFrom, $dateTo);

        return view('admin.reports.profit-loss', compact('data', 'dateFrom', 'dateTo'));
    }
}

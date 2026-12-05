<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesRecapService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesReportAdminController extends Controller
{
    /**
     * Menampilkan halaman rekapan mingguan penjualan untuk Admin dan Pengelola Outlet.
     */
    public function weekly(Request $request, SalesRecapService $salesRecapService): View
    {
        $weekKey = $request->query('week');
        $report = $salesRecapService->weeklyDetail(is_string($weekKey) ? $weekKey : null);

        return view('admin.reports.weekly', compact('report'));
    }
}

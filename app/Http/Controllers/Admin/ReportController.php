<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FinancialReportService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Laporan keuangan. Filter: ?start_date=YYYY-MM-DD&end_date=YYYY-MM-DD
     * Tambahkan &export=csv untuk mengunduh transaksi pada periode tersebut.
     */
    public function index(Request $request, FinancialReportService $report): View|StreamedResponse
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'export' => ['nullable', 'in:csv'],
        ]);

        $start = Carbon::parse($request->input('start_date', now()->startOfMonth()))->startOfDay();
        $end = Carbon::parse($request->input('end_date', now()))->endOfDay();

        if ($request->input('export') === 'csv') {
            return $report->exportCsv($start, $end);
        }

        return view('admin.reports.index', [
            'start' => $start,
            'end' => $end,
            ...$report->forPeriod($start, $end),
        ]);
    }
}

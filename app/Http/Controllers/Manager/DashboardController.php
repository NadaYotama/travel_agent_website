<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\FinancialReportService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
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

        $latestBookings = Booking::query()
            ->whereBetween('created_at', [$start, $end])
            ->with(['user:id,name', 'tourPackage:id,title', 'latestPayment'])
            ->latest()
            ->limit(10)
            ->get();

        return view('manager.dashboard', [
            'start' => $start,
            'end' => $end,
            ...$report->forPeriod($start, $end),
            'latestBookings' => $latestBookings,
        ]);
    }
}

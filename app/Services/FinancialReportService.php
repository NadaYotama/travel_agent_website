<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialReportService
{
    /**
     * @return array{
     *     summary: array<string, int|float>,
     *     dailyRevenue: \Illuminate\Support\Collection,
     *     bookingsByStatus: \Illuminate\Support\Collection,
     *     topPackages: \Illuminate\Support\Collection
     * }
     */
    public function forPeriod(Carbon $start, Carbon $end): array
    {
        $verifiedPayments = fn () => Payment::query()
            ->where('status', PaymentStatus::VERIFIED->value)
            ->whereBetween('paid_at', [$start, $end]);
        $processedRefunds = fn () => Payment::query()
            ->where('refund_status', RefundStatus::PROCESSED->value)
            ->whereBetween('refund_processed_at', [$start, $end]);
        $pendingRefunds = fn () => Payment::query()
            ->where('refund_status', RefundStatus::REQUESTED->value)
            ->whereBetween('refund_requested_at', [$start, $end]);

        $grossRevenue = (float) $verifiedPayments()->sum('amount');
        $processedRefundAmount = (float) $processedRefunds()->sum('amount');
        $summary = [
            'revenue' => $grossRevenue - $processedRefundAmount,
            'gross_revenue' => $grossRevenue,
            'processed_refunds' => $processedRefundAmount,
            'pending_refunds' => (float) $pendingRefunds()->sum('amount'),
            'cancelled_bookings' => Booking::query()
                ->where('status', BookingStatus::CANCELLED->value)
                ->whereBetween('created_at', [$start, $end])
                ->count(),
            'transactions' => $verifiedPayments()->count(),
            'bookings' => Booking::query()->whereBetween('created_at', [$start, $end])->count(),
            'participants' => (int) Booking::query()
                ->whereBetween('created_at', [$start, $end])
                ->where('status', '!=', BookingStatus::CANCELLED->value)
                ->sum('total_participants'),
        ];

        $dailyGrossRevenue = $verifiedPayments()
            ->selectRaw('DATE(paid_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');
        $dailyRefunds = $processedRefunds()
            ->selectRaw('DATE(refund_processed_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');
        $dailyRevenue = $dailyGrossRevenue->keys()
            ->merge($dailyRefunds->keys())
            ->unique()
            ->sort()
            ->map(function (string $date) use ($dailyGrossRevenue, $dailyRefunds) {
                $gross = (float) ($dailyGrossRevenue->get($date)->total ?? 0);
                $refunds = (float) ($dailyRefunds->get($date)->total ?? 0);

                return (object) [
                    'date' => $date,
                    'total' => $gross,
                    'refunds' => $refunds,
                    'net' => $gross - $refunds,
                ];
            })
            ->values();

        $verifiedSalesByPackage = DB::table('payments')
            ->join('bookings', 'bookings.id', '=', 'payments.booking_id')
            ->where('payments.status', PaymentStatus::VERIFIED->value)
            ->whereBetween('payments.paid_at', [$start, $end])
            ->select('bookings.tour_package_id')
            ->selectRaw('COUNT(DISTINCT bookings.id) as total_bookings')
            ->selectRaw('SUM(payments.amount) as gross_sales')
            ->groupBy('bookings.tour_package_id');
        $processedRefundsByPackage = DB::table('payments')
            ->join('bookings', 'bookings.id', '=', 'payments.booking_id')
            ->where('payments.refund_status', RefundStatus::PROCESSED->value)
            ->whereBetween('payments.refund_processed_at', [$start, $end])
            ->select('bookings.tour_package_id')
            ->selectRaw('SUM(payments.amount) as refunded_amount')
            ->groupBy('bookings.tour_package_id');
        $topPackages = DB::table('tour_packages')
            ->joinSub($verifiedSalesByPackage, 'verified_sales', function ($join): void {
                $join->on('tour_packages.id', '=', 'verified_sales.tour_package_id');
            })
            ->leftJoinSub($processedRefundsByPackage, 'processed_refunds', function ($join): void {
                $join->on('tour_packages.id', '=', 'processed_refunds.tour_package_id');
            })
            ->select(
                'tour_packages.title',
                'verified_sales.total_bookings',
                DB::raw('(verified_sales.gross_sales - COALESCE(processed_refunds.refunded_amount, 0)) as total_sales')
            )
            ->orderByDesc('total_sales')
            ->limit(10)
            ->get();

        $bookingsByStatus = Booking::query()
            ->whereBetween('created_at', [$start, $end])
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return compact('summary', 'dailyRevenue', 'bookingsByStatus', 'topPackages');
    }

    public function exportCsv(Carbon $start, Carbon $end): StreamedResponse
    {
        $filename = sprintf('laporan-keuangan_%s_%s.csv', $start->format('Ymd'), $end->format('Ymd'));

        return response()->streamDownload(function () use ($start, $end): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Kode Booking',
                'Tanggal Pembayaran',
                'Tanggal Refund',
                'Customer',
                'Paket',
                'Peserta',
                'Status Booking',
                'Status Pembayaran',
                'Pembayaran Terverifikasi',
                'Status Refund',
                'Refund Diproses',
                'Pendapatan Bersih',
            ]);

            Payment::query()
                ->with(['booking.user:id,name', 'booking.tourPackage:id,title'])
                ->where(function ($query) use ($start, $end): void {
                    $query->where(function ($payments) use ($start, $end): void {
                        $payments->where('status', PaymentStatus::VERIFIED->value)
                            ->whereBetween('paid_at', [$start, $end]);
                    })->orWhere(function ($payments) use ($start, $end): void {
                        $payments->where('refund_status', RefundStatus::PROCESSED->value)
                            ->whereBetween('refund_processed_at', [$start, $end]);
                    });
                })
                ->orderBy('paid_at')
                ->lazy(500)
                ->each(function (Payment $payment) use ($out, $start, $end): void {
                    $booking = $payment->booking;
                    $isVerifiedPaymentInPeriod = $payment->status === PaymentStatus::VERIFIED
                        && $payment->paid_at?->betweenIncluded($start, $end);
                    $isProcessedRefundInPeriod = $payment->refund_status === RefundStatus::PROCESSED->value
                        && $payment->refund_processed_at?->betweenIncluded($start, $end);
                    $verifiedAmount = $isVerifiedPaymentInPeriod ? (float) $payment->amount : 0;
                    $refundAmount = $isProcessedRefundInPeriod ? (float) $payment->amount : 0;

                    fputcsv($out, [
                        $booking->code,
                        $payment->paid_at?->format('Y-m-d H:i'),
                        $payment->refund_processed_at?->format('Y-m-d H:i'),
                        $booking->user?->name,
                        $booking->tourPackage?->title,
                        $booking->total_participants,
                        $booking->status->value,
                        $payment->status->value,
                        $verifiedAmount,
                        $payment->refund_status ?? '-',
                        $refundAmount,
                        $verifiedAmount - $refundAmount,
                    ]);
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $booking->code }}</title>
    <style>
        @page { margin: 36px; }
        body { color: #1e293b; font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .paid-watermark { color: #16a34a; font-size: 88px; font-weight: bold; left: 18%; opacity: .12; position: fixed; top: 40%; transform: rotate(-35deg); z-index: 0; }
        .invoice-content { position: relative; z-index: 1; }
        .header { border-bottom: 2px solid #137b8b; margin-bottom: 24px; padding-bottom: 16px; }
        .brand { color: #137b8b; font-size: 11px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        h1 { font-size: 24px; margin: 8px 0 4px; }
        h2 { font-size: 15px; margin: 0 0 12px; }
        .muted { color: #64748b; }
        .meta { margin-bottom: 20px; width: 100%; }
        .meta td { padding: 5px 12px 5px 0; vertical-align: top; width: 50%; }
        .label { color: #64748b; display: block; font-size: 10px; margin-bottom: 4px; text-transform: uppercase; }
        table.items { border-collapse: collapse; margin-top: 20px; width: 100%; }
        .items th { background: #f1f5f9; color: #475569; font-size: 10px; text-align: left; text-transform: uppercase; }
        .items th, .items td { border-bottom: 1px solid #e2e8f0; padding: 10px 8px; }
        .right { text-align: right !important; }
        .center { text-align: center !important; }
        .total-label { font-weight: bold; text-align: right; }
        .grand-total td { border-top: 1px solid #cbd5e1; font-size: 14px; font-weight: bold; }
        .payments { border-collapse: collapse; margin-top: 24px; width: 100%; }
        .payments td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .footer { border-top: 1px solid #e2e8f0; color: #64748b; font-size: 10px; margin-top: 32px; padding-top: 12px; }
    </style>
</head>
<body>
    @if ($paidTotal > 0 && $remainingTotal <= 0)
        <div class="paid-watermark">LUNAS</div>
    @endif
    <div class="invoice-content">
    <div class="header">
        <div class="brand">{{ config('app.name', 'Terra Travel') }}</div>
        <h1>Invoice Pesanan</h1>
        <div class="muted">{{ $booking->code }} &middot; {{ $booking->created_at->format('d M Y') }}</div>
    </div>

    <table class="meta">
        <tr>
            <td>
                <span class="label">Ditagihkan kepada</span>
                <strong>{{ $booking->user->name }}</strong><br>
                <span class="muted">{{ $booking->user->email }}</span>
            </td>
            <td>
                <span class="label">Paket perjalanan</span>
                <strong>{{ $booking->tourPackage->title }}</strong><br>
                <span class="muted">
                    {{ $booking->tourPackage->destination?->name ?? '' }}
                    @if ($booking->tourPackage->start_date)
                        &middot; {{ $booking->tourPackage->start_date->format('d M Y') }}
                        @if ($booking->tourPackage->end_date)
                            &ndash; {{ $booking->tourPackage->end_date->format('d M Y') }}
                        @endif
                    @endif
                </span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="label">Alamat penjemputan</span>
                <strong>{{ $booking->pickup_address ?: '-' }}</strong>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Rincian</th>
                <th class="center">Jumlah</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $booking->tourPackage->title }}</td>
                <td class="center">{{ $booking->total_participants }} peserta</td>
                <td class="right">Rp {{ number_format($booking->subtotal_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="total-label">Subtotal</td>
                <td class="right">Rp {{ number_format($booking->subtotal_price, 0, ',', '.') }}</td>
            </tr>
            @if ($booking->promo_id)
                <tr>
                    <td colspan="2" class="total-label">Promo {{ $booking->promo?->code }}</td>
                    <td class="right">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr>
                <td colspan="2" class="total-label">PPN ({{ number_format($booking->tax_rate, 0) }}%)</td>
                <td class="right">Rp {{ number_format($booking->tax_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="2" class="total-label">Total tagihan</td>
                <td class="right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="2" class="total-label">Pembayaran terverifikasi</td>
                <td class="right">Rp {{ number_format($paidTotal, 0, ',', '.') }}</td>
            </tr>
            <tr class="grand-total">
                <td colspan="2" class="total-label">Sisa tagihan</td>
                <td class="right">Rp {{ number_format($remainingTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if ($booking->payments->isNotEmpty())
        <h2 style="margin-top: 26px;">Riwayat Pembayaran</h2>
        <table class="payments">
            @foreach ($booking->payments as $payment)
                <tr>
                    <td>
                        {{ ucfirst(str_replace('_', ' ', $payment->method)) }}<br>
                        <span class="muted">
                            {{ $payment->paid_at?->format('d M Y, H:i') ?? 'Waktu pembayaran belum tersedia' }}
                            &middot;
                            {{ match ($payment->status) {
                                \App\Enums\PaymentStatus::VERIFIED => 'Terverifikasi',
                                \App\Enums\PaymentStatus::PENDING => 'Menunggu pembayaran',
                                \App\Enums\PaymentStatus::REJECTED => 'Ditolak',
                            } }}
                        </span>
                    </td>
                    <td class="right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <div class="footer">Invoice ini diterbitkan secara elektronik oleh {{ config('app.name', 'Terra Travel') }}.</div>
    </div>
</body>
</html>

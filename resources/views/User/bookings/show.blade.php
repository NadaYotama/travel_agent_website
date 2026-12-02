@extends('layouts.app')

@section('title', 'Pesanan ' . $booking->code . ' - ' . config('app.name', 'Nusa Jelajah'))

@section('content')
<section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-[var(--lagoon)]">Detail pesanan</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold text-[var(--ink)] sm:text-3xl">{{ $booking->code }}</h1>
        <p class="mt-2 text-slate-600">{{ $booking->tourPackage->title }}</p>

        @if (request()->query('payment') === 'success')
            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                @if ($booking->status === \App\Enums\BookingStatus::CONFIRMED)
                    Pembayaran berhasil diterima dan pesanan Anda telah terkonfirmasi.
                @else
                    Pembayaran berhasil dikirim. Status pesanan sedang disinkronkan dengan Midtrans.
                @endif
            </div>
        @elseif (request()->query('payment') === 'pending')
            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="status">
                Pembayaran sedang menunggu penyelesaian. Halaman ini akan diperbarui setelah Midtrans mengonfirmasi transaksi.
            </div>
        @endif

        <dl class="mt-7 grid gap-4 border-y border-slate-100 py-6 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-slate-500">Status</dt>
                <dd class="mt-1 font-semibold capitalize text-slate-800">{{ str_replace('_', ' ', $booking->status->value) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Jumlah peserta</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $booking->total_participants }} orang</dd>
            </div>
            <div>
                <dt class="text-sm text-slate-500">Tanggal dibuat</dt>
                <dd class="mt-1 font-semibold text-slate-800">{{ $booking->created_at->format('d M Y, H:i') }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-slate-500">Alamat penjemputan</dt>
                <dd class="mt-1 whitespace-pre-line font-semibold text-slate-800">{{ $booking->pickup_address ?: '-' }}</dd>
            </div>
        </dl>

        <h2 class="mt-6 font-display text-lg font-bold text-slate-800">Peserta</h2>
        <ol class="mt-3 space-y-2">
            @foreach ($booking->participants as $participant)
                <li class="rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">{{ $participant->name }}</li>
            @endforeach
        </ol>

        @php
            $verifiedPayments = $booking->payments->filter(fn ($payment) => $payment->status === \App\Enums\PaymentStatus::VERIFIED);
            $paidTotal = $verifiedPayments->sum(fn ($payment) => (float) $payment->amount);
            $remainingTotal = max(0, (float) $booking->total_price - $paidTotal);
        @endphp
        <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200" aria-labelledby="invoice-heading">
            <div class="flex flex-col gap-3 bg-slate-50 p-5 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[var(--lagoon)]">Invoice pesanan</p>
                    <h2 id="invoice-heading" class="mt-1 font-display text-xl font-extrabold text-[var(--ink)]">{{ $booking->code }}</h2>
                </div>
                <div class="text-sm sm:text-right">
                    <p class="text-slate-500">Tanggal invoice</p>
                    <p class="mt-1 font-semibold text-slate-800">{{ $booking->created_at->format('d M Y') }}</p>
                    @if ($verifiedPayments->isNotEmpty())
                        <a href="{{ route('user.bookings.invoice', $booking->code) }}" class="mt-3 inline-flex items-center justify-center rounded-lg border border-[var(--lagoon)] px-3 py-2 text-xs font-bold text-[var(--lagoon)] transition hover:bg-teal-50">
                            Unduh invoice PDF
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid gap-4 border-b border-slate-100 p-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ditagihkan kepada</p>
                    <p class="mt-1 font-semibold text-slate-800">{{ $booking->user->name }}</p>
                    <p class="text-sm text-slate-600">{{ $booking->user->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jadwal perjalanan</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $booking->tourPackage->start_date?->format('d M Y') ?? 'Belum ditentukan' }}
                        @if ($booking->tourPackage->end_date)
                            &ndash; {{ $booking->tourPackage->end_date->format('d M Y') }}
                        @endif
                    </p>
                    @if ($booking->tourPackage->destination)
                        <p class="text-sm text-slate-600">{{ $booking->tourPackage->destination->name }}</p>
                    @endif
                </div>
            </div>

            <div class="p-5">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                                <th scope="col" class="pb-3 font-semibold">Rincian</th>
                                <th scope="col" class="pb-3 text-center font-semibold">Jumlah</th>
                                <th scope="col" class="pb-3 text-right font-semibold">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-slate-100">
                                <td class="py-4 font-semibold text-slate-800">{{ $booking->tourPackage->title }}</td>
                                <td class="py-4 text-center text-slate-600">{{ $booking->total_participants }} peserta</td>
                                <td class="py-4 text-right font-semibold text-slate-800">Rp {{ number_format($booking->subtotal_price, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th scope="row" colspan="2" class="pt-4 text-right font-semibold text-slate-600">Subtotal</th>
                                <td class="pt-4 text-right font-semibold text-slate-800">Rp {{ number_format($booking->subtotal_price, 0, ',', '.') }}</td>
                            </tr>
                            @if ($booking->promo_id)
                                <tr>
                                    <th scope="row" colspan="2" class="pt-2 text-right font-medium text-slate-600">Promo {{ $booking->promo?->code }}</th>
                                    <td class="pt-2 text-right font-semibold text-emerald-700">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th scope="row" colspan="2" class="pt-2 text-right font-medium text-slate-600">PPN ({{ number_format($booking->tax_rate, 0) }}%)</th>
                                <td class="pt-2 text-right font-semibold text-slate-800">Rp {{ number_format($booking->tax_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="2" class="pt-2 text-right font-bold text-slate-800">Total tagihan</th>
                                <td class="pt-2 text-right font-bold text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="2" class="pt-2 text-right font-medium text-slate-600">Pembayaran terverifikasi</th>
                                <td class="pt-2 text-right font-semibold text-emerald-700">Rp {{ number_format($paidTotal, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="2" class="pt-2 text-right font-bold text-slate-800">Sisa tagihan</th>
                                <td class="pt-2 text-right font-bold text-[var(--lagoon)]">Rp {{ number_format($remainingTotal, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if ($booking->payments->isNotEmpty())
                    <div class="mt-6 border-t border-slate-100 pt-4">
                        <h3 class="font-semibold text-slate-800">Riwayat pembayaran</h3>
                        <ul class="mt-3 space-y-3">
                            @foreach ($booking->payments as $payment)
                                <li class="flex flex-wrap items-center justify-between gap-2 text-sm">
                                    <div>
                                        <p class="font-medium text-slate-800">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</p>
                                        <p class="text-xs text-slate-500">
                                            {{ $payment->paid_at?->format('d M Y, H:i') ?? 'Waktu pembayaran belum tersedia' }}
                                            &middot;
                                            {{ match ($payment->status) {
                                                \App\Enums\PaymentStatus::VERIFIED => 'Terverifikasi',
                                                \App\Enums\PaymentStatus::PENDING => 'Menunggu pembayaran',
                                                \App\Enums\PaymentStatus::REJECTED => 'Ditolak',
                                            } }}
                                        </p>
                                    </div>
                                    <span class="font-semibold text-slate-800">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>

        @php
            $refundPayments = $booking->payments->filter(fn ($payment) => $payment->refund_status !== null);
        @endphp
        @if ($refundPayments->isNotEmpty())
            <section class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4" aria-labelledby="refund-heading">
                <h2 id="refund-heading" class="font-display font-bold text-amber-900">Status refund</h2>
                @foreach ($refundPayments as $payment)
                    <div class="mt-2 text-sm text-amber-900">
                        <p>
                            @switch($payment->refund_status)
                                @case('requested')
                                    Permintaan refund sedang menunggu diproses admin.
                                    @break
                                @case('processed')
                                    Refund telah diproses admin.
                                    @break
                                @case('rejected')
                                    Permintaan refund tidak disetujui. Silakan hubungi admin untuk informasi lebih lanjut.
                                    @break
                            @endswitch
                            (Rp {{ number_format($payment->amount, 0, ',', '.') }})
                        </p>
                        @if ($payment->refund_note)
                            <p class="mt-1 text-xs text-amber-800">Catatan admin: {{ $payment->refund_note }}</p>
                        @endif
                        @if ($payment->refund_proof_path)
                            <a href="{{ route('user.payments.refund-proof', $payment) }}" target="_blank" rel="noopener"
                               class="mt-2 inline-flex items-center rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs font-semibold text-amber-900 hover:bg-amber-100">
                                Lihat bukti transfer yang dikirim
                            </a>
                        @endif
                    </div>
                @endforeach
                <p class="mt-3 text-xs text-amber-800">Bukti transfer yang Anda unggah tersedia untuk ditinjau admin. Status refund akan diperbarui setelah permintaan diproses.</p>
            </section>
        @endif

        <div class="mt-7 flex flex-wrap gap-3">
            @if ($booking->status === \App\Enums\BookingStatus::COMPLETED)
                <a href="{{ route('user.reviews.create', $booking->code) }}" class="rounded-xl bg-amber-100 px-5 py-3 text-sm font-semibold text-amber-900 transition hover:bg-amber-200">
                    Beri rating dan ulasan
                </a>
            @endif
            @if ($booking->status === \App\Enums\BookingStatus::PENDING && request()->query('payment') !== 'success')
                <a href="{{ route('user.payments.create', $booking->code) }}" class="rounded-xl bg-[var(--lagoon)] px-5 py-3 text-sm font-bold text-white hover:bg-[var(--lagoon-dark)]">
                    Lanjutkan pembayaran
                </a>
            @endif
            @if (in_array($booking->status, [\App\Enums\BookingStatus::PENDING, \App\Enums\BookingStatus::PAID, \App\Enums\BookingStatus::CONFIRMED], true))
                @php
                    $hasVerifiedPayment = $booking->payments->contains(fn ($payment) => $payment->status === \App\Enums\PaymentStatus::VERIFIED);
                @endphp
                <form method="POST" action="{{ route('user.bookings.cancel', $booking->code) }}" enctype="multipart/form-data" class="w-full space-y-3 rounded-2xl border border-red-100 bg-red-50/50 p-4 sm:w-auto sm:min-w-80" onsubmit="return confirm('{{ $hasVerifiedPayment ? 'Booking akan dibatalkan dan permintaan refund dikirim ke admin. Lanjutkan?' : 'Batalkan pesanan ini?' }}')">
                    @csrf
                    @if ($hasVerifiedPayment)
                        <label for="cancel-reason" class="block text-sm font-semibold text-slate-700">Alasan pembatalan dan refund</label>
                        <textarea id="cancel-reason" name="reason" rows="3" maxlength="500" required
                                  class="w-full rounded-xl border-slate-200 text-sm focus:border-red-400 focus:ring-red-300"
                                  placeholder="Jelaskan alasan pembatalan...">{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                        <label for="refund-proof" class="block text-sm font-semibold text-slate-700">Bukti transfer untuk pengajuan refund</label>
                        <input id="refund-proof" type="file" name="refund_proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                               class="w-full rounded-xl border border-slate-200 bg-white p-2 text-sm">
                        <p class="text-xs text-slate-500">Unggah JPG, PNG, WebP, atau PDF; maksimal 5 MB.</p>
                        @error('refund_proof')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    @endif
                    <button type="submit" class="w-full rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                        {{ $hasVerifiedPayment ? 'Batalkan & ajukan refund' : 'Batalkan pesanan' }}
                    </button>
                </form>
            @endif
            <a href="{{ route('user.packages.show', $booking->tourPackage->slug) }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Lihat paket
            </a>
        </div>
    </div>
</section>
@endsection

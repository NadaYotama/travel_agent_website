

@extends('layouts.app')

@section('title', 'Riwayat Pesanan - ' . config('app.name', 'Terra Travel'))

@section('content')
<section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-[var(--lagoon)]">Akun customer</p>
            <h1 class="mt-1 font-display text-2xl font-extrabold text-[var(--ink)] sm:text-3xl">Riwayat Pesanan</h1>
            <p class="mt-2 text-sm text-slate-600">Periksa status, detail, dan pembayaran semua pesanan Anda.</p>
        </div>
        <a href="{{ route('user.home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[var(--lagoon)] hover:underline">
            &larr; Kembali ke dashboard
        </a>
    </div>

    <nav class="mb-6 flex gap-2 overflow-x-auto pb-1" aria-label="Filter status pesanan">
        <a href="{{ route('user.bookings.index') }}"
           class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition {{ $selectedStatus === null ? 'bg-[var(--ink)] text-white' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Semua
        </a>
        @foreach ($statuses as $status)
            <a href="{{ route('user.bookings.index', ['status' => $status->value]) }}"
               class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition {{ $selectedStatus === $status ? 'bg-[var(--ink)] text-white' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                {{ match ($status) {
                    \App\Enums\BookingStatus::PENDING => 'Menunggu bayar',
                    \App\Enums\BookingStatus::PAID => 'Verifikasi',
                    \App\Enums\BookingStatus::CONFIRMED => 'Terkonfirmasi',
                    \App\Enums\BookingStatus::COMPLETED => 'Selesai',
                    \App\Enums\BookingStatus::CANCELLED => 'Dibatalkan',
                } }}
            </a>
        @endforeach
    </nav>

    @if ($bookings->isNotEmpty())
        <div class="space-y-4">
            @foreach ($bookings as $booking)
                @php
                    [$statusLabel, $statusClass] = match ($booking->status) {
                        \App\Enums\BookingStatus::PENDING => ['Menunggu bayar', 'bg-amber-100 text-amber-800'],
                        \App\Enums\BookingStatus::PAID => ['Menunggu verifikasi', 'bg-sky-100 text-sky-800'],
                        \App\Enums\BookingStatus::CONFIRMED => ['Terkonfirmasi', 'bg-emerald-100 text-emerald-800'],
                        \App\Enums\BookingStatus::COMPLETED => ['Selesai', 'bg-indigo-100 text-indigo-800'],
                        \App\Enums\BookingStatus::CANCELLED => ['Dibatalkan', 'bg-rose-100 text-rose-800'],
                    };
                @endphp
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $booking->code }}</span>
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusClass }}">{{ $statusLabel }}</span>
                            </div>
                            <h2 class="mt-2 font-display text-lg font-bold text-[var(--ink)]">
                                {{ $booking->tourPackage->title ?? 'Paket wisata' }}
                            </h2>
                            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500">
                                <span>Dipesan {{ $booking->created_at->format('d M Y') }}</span>
                                <span>{{ $booking->total_participants }} peserta</span>
                                @if ($booking->tourPackage?->start_date)
                                    <span>Berangkat {{ $booking->tourPackage->start_date->format('d M Y') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex shrink-0 flex-col gap-2 sm:items-end">
                            <p class="font-display text-lg font-extrabold text-[var(--ink)]">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </p>
                            @if ($booking->status === \App\Enums\BookingStatus::PENDING)
                                <a href="{{ route('user.payments.create', $booking->code) }}" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-[var(--lagoon)] px-4 py-2 text-sm font-bold text-white transition hover:bg-[var(--lagoon-dark)]">
                                    Lanjutkan pembayaran
                                </a>
                            @else
                                <a href="{{ route('user.bookings.show', $booking->code) }}" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                    Lihat detail
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @else
        @php
            $emptyTitle = match ($selectedStatus) {
                \App\Enums\BookingStatus::PENDING => 'Tidak ada pesanan yang menunggu pembayaran',
                \App\Enums\BookingStatus::PAID => 'Tidak ada pesanan yang menunggu verifikasi',
                \App\Enums\BookingStatus::CONFIRMED => 'Belum ada perjalanan terkonfirmasi',
                \App\Enums\BookingStatus::COMPLETED => 'Belum ada perjalanan yang selesai',
                \App\Enums\BookingStatus::CANCELLED => 'Tidak ada pesanan yang dibatalkan',
                default => 'Belum ada pesanan',
            };
        @endphp
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <div class="booking-empty-scene mx-auto" aria-hidden="true">
                <svg class="h-full w-full" viewBox="0 0 200 150" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle class="booking-empty-sun" cx="148" cy="38" r="17" fill="#FDE68A"/>
                    <path d="M0 113C28 101 47 103 72 115C95 126 116 122 139 110C162 98 180 100 200 108V150H0V113Z" fill="#E0F2FE"/>
                    <path d="M18 112L63 57L109 112H18Z" fill="#99D5D8"/>
                    <path d="M47 77L63 57L80 78L68 74L61 83L55 76L47 77Z" fill="#F8FAFC"/>
                    <path d="M83 112L124 68L168 112H83Z" fill="#60A5A8"/>
                    <path d="M112 81L124 68L138 83L129 80L123 87L118 81H112Z" fill="#F8FAFC"/>
                    <path class="booking-empty-route" d="M40 43C60 24 84 26 97 41C108 54 124 55 145 43" stroke="#137B8B" stroke-width="2" stroke-linecap="round" stroke-dasharray="3 6"/>
                    <g class="booking-empty-plane" fill="#137B8B">
                        <path d="M147 39L164 33L159 39L164 42L162 44L155 42L151 47L149 46L151 41L147 40V39Z"/>
                    </g>
                    <g class="booking-empty-cloud" fill="#FFFFFF">
                        <path d="M27 48C27 44.7 29.7 42 33 42C34.1 38.5 37.4 36 41.2 36C45.9 36 49.7 39.8 49.7 44.5C53.2 44.7 56 47.6 56 51.1H30.1C28.4 51.1 27 49.7 27 48Z"/>
                    </g>
                    <path d="M0 123C35 115 56 119 83 128C111 138 143 135 200 119V150H0V123Z" fill="#BFE7E8"/>
                    <path d="M84 126C98 121 112 121 126 126" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                    <path d="M137 119C146 116 155 116 164 119" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </div>
            <h2 class="mt-4 font-display text-lg font-bold text-[var(--ink)]">{{ $emptyTitle }}</h2>
            <p class="mt-2 text-sm text-slate-500">Pesanan perjalanan Anda akan muncul di sini saat tersedia.</p>
            @if ($selectedStatus)
                <a href="{{ route('user.bookings.index') }}" class="mt-4 inline-flex rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Tampilkan semua pesanan
                </a>
            @else
                <a href="{{ route('user.packages.index') }}" class="mt-4 inline-flex rounded-xl bg-[var(--lagoon)] px-4 py-2 text-sm font-semibold text-white hover:bg-[var(--lagoon-dark)]">
                    Jelajahi paket wisata
                </a>
            @endif
        </div>
    @endif
</section>
@endsection

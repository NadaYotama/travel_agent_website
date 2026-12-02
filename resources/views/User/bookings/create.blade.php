@extends('layouts.app')

@section('title', 'Pesan ' . $package->title . ' - ' . config('app.name', 'Nusa Jelajah'))

@section('content')
<section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <a href="{{ route('user.packages.show', $package->slug) }}" class="text-sm font-semibold text-[var(--lagoon)] hover:underline">
        &larr; Kembali ke detail paket
    </a>

    <div class="mt-5 grid gap-8 lg:grid-cols-[1fr_300px]">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="font-display text-2xl font-extrabold text-[var(--ink)] sm:text-3xl">Data pemesanan</h1>
            <p class="mt-2 text-sm text-slate-600">Lengkapi data setiap peserta untuk melanjutkan pemesanan.</p>

            <div id="booking-validation-alert" class="mt-5 hidden rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert" aria-live="assertive"></div>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-semibold">Periksa kembali data pemesanan:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('user.bookings.store', $package->slug) }}" class="mt-7 space-y-6" id="booking-form">
                @csrf
                <div>
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <h2 class="font-display text-lg font-bold text-slate-800">Peserta</h2>
                        <button type="button" id="add-participant" class="rounded-full border border-[var(--lagoon)] px-4 py-2 text-sm font-semibold text-[var(--lagoon)] hover:bg-teal-50">
                            + Tambah peserta
                        </button>
                    </div>

                    <div id="participants" class="space-y-4">
                        @php($formParticipants = old('participants'))
                        @if (! is_array($formParticipants) || empty($formParticipants))
                            @php($formParticipants = [['name' => auth()->user()->name, 'id_number' => '', 'phone' => '']])
                        @endif
                        @foreach ($formParticipants as $index => $participant)
                            @php($participant = is_array($participant) ? $participant : [])
                            <fieldset class="participant-card rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                                <div class="mb-4 flex items-center justify-between">
                                    <legend class="participant-title font-semibold text-slate-800">Peserta {{ $index + 1 }}</legend>
                                    @if ($index > 0)
                                        <button type="button" class="remove-participant text-sm font-medium text-red-600 hover:text-red-800">Hapus</button>
                                    @endif
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <label class="block text-sm font-medium text-slate-700 sm:col-span-2">
                                        Nama lengkap <span class="text-red-600">*</span>
                                        <input type="text" data-field="name" name="participants[{{ $index }}][name]" value="{{ $participant['name'] ?? '' }}" required maxlength="50" autocomplete="name"
                                               class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">
                                    </label>
                                    <label class="block text-sm font-medium text-slate-700">
                                        Nomor identitas <span class="text-red-600">*</span>
                                        <input type="text" data-field="id_number" name="participants[{{ $index }}][id_number]" value="{{ $participant['id_number'] ?? '' }}" minlength="16" maxlength="16" placeholder="16 digit angka" inputmode="numeric" pattern="[0-9]*" required
                                               class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">
                                    </label>
                                    <label class="block text-sm font-medium text-slate-700">
                                        Nomor telepon <span class="text-red-600">*</span>
                                        <input type="tel" data-field="phone" name="participants[{{ $index }}][phone]" value="{{ $participant['phone'] ?? '' }}" minlength="11" maxlength="13" placeholder="11-13 digit angka" autocomplete="tel" inputmode="numeric" pattern="[0-9]*" required
                                               class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">
                                    </label>
                                </div>
                            </fieldset>
                        @endforeach
                    </div>
                </div>

                <label class="block text-sm font-medium text-slate-700">
                    Kode promo <span class="font-normal text-slate-500">(opsional)</span>
                    <select id="promo-code" name="promo_code" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">
                        <option value="" data-type="" data-value="0">Tanpa promo</option>
                        @foreach ($promos as $promo)
                            <option value="{{ $promo->code }}" data-type="{{ $promo->discount_type }}" data-value="{{ $promo->discount_value }}"
                                @selected(old('promo_code') === $promo->code)>
                                {{ $promo->code }} - {{ $promo->discount_type === \App\Models\Promo::TYPE_PERCENT
                                    ? number_format($promo->discount_value, 0, ',', '.') . '%'
                                    : 'Rp ' . number_format($promo->discount_value, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @if ($promos->isEmpty())
                        <span class="mt-1 block text-xs font-normal text-slate-500">Belum ada promo yang tersedia.</span>
                    @endif
                </label>

                <label for="pickup-address" class="block text-sm font-medium text-slate-700">
                    Alamat penjemputan <span class="text-red-600">*</span>
                    <textarea id="pickup-address" name="pickup_address" rows="3" maxlength="100" required
                              placeholder="Masukkan alamat lengkap dan patokan lokasi penjemputan"
                              class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">{{ old('pickup_address') }}</textarea>
                </label>

                <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-[var(--lagoon)] px-6 py-3.5 font-bold text-white shadow-md transition hover:bg-[var(--lagoon-dark)]">
                    Lanjutkan pemesanan
                </button>
            </form>
        </div>

        <aside class="h-fit rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-6">
            <h2 class="font-display text-lg font-bold text-slate-800">Ringkasan paket</h2>
            <p class="mt-3 font-semibold text-[var(--ink)]">{{ $package->title }}</p>
            <dl class="mt-4 space-y-3 border-t border-slate-100 pt-4 text-sm" id="price-summary" data-unit-price="{{ $package->price }}">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Harga per peserta</dt>
                    <dd class="font-semibold text-slate-800">Rp {{ number_format($package->price, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Subtotal (<span id="participant-count">1</span> peserta)</dt>
                    <dd id="subtotal-price" class="font-semibold text-slate-800">Rp {{ number_format($package->price, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Diskon promo</dt>
                    <dd id="discount-amount" class="font-semibold text-emerald-700">- Rp 0</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">PPN ({{ number_format(\App\Support\BookingPriceCalculator::TAX_RATE, 0) }}%)</dt>
                    <dd id="tax-amount" class="font-semibold text-slate-800">Rp {{ number_format(round($package->price * \App\Support\BookingPriceCalculator::TAX_RATE / 100), 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-3 border-t border-slate-100 pt-3">
                    <dt class="font-bold text-slate-800">Total</dt>
                    <dd id="total-price" class="font-bold text-[var(--lagoon)]">Rp {{ number_format($package->price + round($package->price * \App\Support\BookingPriceCalculator::TAX_RATE / 100), 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Keberangkatan</dt>
                    <dd class="font-semibold text-slate-800">{{ optional($package->start_date)->format('d M Y') ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Sisa kuota</dt>
                    <dd class="font-semibold text-slate-800">{{ $package->quota }} peserta</dd>
                </div>
            </dl>
            <p class="mt-4 text-xs leading-relaxed text-slate-500">Rincian ini merupakan perkiraan. Harga final dihitung kembali oleh server sebelum pesanan dibuat.</p>
        </aside>
    </div>
</section>

<template id="participant-template">
    <fieldset class="participant-card rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
        <div class="mb-4 flex items-center justify-between">
            <legend class="participant-title font-semibold text-slate-800"></legend>
            <button type="button" class="remove-participant text-sm font-medium text-red-600 hover:text-red-800">Hapus</button>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-sm font-medium text-slate-700 sm:col-span-2">
                Nama lengkap <span class="text-red-600">*</span>
                <input type="text" data-field="name" required maxlength="255" autocomplete="name" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">
            </label>
            <label class="block text-sm font-medium text-slate-700">
                Nomor identitas <span class="text-red-600">*</span>
                <input type="text" data-field="id_number" minlength="16" maxlength="16" placeholder="16 digit angka" inputmode="numeric" pattern="[0-9]*" required class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">
            </label>
            <label class="block text-sm font-medium text-slate-700">
                Nomor telepon <span class="text-red-600">*</span>
                <input type="tel" data-field="phone" minlength="11" maxlength="13" placeholder="11-13 digit angka" autocomplete="tel" inputmode="numeric" pattern="[0-9]*" required class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-[var(--lagoon)] focus:outline-none focus:ring-2 focus:ring-teal-100">
            </label>
        </div>
    </fieldset>
</template>

@push('scripts')
<script>
    (() => {
        const participants = document.getElementById('participants');
        const addButton = document.getElementById('add-participant');
        const template = document.getElementById('participant-template');
        const promoSelect = document.getElementById('promo-code');
        const priceSummary = document.getElementById('price-summary');
        const form = document.getElementById('booking-form');
        const validationAlert = document.getElementById('booking-validation-alert');
        const maximum = 20;

        form.addEventListener('invalid', () => {
            validationAlert.textContent = 'Alamat penjemputan serta nama lengkap, nomor identitas, dan nomor telepon setiap peserta wajib diisi.';
            validationAlert.classList.remove('hidden');
        }, true);

        form.addEventListener('input', () => {
            if (!form.querySelector(':invalid')) {
                validationAlert.textContent = '';
                validationAlert.classList.add('hidden');
            }
        });

        const formatRupiah = (amount) => `Rp ${Math.round(amount).toLocaleString('id-ID')}`;

        const updatePrice = () => {
            const participantCount = participants.children.length;
            const subtotal = Math.round(Number(priceSummary.dataset.unitPrice) * participantCount);
            const selectedPromo = promoSelect.selectedOptions[0];
            const discountType = selectedPromo.dataset.type;
            const discountValue = Number(selectedPromo.dataset.value || 0);
            const discount = Math.min(subtotal, Math.round(discountType === 'percent'
                ? subtotal * discountValue / 100
                : discountType === 'fixed' ? discountValue : 0));
            const tax = Math.round((subtotal - discount) * {{ \App\Support\BookingPriceCalculator::TAX_RATE }} / 100);

            document.getElementById('participant-count').textContent = participantCount;
            document.getElementById('subtotal-price').textContent = formatRupiah(subtotal);
            document.getElementById('discount-amount').textContent = `- ${formatRupiah(discount)}`;
            document.getElementById('tax-amount').textContent = formatRupiah(tax);
            document.getElementById('total-price').textContent = formatRupiah(subtotal - discount + tax);
        };

        const updateParticipants = () => {
            participants.querySelectorAll('.participant-card').forEach((card, index) => {
                card.querySelector('.participant-title').textContent = `Peserta ${index + 1}`;
                card.querySelectorAll('[data-field]').forEach((input) => {
                    input.name = `participants[${index}][${input.dataset.field}]`;
                });
                const removeButton = card.querySelector('.remove-participant');
                if (removeButton) {
                    removeButton.hidden = participants.children.length === 1;
                }
            });
            addButton.disabled = participants.children.length >= maximum;
            addButton.classList.toggle('cursor-not-allowed', addButton.disabled);
            addButton.classList.toggle('opacity-50', addButton.disabled);
            updatePrice();
        };

        addButton.addEventListener('click', () => {
            if (participants.children.length >= maximum) return;
            participants.append(template.content.cloneNode(true));
            updateParticipants();
            participants.lastElementChild.querySelector('input').focus();
        });

        participants.addEventListener('input', (event) => {
            if (event.target.matches('[data-field="phone"], [data-field="id_number"]')) {
                event.target.value = event.target.value.replace(/[^0-9]/g, '');
            }
        });

        participants.addEventListener('click', (event) => {
            if (event.target.closest('.remove-participant')) {
                event.target.closest('.participant-card').remove();
                updateParticipants();
            }
        });

        promoSelect.addEventListener('change', updatePrice);
        updateParticipants();
    })();
</script>
@endpush
@endsection

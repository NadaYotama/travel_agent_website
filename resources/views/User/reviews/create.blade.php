@extends('layouts.app')

@section('title', 'Ulasan Traveler - ' . $booking->tourPackage->title)

@section('content')
<section class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <a href="{{ route('user.packages.show', $booking->tourPackage->slug) }}" class="text-sm font-semibold text-[var(--lagoon)] hover:underline">
            &larr; Kembali ke paket
        </a>

        <p class="mt-6 text-sm font-semibold uppercase tracking-wide text-[var(--lagoon)]">Pengalaman Traveler</p>
        <h1 class="mt-2 font-display text-2xl font-extrabold text-[var(--ink)]">
            {{ $review ? 'Perbarui ulasan Anda' : 'Beri rating dan ulasan' }}
        </h1>
        <p class="mt-2 text-slate-600">{{ $booking->tourPackage->title }}</p>
        <p class="mt-1 text-xs text-slate-500">Pesanan {{ $booking->code }}</p>

        <form method="POST" action="{{ route('user.reviews.store', $booking->code) }}" class="mt-7 space-y-6">
            @csrf

            <fieldset>
                <legend class="text-sm font-semibold text-slate-800">Rating pengalaman Anda</legend>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach (range(5, 1) as $rating)
                        <label class="cursor-pointer">
                            <input
                                type="radio"
                                name="rating"
                                value="{{ $rating }}"
                                class="peer sr-only"
                                {{ (int) old('rating', $review?->rating ?? 5) === $rating ? 'checked' : '' }}
                                required
                            >
                            <span class="inline-flex min-h-11 items-center gap-1 rounded-xl border border-slate-200 px-3 text-amber-500 transition hover:bg-amber-50 peer-checked:border-amber-400 peer-checked:bg-amber-50 peer-focus-visible:ring-2 peer-focus-visible:ring-amber-400">
                                <span aria-hidden="true">{{ str_repeat('★', $rating) }}</span>
                                <span class="text-xs font-semibold text-slate-600">{{ $rating }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('rating')
                    <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </fieldset>

            <div>
                <label for="comment" class="block text-sm font-semibold text-slate-800">Ceritakan pengalaman Anda <span class="font-normal text-slate-500">(opsional)</span></label>
                <textarea
                    id="comment"
                    name="comment"
                    rows="5"
                    maxlength="1000"
                    class="mt-2 w-full rounded-xl border-slate-300 text-sm focus:border-[var(--lagoon)] focus:ring-[var(--lagoon)]"
                    placeholder="Apa yang paling Anda sukai dari perjalanan ini?"
                >{{ old('comment', $review?->comment) }}</textarea>
                @error('comment')
                    <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[var(--lagoon)] px-5 py-3 text-sm font-bold text-white transition hover:bg-[var(--lagoon-dark)]">
                    {{ $review ? 'Simpan perubahan' : 'Kirim ulasan' }}
                </button>
                <a href="{{ route('user.packages.show', $booking->tourPackage->slug) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</section>
@endsection

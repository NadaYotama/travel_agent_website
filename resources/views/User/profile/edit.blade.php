@extends(match (auth()->user()->role->value) {
    'admin' => 'layouts.admin',
    'manager' => 'layouts.manager',
    'tourguide' => 'layouts.tourguide',
    default => 'layouts.app',
})

@section('title', 'Pengaturan Profil - ' . config('app.name', 'Terra Travel'))
@section('header', 'Profil Akun')

@if (in_array(auth()->user()->role->value, ['admin', 'manager', 'tourguide'], true))
@push('styles')
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
@vite(['resources/css/app.css'])
<style>
    #profile-settings-page svg[class~="h-3.5"] {
        width: .875rem;
        height: .875rem;
    }

    #profile-settings-page svg[class~="h-4"] {
        width: 1rem;
        height: 1rem;
    }

    #profile-settings-page svg[class~="h-5"] {
        width: 1.25rem;
        height: 1.25rem;
    }

    #profile-settings-page .profile-hero {
        border: 1px solid rgba(255, 255, 255, .18);
        box-shadow: 0 20px 45px rgba(13, 43, 58, .16);
    }

    #profile-settings-page .profile-panel {
        min-width: 0;
        border-radius: 1.5rem;
    }

    @media (max-width: 639px) {
        #profile-settings-page .profile-hero {
            border-radius: 1.5rem;
        }
    }
</style>
@endpush
@push('scripts')
@vite(['resources/js/app.js'])
@endpush
@endif

@section('content')
<div id="profile-settings-page" class="min-h-screen bg-gradient-to-br from-slate-50 via-[#f3f8f8] to-[#eaf4f5] py-6 sm:py-9 lg:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Toast / Notification Alert --}}
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms class="mb-6 flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50/90 p-4 shadow-sm backdrop-blur">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-emerald-900">Berhasil!</p>
                        <p class="text-xs text-emerald-700">{{ session('success') }}</p>
                    </div>
                </div>
                <button @click="show = false" class="rounded-lg p-1 text-emerald-700 transition hover:bg-emerald-100">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms class="mb-6 flex items-center justify-between rounded-2xl border border-rose-200 bg-rose-50/90 p-4 shadow-sm backdrop-blur">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-rose-900">Perhatian</p>
                        <p class="text-xs text-rose-700">{{ session('error') }}</p>
                    </div>
                </div>
                <button @click="show = false" class="rounded-lg p-1 text-rose-700 transition hover:bg-rose-100">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endif

        {{-- Header Banner --}}
        <div class="profile-hero relative mb-7 overflow-hidden rounded-[2rem] bg-[#0d2b3a] bg-gradient-to-br from-[var(--ink)] via-[#103a4e] to-[var(--lagoon)] p-6 text-white shadow-xl shadow-slate-900/10 sm:mb-8 sm:p-9" style="background: linear-gradient(125deg, #0d2b3a 0%, #103a4e 52%, #137b8b 100%);">
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/5 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-16 right-32 h-56 w-56 rounded-full bg-[var(--sun)]/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-4 sm:gap-6">
                    <div class="relative">
                        <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-2xl border-2 border-white/30 bg-white/10 shadow-inner sm:h-24 sm:w-24">
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="font-display text-3xl font-extrabold tracking-wider text-white sm:text-4xl">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        <span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500 text-white ring-4 ring-[var(--ink)]" title="Akun Aktif">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </span>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="font-display text-2xl font-extrabold sm:text-3xl text-white">{{ $user->name }}</h1>
                            <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-0.5 text-xs font-semibold capitalize tracking-wide text-white backdrop-blur">
                                {{ $user->role->value ?? 'Customer' }}
                            </span>
                        </div>
                        <p class="mt-1 flex items-center gap-1.5 text-xs text-white sm:text-sm">
                            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ $user->email }}
                        </p>
                        <p class="mt-0.5 text-xs text-white/90">
                            Bergabung sejak {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route($user->role->dashboardRoute()) }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/20 sm:text-sm">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Main Layout Container with Interactive Tabs --}}
        <div x-data="{
            activeTab: window.location.hash ? window.location.hash.substring(1) : 'profile',
            avatarPreview: null,
            previewImage(event) {
                const file = event.target.files[0];
                if (file) {
                    this.avatarPreview = URL.createObjectURL(file);
                }
            }
        }" class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)] lg:items-start">

            {{-- Profile settings navigation --}}
            <aside class="space-y-4 lg:sticky lg:top-6">
                    <div class="rounded-3xl border border-white/80 bg-white/80 p-2 shadow-sm shadow-slate-900/5 backdrop-blur sm:p-3">
                        <nav class="grid gap-2" aria-label="Pengaturan profil">
                            {{-- Tab 1: Info Profil --}}
                            <button type="button"
                                @click="activeTab = 'profile'; window.location.hash = 'profile'"
                                :class="activeTab === 'profile'
                                    ? 'border-[var(--lagoon)] bg-[var(--foam)] text-[var(--ink)] shadow-sm ring-1 ring-[var(--lagoon)]/15'
                                    : 'border-transparent bg-slate-50/70 text-slate-600 hover:border-slate-200 hover:bg-white hover:text-slate-900'"
                                :aria-current="activeTab === 'profile' ? 'page' : null"
                                class="flex w-full items-center gap-3.5 rounded-2xl border px-4 py-4 text-left text-sm font-bold transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10">
                                <div :class="activeTab === 'profile' ? 'bg-white text-[var(--lagoon)] shadow-sm' : 'bg-slate-100 text-slate-500'"
                                     class="flex h-9 w-9 items-center justify-center rounded-xl transition">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <span class="block">Data Pribadi</span>
                                    <span :class="activeTab === 'profile' ? 'text-[var(--lagoon-dark)]' : 'text-slate-500'" class="block text-xs font-normal">Nama, email, telepon & avatar</span>
                                </div>
                                <svg class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            {{-- Tab 2: Keamanan / Password --}}
                            <button type="button"
                                @click="activeTab = 'security'; window.location.hash = 'security'"
                                :class="activeTab === 'security'
                                    ? 'border-[var(--lagoon)] bg-[var(--foam)] text-[var(--ink)] shadow-sm ring-1 ring-[var(--lagoon)]/15'
                                    : 'border-transparent bg-slate-50/70 text-slate-600 hover:border-slate-200 hover:bg-white hover:text-slate-900'"
                                :aria-current="activeTab === 'security' ? 'page' : null"
                                class="flex w-full items-center gap-3.5 rounded-2xl border px-4 py-4 text-left text-sm font-bold transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10">
                                <div :class="activeTab === 'security' ? 'bg-white text-[var(--lagoon)] shadow-sm' : 'bg-slate-100 text-slate-500'"
                                     class="flex h-9 w-9 items-center justify-center rounded-xl transition">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <span class="block">Keamanan & Sandi</span>
                                    <span :class="activeTab === 'security' ? 'text-[var(--lagoon-dark)]' : 'text-slate-500'" class="block text-xs font-normal">Pembaruan kata sandi akun</span>
                                </div>
                                <svg class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            {{-- Tab 3: Danger Zone --}}
                            <button type="button"
                                @click="activeTab = 'danger'; window.location.hash = 'danger'"
                                :class="activeTab === 'danger'
                                    ? 'border-rose-200 bg-rose-50 text-rose-900 shadow-sm ring-1 ring-rose-200'
                                    : 'border-transparent bg-rose-50/50 text-rose-600 hover:border-rose-200 hover:bg-rose-50'"
                                :aria-current="activeTab === 'danger' ? 'page' : null"
                                class="flex w-full items-center gap-3.5 rounded-2xl border px-4 py-4 text-left text-sm font-bold transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-rose-500/10">
                                <div :class="activeTab === 'danger' ? 'bg-white text-rose-600 shadow-sm' : 'bg-rose-100 text-rose-600'"
                                     class="flex h-9 w-9 items-center justify-center rounded-xl transition">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <span class="block">Hapus Akun</span>
                                    <span :class="activeTab === 'danger' ? 'text-rose-700' : 'text-rose-500'" class="block text-xs font-normal">Tutup akun secara permanen</span>
                                </div>
                                <svg class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </nav>
                    </div>

                {{-- Quick Tip Card --}}
                <div class="rounded-2xl border border-[var(--lagoon)]/15 bg-white/80 p-4 text-slate-700 shadow-sm sm:px-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[var(--foam)] text-[var(--lagoon)]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="text-xs leading-relaxed sm:text-sm">
                            <p class="font-bold text-[var(--ink)]">Tips Keamanan Akun</p>
                            <p class="mt-0.5 text-slate-600">Pastikan nomor telepon aktif untuk konfirmasi voucher dan itinerary perjalanan via WhatsApp.</p>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Main Form Content Area --}}
            <main class="min-w-0">

                {{-- PANEL 1: DATA PRIBADI --}}
                <div x-show="activeTab === 'profile'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="profile-panel rounded-3xl border border-white bg-white/95 p-5 shadow-xl shadow-slate-900/5 sm:p-8">
                    <div class="border-b border-slate-100 pb-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[var(--foam)] text-[var(--lagoon)]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-display text-xl font-bold text-[var(--ink)]">Informasi Profil</h2>
                                <p class="text-xs text-slate-500 sm:text-sm">Kelola identitas diri dan foto tampilan profil Anda.</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                        @csrf
                        @method('PATCH')

                        {{-- Avatar Upload Section with Instant Preview --}}
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-5 transition hover:border-[var(--lagoon)]">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Foto Profil</label>
                            <div class="mt-3 flex flex-col items-center gap-5 sm:flex-row">
                                <div class="relative group">
                                    <div class="h-20 w-20 overflow-hidden rounded-2xl border-2 border-white shadow-md sm:h-24 sm:w-24 bg-slate-200">
                                        <template x-if="avatarPreview">
                                            <img :src="avatarPreview" alt="Preview Baru" class="h-full w-full object-cover">
                                        </template>
                                        <template x-if="!avatarPreview">
                                            @if ($user->avatar_url)
                                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center bg-[var(--lagoon)] text-2xl font-bold text-white">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </template>
                                    </div>
                                </div>

                                <div class="flex-1 text-center sm:text-left">
                                    <div class="flex flex-wrap items-center justify-center gap-3 sm:justify-start">
                                        <label for="avatar" class="cursor-pointer inline-flex items-center gap-2 rounded-xl bg-white border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:border-slate-400">
                                            <svg class="h-4 w-4 text-[var(--lagoon)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>Pilih Foto Baru</span>
                                        </label>
                                        <input id="avatar" name="avatar" type="file" @change="previewImage($event)" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only">
                                    </div>
                                    <p class="mt-2 text-xs text-slate-500">Format JPG, PNG, atau WebP (maksimal 2 MB). Disarankan rasio kotak 1:1.</p>
                                    @error('avatar')
                                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Form Inputs Grid --}}
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            {{-- Nama Lengkap --}}
                            <div class="sm:col-span-2">
                                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative mt-1.5">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-11 pr-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-[var(--lagoon)] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10 @error('name') border-rose-300 bg-rose-50/50 @enderror"
                                           placeholder="Contoh: Rina Melati">
                                </div>
                                @error('name')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Alamat Email <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative mt-1.5">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-11 pr-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-[var(--lagoon)] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10 @error('email') border-rose-300 bg-rose-50/50 @enderror"
                                           placeholder="nama@domain.com">
                                </div>
                                @error('email')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nomor Telepon --}}
                            <div>
                                <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Nomor Telepon / WhatsApp
                                </label>
                                <div class="relative mt-1.5">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" maxlength="20" autocomplete="tel"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-11 pr-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-[var(--lagoon)] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10 @error('phone') border-rose-300 bg-rose-50/50 @enderror"
                                           placeholder="081234567890">
                                </div>
                                @error('phone')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                            <button type="reset" class="rounded-xl border border-slate-200 px-5 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
                                Reset
                            </button>
                            <button type="submit" class="btn-lagoon gap-2 rounded-xl px-6 py-2.5 text-xs font-bold shadow-md shadow-[var(--lagoon)]/20">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- PANEL 2: KEAMANAN & GANTI KATA SANDI --}}
                <div x-show="activeTab === 'security'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="profile-panel rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                    <div class="border-b border-slate-100 pb-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[var(--foam)] text-[var(--lagoon)]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-display text-xl font-bold text-[var(--ink)]">Perbarui Kata Sandi</h2>
                                <p class="text-xs text-slate-500 sm:text-sm">Gunakan kombinasi sandi yang kuat minimal 8 karakter untuk melindungi akun.</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Current Password --}}
                        <div x-data="{ show: false }">
                            <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative mt-1.5">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                    </svg>
                                </div>
                                <input id="current_password" name="current_password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                                       class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-11 pr-11 py-2.5 text-sm font-medium text-slate-800 transition focus:border-[var(--lagoon)] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10 @error('current_password') border-rose-300 bg-rose-50/50 @enderror"
                                       placeholder="••••••••">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- New Password Grid --}}
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            {{-- Sandi Baru --}}
                            <div x-data="{ show: false }">
                                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Kata Sandi Baru <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative mt-1.5">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                    </div>
                                    <input id="password" name="password" :type="show ? 'text' : 'password'" required minlength="8" autocomplete="new-password"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-11 pr-11 py-2.5 text-sm font-medium text-slate-800 transition focus:border-[var(--lagoon)] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10 @error('password') border-rose-300 bg-rose-50/50 @enderror"
                                           placeholder="Minimal 8 karakter">
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                                        <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Konfirmasi Sandi Baru --}}
                            <div x-data="{ show: false }">
                                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                    Konfirmasi Sandi Baru <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative mt-1.5">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </div>
                                    <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" required minlength="8" autocomplete="new-password"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-11 pr-11 py-2.5 text-sm font-medium text-slate-800 transition focus:border-[var(--lagoon)] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[var(--lagoon)]/10"
                                           placeholder="Ulangi sandi baru">
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                                        <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center justify-end border-t border-slate-100 pt-5">
                            <button type="submit" class="btn-lagoon gap-2 rounded-xl px-6 py-2.5 text-xs font-bold shadow-md shadow-[var(--lagoon)]/20">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Perbarui Kata Sandi</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- PANEL 3: DANGER ZONE (HAPUS AKUN) --}}
                <div x-show="activeTab === 'danger'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="profile-panel rounded-3xl border border-rose-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="border-b border-rose-100 pb-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-rose-100 text-rose-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-display text-xl font-bold text-rose-900">Hapus Akun Permanen</h2>
                                <p class="text-xs text-rose-600 sm:text-sm">Tindakan ini tidak dapat dibatalkan. Seluruh data akun akan dihapus dari server.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 rounded-2xl border border-rose-200/60 bg-rose-50/50 p-4 text-xs leading-relaxed text-rose-800 sm:text-sm">
                        <p class="font-bold">Ketentuan Penghapusan Akun:</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                            <li>Akun yang memiliki riwayat transaksi/booking aktif atau selesai tidak dapat dihapus demi kepatuhan audit.</li>
                            <li>Foto profil dan sesi login Anda akan langsung dihapus saat penghapusan berhasil.</li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini secara permanen? Tindakan ini TIDAK DAPAT dibatalkan.');" class="mt-6 space-y-5">
                        @csrf
                        @method('DELETE')

                        <div x-data="{ show: false }">
                            <label for="delete_password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                Konfirmasi Sandi Anda <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative mt-1.5">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="delete_password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                                       class="block w-full rounded-xl border border-rose-200 bg-rose-50/20 pl-11 pr-11 py-2.5 text-sm font-medium text-slate-800 transition focus:border-rose-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-rose-500/10"
                                       placeholder="Ketik kata sandi untuk verifikasi">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                                    <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="show" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end border-t border-rose-100 pt-5">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-6 py-2.5 text-xs font-bold text-white shadow-md shadow-rose-600/20 transition hover:bg-rose-700 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-rose-500/20">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Hapus Akun Saya</span>
                            </button>
                        </div>
                    </form>
                </div>

            </main>
        </div>
    </div>
</div>
@endsection

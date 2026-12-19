@extends('layouts.guest')

@section('title', config('app.name', 'Karsa Nirmala') . ' - Masuk & Daftar Akun')

@section('content')
    @php
        $openRegisterModal = ($showRegister ?? false)
            || request()->routeIs('register')
            || $errors->has('name')
            || $errors->has('password');
        $openForgotModal = session()->has('resetStatus')
            || $errors->getBag('forgotPassword')->any();
        $isLocalHostReset = app()->environment('local')
            && in_array(strtolower(request()->getHost()), ['localhost', '127.0.0.1', '::1'], true);
    @endphp

    <header class="kn-sticky-track sticky top-0 z-40">
        <div class="kn-editorial-container flex h-20 items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/karsa-nirmala-logo.png') }}"
                    alt="Logo Karsa Nirmala"
                    width="48"
                    height="48"
                    fetchpriority="high"
                    class="h-12 w-12 object-contain"
                >
                <span class="font-editorial text-xl font-semibold tracking-tight text-[#EEF5F1] sm:text-2xl">
                    Karsa Nirmala
                </span>
            </a>

            <a href="{{ route('how-it-works') }}" class="btn-ghost-neon">
                Cara Kerja
            </a>
        </div>
    </header>

    <main id="mainContent" class="flex flex-1 items-center py-12 sm:py-16">
        <div class="kn-editorial-container">
            <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16">

                {{-- Editorial Intro Column --}}
                <section aria-label="Pengantar Platform" class="space-y-6">
                    <p class="type-mono-sm text-[#8CFC6F]">Akses Ekosistem Karsa Nirmala</p>
                    <h1 class="type-headline-lg">
                        Kenali sampah, petakan tujuan, dukung ekonomi sirkular.
                    </h1>
                    <p class="type-body-lg">
                        Masuk ke akun Anda untuk memindai foto sampah, mencatat riwayat klasifikasi, berkonsultasi dengan Asisten Peri Nirmala, serta bertransaksi langsung dengan Bank Sampah di Surabaya.
                    </p>

                    <div class="grid gap-3 pt-2 sm:grid-cols-2">
                        <div class="kn-panel-low p-4">
                            <p class="type-mono-sm text-xs text-[#8CFC6F]">Pemindai &amp; Riwayat</p>
                            <p class="mt-1.5 text-sm text-[#A5ADA9]">Klasifikasi citra sampah dan penyimpanan riwayat per akun.</p>
                        </div>
                        <div class="kn-panel-low p-4">
                            <p class="type-mono-sm text-xs text-[#00E3FD]">GIS &amp; Marketplace</p>
                            <p class="mt-1.5 text-sm text-[#A5ADA9]">Peta 15 Bank Sampah Surabaya serta katalog produk daur ulang.</p>
                        </div>
                    </div>
                </section>

                {{-- Sign-in Panel --}}
                <section aria-labelledby="loginHeading" class="kn-feature-card">
                    <p class="type-mono-sm text-xs text-[#8CFC6F]">Sesi Pengguna</p>
                    <h2 id="loginHeading" class="font-editorial mt-2 text-3xl font-semibold text-[#EEF5F1] sm:text-4xl">
                        Masuk ke Akun
                    </h2>
                    <p class="mt-2 text-sm text-[#A5ADA9]">
                        Gunakan email terdaftar sebagai anggota atau pengelola Bank Sampah.
                    </p>

                    @if ($errors->getBag('login')->any() || ($errors->any() && !$openRegisterModal))
                        <div class="kn-alert-error mt-5 text-sm" role="alert">
                            <p class="font-semibold">Gagal masuk ke akun:</p>
                            <ul class="mt-1.5 list-inside list-disc space-y-1">
                                @foreach ($errors->getBag('login')->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="kn-alert-success mt-5 text-sm" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form id="loginForm" method="POST" action="{{ route('login.post') }}" class="mt-7 space-y-5">
                        @csrf

                        <div>
                            <label for="loginEmail" class="mb-2 block text-sm font-medium text-[#EEF5F1]">
                                Alamat Email
                            </label>
                            <input
                                id="loginEmail"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@contoh.com"
                                autocomplete="email"
                                required
                                class="kn-input"
                            >
                        </div>

                        <div>
                            <label for="loginPassword" class="mb-2 block text-sm font-medium text-[#EEF5F1]">
                                Kata Sandi
                            </label>
                            <input
                                id="loginPassword"
                                type="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                                class="kn-input"
                            >
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                            <label for="rememberMe" class="inline-flex min-h-[44px] items-center gap-2.5 text-[#A5ADA9]">
                                <input
                                    id="rememberMe"
                                    type="checkbox"
                                    name="remember"
                                    class="h-4 w-4 rounded border-[#6F7774] bg-[#0D1513] accent-[#8CFC6F]"
                                >
                                <span>Ingat sesi saya</span>
                            </label>

                            <button
                                type="button"
                                id="openForgotBtn"
                                class="min-h-[44px] px-1 text-sm font-medium text-[#8CFC6F] underline-offset-4 hover:underline"
                            >
                                Lupa kata sandi?
                            </button>
                        </div>

                        <button type="submit" id="loginSubmitBtn" class="btn-pill-neon w-full">
                            Masuk ke Karsa Nirmala
                        </button>
                    </form>

                    <div class="mt-7 border-t border-[#424947] pt-5 text-center text-sm text-[#A5ADA9]">
                        Belum memiliki akun?
                        <button
                            type="button"
                            id="openRegisterBtn"
                            class="ml-1 min-h-[44px] px-2 font-semibold text-[#8CFC6F] underline-offset-4 hover:underline"
                        >
                            Buat Akun Baru
                        </button>
                    </div>
                </section>

            </div>
        </div>
    </main>

    {{-- Register Dialog (Solid tonal surface honoring R-10 glass dose cap) --}}
    <div
        id="registerModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="registerModalTitle"
        class="{{ $openRegisterModal ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center bg-black/75 p-4 sm:p-6"
    >
        <div class="kn-panel max-h-[90vh] w-full max-w-lg overflow-y-auto p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="type-mono-sm text-xs text-[#8CFC6F]">Pendaftaran Anggota</p>
                    <h2 id="registerModalTitle" class="font-editorial mt-1 text-3xl font-semibold text-[#EEF5F1]">
                        Buat Akun Baru
                    </h2>
                </div>
                <button
                    type="button"
                    data-close-modal="registerModal"
                    aria-label="Tutup dialog pendaftaran"
                    class="btn-ghost-neon !min-h-[44px] !px-3.5 !py-2 text-xs"
                >
                    Tutup
                </button>
            </div>

            @if ($errors->any() && $openRegisterModal)
                <div class="kn-alert-error mt-5 text-sm" role="alert">
                    <p class="font-semibold">Gagal membuat akun:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="registerForm" method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="regName" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">
                        Nama Lengkap
                    </label>
                    <input
                        id="regName"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama lengkap Anda"
                        autocomplete="name"
                        required
                        class="kn-input"
                    >
                </div>

                <div>
                    <label for="regEmail" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">
                        Alamat Email
                    </label>
                    <input
                        id="regEmail"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@contoh.com"
                        autocomplete="email"
                        required
                        class="kn-input"
                    >
                </div>

                <div>
                    <label for="regPassword" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">
                        Kata Sandi (minimal 6 karakter)
                    </label>
                    <input
                        id="regPassword"
                        type="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        autocomplete="new-password"
                        minlength="6"
                        required
                        class="kn-input"
                    >
                </div>

                <div>
                    <label for="regPasswordConfirmation" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">
                        Konfirmasi Kata Sandi
                    </label>
                    <input
                        id="regPasswordConfirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Ketik ulang kata sandi"
                        autocomplete="new-password"
                        minlength="6"
                        required
                        class="kn-input"
                    >
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-pill-neon w-full">
                        Daftar &amp; Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Forgot Password Dialog --}}
    <div
        id="forgotModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="forgotModalTitle"
        class="{{ $openForgotModal ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center bg-black/75 p-4 sm:p-6"
    >
        <div class="kn-panel w-full max-w-md p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="type-mono-sm text-xs text-[#00E3FD]">Pemulihan Akses</p>
                    <h2 id="forgotModalTitle" class="font-editorial mt-1 text-3xl font-semibold text-[#EEF5F1]">
                        Atur Ulang Kata Sandi
                    </h2>
                </div>
                <button
                    type="button"
                    data-close-modal="forgotModal"
                    aria-label="Tutup dialog pemulihan kata sandi"
                    class="btn-ghost-neon !min-h-[44px] !px-3.5 !py-2 text-xs"
                >
                    Tutup
                </button>
            </div>

            <form id="forgotForm" method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf

                @if (session('resetStatus'))
                    <p class="kn-alert-success text-sm" role="status">
                        {{ session('resetStatus') }}
                    </p>
                @endif

                @if ($errors->getBag('forgotPassword')->any())
                    <div class="kn-alert-error text-sm" role="alert">
                        @foreach ($errors->getBag('forgotPassword')->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label for="forgotEmail" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">
                        Alamat Email Terdaftar
                    </label>
                    <input
                        id="forgotEmail"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="nama@contoh.com"
                        class="kn-input"
                    >
                </div>

                <button type="submit" class="btn-pill-neon w-full">
                    {{ $isLocalHostReset ? 'Continue to Reset Password' : 'Send Reset Link' }}
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const registerModal = document.getElementById('registerModal');
            const forgotModal = document.getElementById('forgotModal');
            const openRegisterBtn = document.getElementById('openRegisterBtn');
            const openForgotBtn = document.getElementById('openForgotBtn');

            const openDialog = (modal, focusSelector) => {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.querySelector(focusSelector)?.focus();
            };

            const closeDialog = (modal, returnTrigger) => {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                returnTrigger?.focus();
            };

            openRegisterBtn?.addEventListener('click', () => openDialog(registerModal, '#regName'));
            openForgotBtn?.addEventListener('click', () => openDialog(forgotModal, '#forgotEmail'));

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-close-modal');
                    if (targetId === 'registerModal') closeDialog(registerModal, openRegisterBtn);
                    if (targetId === 'forgotModal') closeDialog(forgotModal, openForgotBtn);
                });
            });

            [registerModal, forgotModal].forEach((modal) => {
                modal?.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeDialog(
                            modal,
                            modal === registerModal ? openRegisterBtn : openForgotBtn
                        );
                    }
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    if (registerModal && !registerModal.classList.contains('hidden')) {
                        closeDialog(registerModal, openRegisterBtn);
                    }
                    if (forgotModal && !forgotModal.classList.contains('hidden')) {
                        closeDialog(forgotModal, openForgotBtn);
                    }
                }
            });
        });
    </script>
    @endpush
@endsection

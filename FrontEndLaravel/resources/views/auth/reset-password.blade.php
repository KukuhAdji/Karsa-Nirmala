@extends('layouts.guest')

@section('title', 'Atur Ulang Kata Sandi - ' . config('app.name', 'Karsa Nirmala'))

@section('content')
    <main id="mainContent" class="flex min-h-screen flex-1 items-center justify-center p-6">
        <section class="kn-feature-card w-full max-w-md">
            <p class="type-mono-sm text-xs text-[#00E3FD]">Pemulihan Kata Sandi</p>
            <h1 class="font-editorial mt-2 text-3xl font-semibold text-[#EEF5F1]">
                Choose a new password
            </h1>
            <p class="mt-2 text-sm text-[#A5ADA9]">
                Masukkan email akun Anda serta kata sandi baru yang ingin digunakan.
            </p>

            @if ($errors->getBag('resetPassword')->any())
                <div class="kn-alert-error mt-5 text-sm" role="alert">
                    @foreach ($errors->getBag('resetPassword')->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        required
                        autocomplete="email"
                        class="kn-input"
                    >
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Kata Sandi Baru</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        class="kn-input"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Konfirmasi Kata Sandi Baru</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        minlength="6"
                        autocomplete="new-password"
                        class="kn-input"
                    >
                </div>

                <button type="submit" class="btn-pill-neon mt-2 w-full">
                    Simpan Kata Sandi Baru
                </button>
            </form>

            <div class="mt-6 border-t border-[#424947] pt-4 text-center">
                <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-[#8CFC6F] hover:underline">
                    Kembali ke halaman masuk
                </a>
            </div>
        </section>
    </main>
@endsection

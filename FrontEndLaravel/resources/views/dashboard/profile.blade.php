@extends('layouts.app')

@section('title', 'Pengaturan Profil - Karsa Nirmala')

@section('content')
@php
    $user = Auth::user();
    $userName = $user?->name ?? 'Pengguna';
    $initials = collect(preg_split('/\s+/', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'KN';
    $avatarPath = $user?->avatar ? storage_path('app/public/' . $user->avatar) : null;
    $hasAvatar = $avatarPath && file_exists($avatarPath);
@endphp

<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <p class="type-mono-sm text-xs text-[#8CFC6F]">Identitas Akun</p>
        <h1 class="type-headline-md mt-2">Pengaturan Profil</h1>
        <p class="type-body-md mt-1">Perbarui nama tampilan, alamat email, atau kata sandi akun Anda.</p>
    </div>

    <section class="kn-feature-card">
        <div class="flex flex-wrap items-center gap-5 border-b border-[#424947] pb-6">
            @if ($hasAvatar)
                <img
                    src="{{ asset('storage/' . $user->avatar) }}"
                    alt="Foto profil {{ $userName }}"
                    width="88"
                    height="88"
                    class="h-22 w-22 rounded-full border border-[#8CFC6F]/50 object-cover"
                >
            @else
                <span
                    aria-hidden="true"
                    class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border border-[#8CFC6F]/50 bg-[#18211F] font-editorial text-2xl font-semibold text-[#8CFC6F]"
                >
                    {{ $initials }}
                </span>
            @endif

            <div class="min-w-0">
                <h2 class="font-editorial truncate text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                    {{ $userName }}
                </h2>
                <p class="mt-1 truncate text-sm text-[#A5ADA9]">
                    {{ $user?->email ?? 'email@example.com' }}
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="kn-alert-success mt-6 text-sm font-medium" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="kn-alert-error mt-6 text-sm" role="alert">
                <p class="font-semibold">Profil belum dapat diperbarui:</p>
                <ul class="mt-1.5 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-[#EEF5F1]">
                    Nama Lengkap
                </label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', Auth::user()->name) }}"
                    autocomplete="name"
                    required
                    class="kn-input"
                >
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-[#EEF5F1]">
                    Alamat Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', Auth::user()->email) }}"
                    autocomplete="email"
                    required
                    class="kn-input"
                >
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-[#EEF5F1]">
                    Kata Sandi Baru
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    minlength="8"
                    placeholder="Kosongkan bila tidak ingin mengubah kata sandi"
                    class="kn-input"
                >
                <p class="mt-1.5 text-xs text-[#A5ADA9]">
                    Biarkan kosong untuk mempertahankan kata sandi saat ini. Gunakan minimal 8 karakter bila ingin menggantinya.
                </p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-[#EEF5F1]">
                    Konfirmasi Kata Sandi Baru
                </label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    minlength="8"
                    placeholder="Ketik ulang kata sandi baru"
                    class="kn-input"
                >
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-pill-neon">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </section>
</div>
@endsection

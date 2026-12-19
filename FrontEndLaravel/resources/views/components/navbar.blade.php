@php
    $currentUser = Auth::user();
    $userName = $currentUser?->name ?? 'Pengguna';
    $isBankAdmin = $currentUser?->role === 'admin_bank_sampah';
    $profileHref = $isBankAdmin ? route('admin.bank-sampah.dashboard') : route('profile');
    $roleLabel = $isBankAdmin ? 'Admin Bank Sampah' : 'Anggota';
    $initials = collect(preg_split('/\s+/', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'KN';
    $avatarStoragePath = $currentUser?->avatar ? storage_path('app/public/' . $currentUser->avatar) : null;
    $hasStoredAvatar = $avatarStoragePath && file_exists($avatarStoragePath);
@endphp

<header class="kn-sticky-track sticky top-0 z-30 lg:rounded-full lg:border lg:border-[#8CFC6F]/20">
    <div class="flex h-16 items-center justify-between gap-3 px-4 sm:h-20 sm:px-6">

        {{-- Left: Menu Toggle + Brand --}}
        <div class="flex min-w-0 flex-1 items-center gap-3 sm:gap-4">
            <button
                id="sidebarToggle"
                type="button"
                aria-label="Buka atau tutup menu navigasi"
                aria-expanded="false"
                aria-controls="mobileSidebar"
                class="inline-flex h-11 min-w-[44px] items-center justify-center gap-2 rounded-full border border-[#6F7774] bg-[#0D1513] px-3.5 text-[#EEF5F1] transition hover:border-[#8CFC6F] hover:bg-[#18211F]"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span class="hidden text-xs font-medium tracking-wide text-[#A5ADA9] sm:inline">Menu</span>
            </button>

            <a href="{{ $isBankAdmin ? route('admin.bank-sampah.dashboard') : route('dashboard') }}"
               class="flex min-w-0 items-center gap-3 rounded-xl py-1 pr-2">
                <img
                    src="{{ asset('images/karsa-nirmala-logo.png') }}"
                    alt="Logo Karsa Nirmala"
                    width="48"
                    height="48"
                    class="h-11 w-11 shrink-0 object-contain sm:h-12 sm:w-12"
                >
                <div class="min-w-0 leading-tight">
                    <span class="font-editorial block truncate text-lg font-semibold tracking-tight text-[#EEF5F1] sm:text-2xl">
                        Karsa Nirmala
                    </span>
                    <span class="type-mono-sm hidden truncate text-[11px] text-[#A5ADA9] md:block">
                        Pengelolaan Sampah &middot; Ekonomi Sirkular
                    </span>
                </div>
            </a>
        </div>

        {{-- Right: Account Chip --}}
        <div class="flex shrink-0 items-center gap-2.5">
            <a
                href="{{ $profileHref }}"
                aria-label="Buka pengaturan akun {{ $userName }}"
                class="inline-flex min-h-[44px] items-center gap-3 rounded-full border border-[#6F7774] bg-[#0D1513] px-2.5 py-1.5 transition hover:border-[#8CFC6F] hover:bg-[#18211F] sm:pr-4"
            >
                @if ($hasStoredAvatar)
                    <img
                        src="{{ asset('storage/' . $currentUser->avatar) }}"
                        alt="Foto profil {{ $userName }}"
                        width="36"
                        height="36"
                        class="h-9 w-9 rounded-full border border-[#8CFC6F]/40 object-cover"
                    >
                @else
                    <span
                        aria-hidden="true"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#8CFC6F]/45 bg-[#18211F] font-mono-telemetry text-xs font-medium text-[#8CFC6F]"
                    >
                        {{ $initials }}
                    </span>
                @endif

                <span class="hidden text-left leading-tight md:block">
                    <span class="block max-w-[160px] truncate text-sm font-medium text-[#EEF5F1]">
                        {{ $userName }}
                    </span>
                    <span class="block text-xs text-[#A5ADA9]">
                        {{ $roleLabel }}
                    </span>
                </span>
            </a>
        </div>

    </div>
</header>

@php
    $isDashboard = request()->routeIs('dashboard');
    $isScanner = request()->routeIs('scanner');
    $isHistory = request()->routeIs('scanner.history*');
    $isBankSampah = request()->routeIs('bank-sampah');
    $isMarketplace = request()->routeIs('marketplace*');
    $isChatbot = request()->routeIs('chatbot');
    $isProfile = request()->routeIs('profile');

    $isAdminBank = request()->routeIs('admin.bank-sampah.dashboard');
    $isAdminCatalog = request()->routeIs(['admin.bank-sampah.catalog.*', 'admin.bank-sampah.orders']);
    $isBankSampahAdmin = auth()->user()?->role === 'admin_bank_sampah';

    $navLinkClass = fn (bool $active): string => $active
        ? 'flex min-h-[48px] items-center gap-3.5 rounded-full border border-[#8CFC6F] bg-[#8CFC6F] px-4 py-2.5 font-semibold text-[#0C5F00] transition'
        : 'flex min-h-[48px] items-center gap-3.5 rounded-full border border-transparent px-4 py-2.5 font-normal text-[#EEF5F1] transition hover:border-[#424947] hover:bg-[#18211F]';

    $navIconWrapClass = fn (bool $active): string => $active
        ? 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0C5F00]/15 text-[#0C5F00]'
        : 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#18211F] text-[#8CFC6F]';
@endphp

<aside class="flex h-full min-h-[calc(100vh-1rem)] w-full max-w-xs flex-col overflow-hidden rounded-[28px] border border-[#424947] bg-[#0D1513] shadow-[0_24px_60px_rgba(0,0,0,0.65)]">
    {{-- Brand Header --}}
    <div class="flex h-24 items-center gap-3 border-b border-[#424947] px-5">
        <img
            src="{{ asset('images/karsa-nirmala-logo.png') }}"
            alt="Logo Karsa Nirmala"
            width="52"
            height="52"
            class="h-13 w-13 shrink-0 object-contain"
        >
        <div class="min-w-0 flex-1">
            <p class="font-editorial truncate text-xl font-semibold tracking-tight text-[#EEF5F1]">
                Karsa Nirmala
            </p>
            <p class="mt-0.5 text-xs leading-snug text-[#A5ADA9]">
                Sistem Cerdas Pengelolaan Sampah
            </p>
        </div>
    </div>

    {{-- Navigation Items --}}
    <div class="sidebar-scroll flex-1 overflow-y-auto p-4">
        @if ($isBankSampahAdmin)
            <p class="type-mono-sm mb-3 px-3 text-[11px] text-[#A5ADA9]">
                Panel Bank Sampah
            </p>

            <nav aria-label="Menu Admin Bank Sampah" class="space-y-1.5">
                <a href="{{ route('admin.bank-sampah.dashboard') }}"
                   @if($isAdminBank) aria-current="page" @endif
                   class="{{ $navLinkClass($isAdminBank) }}">
                    <span class="{{ $navIconWrapClass($isAdminBank) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18" />
                            <path d="M5 21V7l7-4 7 4v14" />
                            <path d="M9 11h6" />
                            <path d="M9 15h6" />
                        </svg>
                    </span>
                    <span class="text-sm">Kelola Bank Sampah</span>
                </a>

                <a href="{{ route('admin.bank-sampah.catalog.index') }}"
                   @if($isAdminCatalog) aria-current="page" @endif
                   class="{{ $navLinkClass($isAdminCatalog) }}">
                    <span class="{{ $navIconWrapClass($isAdminCatalog) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                            <path d="M3 6h18" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                    </span>
                    <span class="text-sm">Kelola Marketplace</span>
                </a>

                <a href="{{ route('chatbot') }}"
                   @if($isChatbot) aria-current="page" @endif
                   class="{{ $navLinkClass($isChatbot) }}">
                    <span class="{{ $navIconWrapClass($isChatbot) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </span>
                    <span class="text-sm">Asisten Nirmala</span>
                </a>

                <div class="my-4 border-t border-[#424947]"></div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="flex min-h-[48px] w-full items-center gap-3.5 rounded-full border border-transparent px-4 py-2.5 text-left text-sm font-medium text-[#FFD2C8] transition hover:border-[#FF7351]/50 hover:bg-[#B92902]/20"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#B92902]/25 text-[#FF7351]" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                        </span>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        @else
            <p class="type-mono-sm mb-3 px-3 text-[11px] text-[#A5ADA9]">
                Navigasi Utama
            </p>

            <nav aria-label="Menu Utama" class="space-y-1.5">
                <a href="{{ route('dashboard') }}"
                   @if($isDashboard) aria-current="page" @endif
                   class="{{ $navLinkClass($isDashboard) }}">
                    <span class="{{ $navIconWrapClass($isDashboard) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9.5L12 3l9 6.5v11a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1V15H10v6.5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-11z" />
                        </svg>
                    </span>
                    <span class="text-sm">Dashboard</span>
                </a>

                <a href="{{ route('scanner') }}"
                   @if($isScanner) aria-current="page" @endif
                   class="{{ $navLinkClass($isScanner) }}">
                    <span class="{{ $navIconWrapClass($isScanner) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                            <circle cx="12" cy="13" r="3" />
                        </svg>
                    </span>
                    <span class="text-sm">Pemindai Sampah</span>
                </a>

                <a href="{{ route('scanner.history') }}"
                   @if($isHistory) aria-current="page" @endif
                   class="{{ $navLinkClass($isHistory) }}">
                    <span class="{{ $navIconWrapClass($isHistory) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <polyline points="12 7 12 12 15 15" />
                        </svg>
                    </span>
                    <span class="text-sm">Riwayat Scan</span>
                </a>

                <a href="{{ route('bank-sampah') }}"
                   @if($isBankSampah) aria-current="page" @endif
                   class="{{ $navLinkClass($isBankSampah) }}">
                    <span class="{{ $navIconWrapClass($isBankSampah) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6l4-1 5 2 5-2 4 1v12l-4 1-5-2-5 2-4-1V6z" />
                            <path d="M8 5v12" />
                            <path d="M16 5v12" />
                        </svg>
                    </span>
                    <span class="text-sm">Peta GIS Bank Sampah</span>
                </a>

                <a href="{{ route('marketplace') }}"
                   @if($isMarketplace) aria-current="page" @endif
                   class="{{ $navLinkClass($isMarketplace) }}">
                    <span class="{{ $navIconWrapClass($isMarketplace) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                    </span>
                    <span class="text-sm">Marketplace</span>
                </a>

                <a href="{{ route('chatbot') }}"
                   @if($isChatbot) aria-current="page" @endif
                   class="{{ $navLinkClass($isChatbot) }}">
                    <span class="{{ $navIconWrapClass($isChatbot) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </span>
                    <span class="text-sm">Asisten Nirmala</span>
                </a>

                <div class="my-4 border-t border-[#424947]"></div>

                <p class="type-mono-sm mb-2 px-3 text-[11px] text-[#A5ADA9]">
                    Akun &amp; Sesi
                </p>

                <a href="{{ route('profile') }}"
                   @if($isProfile) aria-current="page" @endif
                   class="{{ $navLinkClass($isProfile) }}">
                    <span class="{{ $navIconWrapClass($isProfile) }}" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </span>
                    <span class="text-sm">Profil Akun</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="flex min-h-[48px] w-full items-center gap-3.5 rounded-full border border-transparent px-4 py-2.5 text-left text-sm font-medium text-[#FFD2C8] transition hover:border-[#FF7351]/50 hover:bg-[#B92902]/20"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#B92902]/25 text-[#FF7351]" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                        </span>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        @endif
    </div>
</aside>

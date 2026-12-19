@extends('layouts.app')

@section('title', 'Marketplace Daur Ulang - Karsa Nirmala')

@section('content')
@php
    $categories = collect($products)
        ->pluck('category')
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="mx-auto max-w-[1160px] space-y-6">

    {{-- Header & Pesanan Saya Action --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Ekonomi Sirkular</p>
            <h1 class="type-headline-md mt-2">Marketplace</h1>
            <p class="type-body-md mt-1">Belanja produk hasil olahan daur ulang langsung dari Bank Sampah mitra.</p>
        </div>

        <a href="{{ route('marketplace.orders') }}" class="btn-outline-neon !min-h-[46px] !px-5 !py-2.5 !text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M8 6h13" />
                <path d="M8 12h13" />
                <path d="M8 18h13" />
                <path d="M3 6h.01" />
                <path d="M3 12h.01" />
                <path d="M3 18h.01" />
            </svg>
            <span>Pesanan Saya</span>
        </a>
    </div>

    {{-- Real Working Filter & Sort Bar (zero placebo controls, R-26) --}}
    @if (count($products) > 0)
        <section aria-label="Pencarian dan penyaringan produk" class="kn-panel p-4 sm:p-5">
            <div class="grid gap-4 md:grid-cols-[1.4fr_1fr_1fr_auto] md:items-end">
                <div>
                    <label for="marketplaceSearch" class="mb-1.5 block text-xs font-medium text-[#A5ADA9]">
                        Cari Produk atau Bank Sampah
                    </label>
                    <input
                        id="marketplaceSearch"
                        type="search"
                        placeholder="Ketik nama produk atau bank sampah..."
                        class="kn-input !min-h-[44px]"
                    >
                </div>

                <div>
                    <label for="marketplaceCategoryFilter" class="mb-1.5 block text-xs font-medium text-[#A5ADA9]">
                        Kategori
                    </label>
                    <select id="marketplaceCategoryFilter" class="kn-select !min-h-[44px]">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ mb_strtolower($category) }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="marketplaceSort" class="mb-1.5 block text-xs font-medium text-[#A5ADA9]">
                        Urutkan
                    </label>
                    <select id="marketplaceSort" class="kn-select !min-h-[44px]">
                        <option value="newest">Terbaru</option>
                        <option value="low-high">Harga Termurah</option>
                        <option value="high-low">Harga Termahal</option>
                    </select>
                </div>

                <button id="marketplaceResetBtn" type="button" class="btn-ghost-neon !min-h-[44px]">
                    Reset
                </button>
            </div>
        </section>
    @endif

    {{-- Products Grid --}}
    <div id="marketplaceGrid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($products as $index => $product)
            <article
                class="kn-feature-card kn-reveal !p-5 flex flex-col marketplace-card"
                data-name="{{ mb_strtolower($product['name'] . ' ' . $product['bank_sampah'] . ' ' . $product['description']) }}"
                data-category="{{ mb_strtolower($product['category']) }}"
                data-price="{{ (int) $product['price'] }}"
                data-order="{{ $index }}"
            >
                <div class="kn-media-frame relative h-48">
                    <img
                        src="{{ $product['image'] }}"
                        alt="{{ $product['name'] }}"
                        width="480"
                        height="320"
                        loading="lazy"
                        class="h-full w-full object-cover"
                    >
                    <div class="absolute left-3 top-3">
                        <span class="kn-badge bg-[#09100E]/90">
                            {{ $product['stock'] }} tersedia
                        </span>
                    </div>
                    <div class="absolute bottom-3 left-3">
                        <span class="kn-badge kn-badge--cyan bg-[#09100E]/90">
                            {{ $product['category'] }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 flex flex-1 flex-col space-y-3">
                    <p class="type-mono-sm truncate text-[11px] text-[#A5ADA9]">
                        {{ $product['bank_sampah'] }}
                    </p>

                    <h2 class="font-editorial line-clamp-2 text-2xl font-semibold leading-snug text-[#EEF5F1]">
                        {{ $product['name'] }}
                    </h2>

                    <p class="line-clamp-2 text-sm leading-relaxed text-[#A5ADA9]">
                        {{ $product['description'] ?: 'Produk hasil daur ulang Bank Sampah.' }}
                    </p>

                    <p class="font-editorial pt-1 text-2xl font-semibold text-[#8CFC6F]">
                        Rp {{ number_format($product['price'], 0, ',', '.') }}
                    </p>

                    <div class="mt-auto grid grid-cols-2 gap-2.5 pt-3">
                        <a
                            href="{{ route('marketplace.product', $product['id']) }}"
                            class="btn-ghost-neon !min-h-[44px] !px-3 !py-2 !text-xs"
                        >
                            Lihat Detail
                        </a>
                        <a
                            href="{{ route('marketplace.product', $product['id']) }}#buy"
                            class="btn-pill-neon !min-h-[44px] !px-3 !py-2 !text-xs"
                        >
                            Beli Produk
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="kn-panel col-span-full p-10 text-center">
                <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">Belum ada produk marketplace</h2>
                <p class="mt-2 text-sm text-[#A5ADA9]">Produk dari Bank Sampah akan tampil di sini setelah ditambahkan ke katalog.</p>
            </div>
        @endforelse
    </div>

    <div id="marketplaceFilterEmpty" class="kn-panel hidden p-10 text-center">
        <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">Tidak ada produk yang cocok dengan filter</h2>
        <p class="mt-2 text-sm text-[#A5ADA9]">Ubah kata kunci pencarian atau pilih kategori lain untuk menampilkan produk.</p>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('marketplaceSearch');
        const categorySelect = document.getElementById('marketplaceCategoryFilter');
        const sortSelect = document.getElementById('marketplaceSort');
        const resetBtn = document.getElementById('marketplaceResetBtn');
        const grid = document.getElementById('marketplaceGrid');
        const emptyFiltered = document.getElementById('marketplaceFilterEmpty');

        if (!grid || !searchInput) return;

        const cards = Array.from(grid.querySelectorAll('.marketplace-card'));

        const applyFilters = () => {
            const query = searchInput.value.trim().toLowerCase();
            const category = categorySelect.value.trim().toLowerCase();
            const sortBy = sortSelect.value;

            const sorted = [...cards].sort((a, b) => {
                const priceA = Number(a.dataset.price || 0);
                const priceB = Number(b.dataset.price || 0);
                const orderA = Number(a.dataset.order || 0);
                const orderB = Number(b.dataset.order || 0);

                if (sortBy === 'low-high') return priceA - priceB;
                if (sortBy === 'high-low') return priceB - priceA;
                return orderA - orderB;
            });

            let visibleCount = 0;

            sorted.forEach((card) => {
                const matchesQuery = !query || (card.dataset.name || '').includes(query);
                const matchesCategory = !category || (card.dataset.category || '') === category;
                const show = matchesQuery && matchesCategory;

                card.classList.toggle('hidden', !show);
                grid.appendChild(card);

                if (show) {
                    card.classList.add('is-visible');
                    visibleCount += 1;
                }
            });

            emptyFiltered?.classList.toggle('hidden', visibleCount > 0 || cards.length === 0);
        };

        searchInput.addEventListener('input', applyFilters);
        categorySelect.addEventListener('change', applyFilters);
        sortSelect.addEventListener('change', applyFilters);
        resetBtn?.addEventListener('click', () => {
            searchInput.value = '';
            categorySelect.value = '';
            sortSelect.value = 'newest';
            applyFilters();
        });
    });
</script>
@endpush
@endsection

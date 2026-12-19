@extends('layouts.app')

@section('title', 'Kelola Katalog Marketplace - Karsa Nirmala')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Panel Pengelola Bank Sampah</p>
                <h1 class="type-headline-md mt-2">Kelola Katalog Marketplace</h1>
                <p class="type-body-md mt-1">
                    Kelola produk daur ulang dan kode pembayaran QRIS atas nama {{ $bankSampah->name }}.
                </p>
            </div>
            <a href="{{ route('admin.bank-sampah.orders') }}" class="btn-outline-neon !min-h-[46px] !px-5 !py-2.5 !text-sm">
                Lihat Form Pembelian ({{ $orders->count() }})
            </a>
        </div>

        @if (session('success'))
            <div class="kn-alert-success text-sm font-medium" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="kn-alert-error text-sm" role="alert">
                <p class="font-semibold">Periksa kembali data produk:</p>
                <ul class="mt-1.5 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- QRIS Upload Card --}}
        <section class="kn-feature-card">
            <p class="type-mono-sm text-xs text-[#00E3FD]">Metode Pembayaran Unit</p>
            <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1]">QRIS Pembayaran</h2>
            <p class="mt-1 text-sm text-[#A5ADA9]">Unggah gambar QRIS resmi yang ditampilkan kepada pembeli saat memesan produk unit Anda.</p>

            <form method="POST" action="{{ route('admin.bank-sampah.qris.update') }}" enctype="multipart/form-data" class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <label for="qris_image" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Berkas Gambar QRIS</label>
                    <input
                        id="qris_image"
                        name="qris_image"
                        type="file"
                        required
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="kn-input file:mr-3 file:rounded-full file:border-0 file:bg-[#8CFC6F] file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-[#0C5F00]"
                    >
                    <p class="mt-1.5 text-xs text-[#A5ADA9]">Format JPG, PNG, atau WebP (maksimal 5 MB).</p>
                </div>

                @if ($bankSampah->qris_image)
                    <img
                        src="{{ \App\Support\PublicStorage::url($bankSampah->qris_image) }}"
                        alt="QRIS {{ $bankSampah->name }}"
                        width="96"
                        height="96"
                        class="h-24 w-24 rounded-xl bg-white p-1.5 object-contain"
                    >
                @endif

                <button type="submit" class="btn-pill-neon shrink-0 !min-h-[48px] !px-6 !text-sm">
                    Simpan QRIS
                </button>
            </form>
        </section>

        {{-- Add New Product --}}
        <section class="kn-panel p-6 sm:p-7">
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Entri Katalog Baru</p>
            <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1]">Tambah Produk</h2>

            <form method="POST" action="{{ route('admin.bank-sampah.catalog.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 md:grid-cols-2">
                @csrf
                @include('admin_banksampah.partials.product-fields', ['product' => null, 'prefix' => 'new-'])
                <div class="pt-2 md:col-span-2">
                    <button type="submit" class="btn-pill-neon !min-h-[48px] !px-6 !text-sm">
                        Tambah ke Katalog
                    </button>
                </div>
            </form>
        </section>

        {{-- Existing Products --}}
        <section class="space-y-4">
            <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">
                Produk Saya ({{ $products->count() }})
            </h2>

            @forelse ($products as $product)
                <div class="kn-panel p-6 sm:p-7">
                    <form method="POST" action="{{ route('admin.bank-sampah.catalog.update', $product) }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                        @csrf
                        @method('PUT')
                        @include('admin_banksampah.partials.product-fields', ['product' => $product, 'prefix' => 'prod-' . $product->id . '-'])
                        <div class="flex flex-wrap gap-2 pt-2 md:col-span-2">
                            <button type="submit" class="btn-pill-neon !min-h-[46px] !px-5 !py-2.5 !text-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.bank-sampah.catalog.destroy', $product) }}" class="mt-3" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger-neon">
                            Hapus Produk
                        </button>
                    </form>
                </div>
            @empty
                <div class="kn-panel p-10 text-center text-sm text-[#A5ADA9]">
                    Belum ada produk di katalog Bank Sampah Anda. Gunakan formulir Tambah Produk di atas untuk menerbitkan produk pertama.
                </div>
            @endforelse
        </section>
    </div>
@endsection

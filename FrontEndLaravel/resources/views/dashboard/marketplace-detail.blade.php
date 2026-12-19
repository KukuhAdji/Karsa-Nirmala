@extends('layouts.app')

@section('title', $product->name . ' - Marketplace Karsa Nirmala')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <a href="{{ route('marketplace') }}" class="btn-ghost-neon !min-h-[44px] !px-4 !py-2 !text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
                <path d="M9 12h12" />
            </svg>
            <span>Kembali ke Marketplace</span>
        </a>

        @if (session('success'))
            <div class="kn-alert-success text-sm font-medium" role="status">{{ session('success') }}</div>
        @endif

        <section class="kn-feature-card grid gap-8 md:grid-cols-2">
            <div class="kn-media-frame min-h-80">
                <img
                    src="{{ $product->image ? (preg_match('/^https?:\/\//i', $product->image) ? $product->image : asset('storage/' . $product->image)) : asset('images/karsa-nirmala-logo.png') }}"
                    alt="{{ $product->name }}"
                    width="640"
                    height="480"
                    class="h-full min-h-80 w-full object-cover"
                >
            </div>

            <div class="flex flex-col justify-center">
                <div>
                    <span class="kn-badge kn-badge--cyan">{{ $product->category ?: 'Produk daur ulang' }}</span>
                </div>
                <h1 class="type-headline-md mt-4">{{ $product->name }}</h1>
                <p class="type-mono-sm mt-2 text-xs text-[#A5ADA9]">{{ $product->bankSampah->name }}</p>
                <p class="font-editorial mt-6 text-3xl font-semibold text-[#8CFC6F]">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
                <p class="type-body-md mt-4">
                    {{ $product->description ?: 'Tidak ada deskripsi produk.' }}
                </p>
                <div class="mt-5">
                    @if ($product->stock > 0)
                        <span class="kn-badge kn-badge--primary">{{ $product->stock }} tersedia</span>
                    @else
                        <span class="kn-badge kn-badge--error">Stok habis</span>
                    @endif
                </div>
            </div>
        </section>

        @if ($product->stock > 0)
            <section id="buy" class="kn-panel p-6 sm:p-8">
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Formulir Pemesanan</p>
                <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">Beli Produk</h2>
                <p class="mt-1 text-sm text-[#A5ADA9]">
                    Transfer sesuai nominal pesanan melalui QRIS Bank Sampah, lengkapi data pengiriman, lalu unggah bukti pembayaran.
                </p>

                <form method="POST" action="{{ route('marketplace.product.buy', $product) }}" enctype="multipart/form-data" class="mt-6 grid gap-5 md:grid-cols-2">
                    @csrf

                    <div class="kn-panel-low p-5 text-center md:col-span-2">
                        <h3 class="font-editorial text-xl font-semibold text-[#EEF5F1]">
                            QRIS {{ $product->bankSampah->name }}
                        </h3>
                        @if ($product->bankSampah->qris_image)
                            <img
                                src="{{ asset('storage/' . $product->bankSampah->qris_image) }}"
                                alt="QRIS {{ $product->bankSampah->name }}"
                                width="280"
                                height="280"
                                class="mx-auto mt-4 max-h-72 rounded-xl bg-white p-2.5 object-contain"
                            >
                        @else
                            <p class="mt-3 rounded-xl border border-[#424947] bg-[#131B19] px-4 py-6 text-sm text-[#A5ADA9]">
                                QRIS belum diunggah oleh Bank Sampah ini. Silakan hubungi Bank Sampah terkait sebelum melanjutkan pembayaran.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="customer_name" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Nama penerima</label>
                        <input id="customer_name" name="customer_name" required value="{{ old('customer_name', auth()->user()->name) }}" class="kn-input">
                    </div>

                    <div>
                        <label for="customer_phone" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Nomor telepon</label>
                        <input id="customer_phone" name="customer_phone" required value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" class="kn-input">
                    </div>

                    <div>
                        <label for="quantity" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Jumlah</label>
                        <input id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" required value="{{ old('quantity', 1) }}" class="kn-input">
                    </div>

                    <div class="md:col-span-2">
                        <label for="shipping_address" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Alamat pengiriman</label>
                        <textarea id="shipping_address" name="shipping_address" rows="3" required placeholder="Nama jalan, nomor rumah, kecamatan, kota..." class="kn-textarea">{{ old('shipping_address') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="payment_proof" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">
                            Bukti pembayaran <span class="text-[#FF7351]">*</span>
                        </label>
                        <input
                            id="payment_proof"
                            name="payment_proof"
                            type="file"
                            required
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="kn-input file:mr-3 file:rounded-full file:border-0 file:bg-[#8CFC6F] file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-[#0C5F00]"
                        >
                        <p class="mt-1.5 text-xs text-[#A5ADA9]">Wajib diunggah sebelum pesanan dikirim. Format JPG, PNG, atau WebP (maksimal 5 MB).</p>
                    </div>

                    @if ($errors->any())
                        <div class="kn-alert-error text-sm md:col-span-2" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <div class="md:col-span-2">
                        <button type="submit" class="btn-pill-neon w-full">
                            Kirim Pesanan &amp; Bukti Pembayaran
                        </button>
                    </div>
                </form>
            </section>
        @endif
    </div>
@endsection

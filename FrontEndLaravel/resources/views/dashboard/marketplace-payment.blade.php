@extends('layouts.app')

@section('title', 'Status Pembayaran Pesanan - Karsa Nirmala')

@section('content')
    @if ($order->payment_proof)
        <div class="mx-auto flex min-h-[62vh] max-w-3xl items-center justify-center py-8">
            <section class="kn-feature-card w-full text-center" role="status">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#8CFC6F]/50 bg-[#18211F] text-[#8CFC6F]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>

                <p class="type-mono-sm mt-6 text-xs text-[#8CFC6F]">Bukti pembayaran berhasil diterima</p>
                <h1 class="type-headline-md mx-auto mt-3 max-w-xl">
                    Pembayaran Anda telah terkirim
                </h1>
                <p class="type-body-md mx-auto mt-3 max-w-lg">
                    Silakan tunggu konfirmasi dari bank sampah. Status pesanan akan diperbarui setelah pembayaran selesai diperiksa.
                </p>

                <div class="kn-panel-low mx-auto mt-8 grid max-w-md grid-cols-2 divide-x divide-[#424947] px-4 py-4 text-left">
                    <div class="pr-4">
                        <p class="text-xs text-[#A5ADA9]">Nomor pesanan</p>
                        <p class="mt-1 font-semibold text-[#EEF5F1]">#{{ $order->id }}</p>
                    </div>
                    <div class="pl-4">
                        <p class="text-xs text-[#A5ADA9]">Total pembayaran</p>
                        <p class="mt-1 font-semibold text-[#8CFC6F]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('marketplace.orders') }}" class="btn-pill-neon !min-h-[46px] !px-6 !py-2.5 !text-sm">
                        Lihat Status Pesanan
                    </a>
                    <a href="{{ route('marketplace') }}" class="btn-ghost-neon !min-h-[46px] !px-6 !py-2.5 !text-sm">
                        Kembali ke Marketplace
                    </a>
                </div>
            </section>
        </div>
    @else
        <div class="mx-auto max-w-4xl space-y-6">
            <a href="{{ route('marketplace.product', $order->product) }}" class="btn-ghost-neon !min-h-[44px] !px-4 !py-2 !text-sm">
                Kembali ke detail produk
            </a>

            @if (session('success'))
                <div class="kn-alert-success text-sm font-medium" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="kn-alert-error text-sm" role="alert">{{ $errors->first() }}</div>
            @endif

            <section class="kn-feature-card">
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Pesanan berhasil dibuat</p>
                <h1 class="type-headline-md mt-2">Konfirmasi Pembayaran</h1>
                <p class="mt-2 text-sm text-[#A5ADA9]">
                    Silakan bayar sesuai total pesanan melalui QRIS milik {{ $order->product->bankSampah->name }}, lalu unggah bukti pembayarannya.
                </p>

                <div class="mt-6 grid gap-6 md:grid-cols-2">
                    <div class="kn-panel-low p-5">
                        <h2 class="font-editorial text-xl font-semibold text-[#EEF5F1]">Ringkasan Pesanan</h2>
                        <div class="mt-4 space-y-2.5 text-sm">
                            <div class="flex justify-between gap-4">
                                <span class="text-[#A5ADA9]">Produk</span>
                                <span class="text-right font-medium text-[#EEF5F1]">{{ $order->product->name }}</span>
                            </div>
                            <div class="flex justify-between gap-4">
                                <span class="text-[#A5ADA9]">Jumlah</span>
                                <span class="font-medium text-[#EEF5F1]">{{ $order->quantity }}</span>
                            </div>
                            <div class="flex justify-between gap-4 border-t border-[#424947] pt-3">
                                <span class="font-semibold text-[#EEF5F1]">Total</span>
                                <span class="font-semibold text-[#8CFC6F]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="kn-panel-low p-5 text-center">
                        <h2 class="font-editorial text-xl font-semibold text-[#EEF5F1]">QRIS Pembayaran</h2>
                        @if ($order->product->bankSampah->qris_image)
                            <img
                                src="{{ \App\Support\PublicStorage::url($order->product->bankSampah->qris_image) }}"
                                alt="QRIS {{ $order->product->bankSampah->name }}"
                                width="256"
                                height="256"
                                class="mx-auto mt-4 max-h-64 rounded-xl bg-white p-2.5 object-contain"
                            >
                        @else
                            <div class="mt-4 rounded-xl border border-[#424947] bg-[#131B19] px-4 py-10 text-sm text-[#A5ADA9]">
                                QRIS belum tersedia. Silakan hubungi bank sampah untuk metode pembayaran.
                            </div>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('marketplace.payment.upload', $order) }}" enctype="multipart/form-data" class="kn-panel-low mt-6 p-5">
                    @csrf
                    <label for="upload_payment_proof" class="mb-2 block text-sm font-medium text-[#EEF5F1]">
                        Unggah bukti pembayaran
                    </label>
                    <input
                        id="upload_payment_proof"
                        name="payment_proof"
                        type="file"
                        required
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="kn-input file:mr-3 file:rounded-full file:border-0 file:bg-[#8CFC6F] file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-[#0C5F00]"
                    >
                    <p class="mt-1.5 text-xs text-[#A5ADA9]">Format JPG, PNG, atau WebP (maksimal 5 MB).</p>
                    <button type="submit" class="btn-pill-neon mt-4 !min-h-[46px] !px-6 !py-2.5 !text-sm">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </section>
        </div>
    @endif
@endsection

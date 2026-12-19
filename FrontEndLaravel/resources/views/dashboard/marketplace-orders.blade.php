@extends('layouts.app')

@section('title', 'Pesanan Saya - Karsa Nirmala')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Transaksi Marketplace</p>
                <h1 class="type-headline-md mt-2">Pesanan Saya</h1>
                <p class="type-body-md mt-1">Lihat status verifikasi dan rincian pesanan produk daur ulang Anda.</p>
            </div>
            <a href="{{ route('marketplace') }}" class="btn-ghost-neon !min-h-[44px] !px-4 !py-2 !text-sm">
                Kembali ke Marketplace
            </a>
        </div>

        @forelse ($orders as $order)
            @php
                $isConfirmed = $order->status === 'Pembayaran dikonfirmasi';
            @endphp
            <article class="kn-feature-card kn-reveal !p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="type-mono-sm text-xs text-[#A5ADA9]">Pesanan #{{ $order->id }}</p>
                        <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1]">{{ $order->product->name }}</h2>
                        <p class="mt-1 text-sm text-[#A5ADA9]">
                            {{ $order->product->bankSampah?->name ?? 'Bank Sampah' }}
                            <span class="px-1">&middot;</span>
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <span class="kn-badge {{ $isConfirmed ? 'kn-badge--primary' : 'kn-badge--cyan' }}">
                        {{ $order->status }}
                    </span>
                </div>

                <dl class="mt-5 grid gap-4 border-t border-[#424947] pt-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="text-[#A5ADA9]">Jumlah</dt>
                        <dd class="mt-1 font-semibold text-[#EEF5F1]">{{ $order->quantity }} produk</dd>
                    </div>
                    <div>
                        <dt class="text-[#A5ADA9]">Total</dt>
                        <dd class="mt-1 font-semibold text-[#8CFC6F]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-1">
                        <dt class="text-[#A5ADA9]">Bukti pembayaran</dt>
                        <dd class="mt-1 font-semibold {{ $order->payment_proof ? 'text-[#8CFC6F]' : 'text-[#A5ADA9]' }}">
                            {{ $order->payment_proof ? 'Sudah dikirim' : 'Belum dikirim' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <a href="{{ route('marketplace.payment', $order) }}" class="btn-outline-neon !min-h-[44px] !px-5 !py-2 !text-sm">
                        Lihat detail pesanan
                    </a>
                </div>
            </article>
        @empty
            <section class="kn-panel p-10 text-center">
                <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">Belum ada pesanan</h2>
                <p class="mt-2 text-sm text-[#A5ADA9]">Pesanan produk daur ulang yang Anda buat akan tampil pada halaman ini.</p>
                <a href="{{ route('marketplace') }}" class="btn-pill-neon mt-5 !min-h-[46px] !px-5 !py-2.5 !text-sm">
                    Lihat Katalog Produk
                </a>
            </section>
        @endforelse
    </div>
@endsection

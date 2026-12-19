@extends('layouts.app')

@section('title', 'Form Pembelian Marketplace - Karsa Nirmala')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Panel Pengelola Bank Sampah</p>
                <h1 class="type-headline-md mt-2">Form Pembelian Marketplace</h1>
                <p class="type-body-md mt-1">Daftar pesanan dan verifikasi pembayaran yang masuk ke {{ $bankSampah->name }}.</p>
            </div>
            <a href="{{ route('admin.bank-sampah.catalog.index') }}" class="btn-ghost-neon !min-h-[44px] !px-4 !py-2 !text-sm">
                Kembali ke Katalog Marketplace
            </a>
        </div>

        @if (session('success'))
            <div class="kn-alert-success text-sm font-medium" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="kn-alert-error text-sm" role="alert">{{ $errors->first() }}</div>
        @endif

        @forelse ($orders as $order)
            @php
                $isConfirmed = $order->status === 'Pembayaran dikonfirmasi';
            @endphp
            <section class="kn-feature-card !p-6">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                    <div>
                        <p class="type-mono-sm text-xs text-[#A5ADA9]">Pesanan #{{ $order->id }}</p>
                        <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1]">{{ $order->product->name }}</h2>
                        <p class="mt-1 text-sm text-[#A5ADA9]">
                            Dikirim {{ $order->created_at->format('d M Y, H:i') }} oleh {{ $order->customer_name }} ({{ $order->customer_phone }})
                        </p>
                    </div>
                    <span class="kn-badge w-fit {{ $isConfirmed ? 'kn-badge--primary' : 'kn-badge--cyan' }}">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="mt-5 grid gap-5 border-t border-[#424947] pt-5 text-sm md:grid-cols-3">
                    <div>
                        <p class="text-[#A5ADA9]">Jumlah &amp; Total</p>
                        <p class="mt-1 font-semibold text-[#EEF5F1]">
                            {{ $order->quantity }} &times; Rp {{ number_format($order->unit_price, 0, ',', '.') }}
                            = <span class="text-[#8CFC6F]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </p>
                    </div>

                    <div>
                        <p class="text-[#A5ADA9]">Alamat pengiriman</p>
                        <p class="mt-1 font-medium text-[#EEF5F1]">{{ $order->shipping_address }}</p>
                    </div>

                    <div>
                        <p class="text-[#A5ADA9]">Bukti pembayaran</p>
                        @if ($order->payment_proof)
                            <a
                                href="{{ \App\Support\PublicStorage::url($order->payment_proof) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-1 inline-flex min-h-[36px] items-center font-semibold text-[#00E3FD] hover:underline"
                            >
                                Lihat bukti pembayaran
                            </a>

                            @if (!$isConfirmed)
                                <form method="POST" action="{{ route('admin.bank-sampah.orders.confirm-payment', $order) }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn-pill-neon !min-h-[42px] !px-4 !py-2 !text-xs"
                                        onclick="return confirm('Konfirmasi pembayaran pesanan ini?')"
                                    >
                                        Konfirmasi Pembayaran
                                    </button>
                                </form>
                            @else
                                <p class="mt-2 text-xs font-semibold text-[#8CFC6F]">Pembayaran sudah dikonfirmasi.</p>
                            @endif
                        @else
                            <p class="mt-1 text-[#A5ADA9]">Belum diunggah</p>
                        @endif
                    </div>
                </div>
            </section>
        @empty
            <div class="kn-panel p-10 text-center text-sm text-[#A5ADA9]">
                Belum ada pesanan pembelian yang masuk ke Bank Sampah Anda.
            </div>
        @endforelse
    </div>
@endsection

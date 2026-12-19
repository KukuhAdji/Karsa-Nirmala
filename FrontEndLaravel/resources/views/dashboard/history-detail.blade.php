@extends('layouts.app')

@section('title', 'Detail Hasil Scan - Karsa Nirmala')

@section('content')
    @php
        $storagePath = storage_path('app/public/' . ($classification->image ?? ''));
        $imageUrl = ($classification->image && file_exists($storagePath))
            ? asset('storage/' . $classification->image)
            : asset('images/karsa-nirmala-logo.png');
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <a
            href="{{ route('scanner.history') }}"
            class="btn-ghost-neon !min-h-[44px] !px-4 !py-2 !text-sm"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
                <path d="M9 12h12" />
            </svg>
            <span>Kembali ke Riwayat Scan</span>
        </a>

        <div>
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Catatan Tersimpan</p>
            <h1 class="type-headline-md mt-2">Detail Hasil Scan</h1>
            <p class="type-body-md mt-1">Informasi lengkap hasil klasifikasi sampah Anda.</p>
        </div>

        <article class="kn-feature-card !p-0 overflow-hidden">
            <div class="relative h-64 border-b border-[#424947] bg-[#0D1513] sm:h-96">
                <img
                    src="{{ $imageUrl }}"
                    alt="Gambar hasil scan {{ $classification->category }}"
                    width="800"
                    height="480"
                    class="h-full w-full object-contain"
                >
                <span class="kn-badge kn-badge--primary absolute right-4 top-4 bg-[#09100E]/90 !px-3.5 !py-1.5 !text-sm">
                    {{ number_format($classification->confidence, 0) }}% keyakinan
                </span>
            </div>

            <div class="space-y-6 p-6 sm:p-8">
                <div class="grid gap-5 sm:grid-cols-2">
                    <section>
                        <h2 class="type-mono-sm text-xs text-[#A5ADA9]">Kategori</h2>
                        <p class="kn-badge kn-badge--cyan mt-2.5 !px-3.5 !py-1.5 !text-sm">
                            {{ ucfirst($classification->category) }}
                        </p>
                    </section>

                    <section>
                        <h2 class="type-mono-sm text-xs text-[#A5ADA9]">Waktu Scan</h2>
                        <p class="mt-2.5 text-base font-medium text-[#EEF5F1]">
                            {{ $classification->created_at->format('d M Y, H:i') }}
                        </p>
                    </section>
                </div>

                <section class="border-t border-[#424947] pt-5">
                    <h2 class="type-mono-sm text-xs text-[#8CFC6F]">Rekomendasi Pengelolaan</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#EEF5F1]">
                        {{ $classification->recommendation ?: 'Belum ada rekomendasi untuk hasil scan ini.' }}
                    </p>
                </section>
            </div>
        </article>
    </div>
@endsection

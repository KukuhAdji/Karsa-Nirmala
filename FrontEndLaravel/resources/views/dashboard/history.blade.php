@extends('layouts.app')

@section('title', 'Riwayat Scan - Karsa Nirmala')

@section('content')
<div class="mx-auto max-w-[1160px] space-y-6">

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Arsip Klasifikasi</p>
            <h1 class="type-headline-md mt-2">Riwayat Scan</h1>
            <p class="type-body-md mt-2">Lihat seluruh hasil klasifikasi sampah yang telah Anda simpan.</p>
        </div>

        <a href="{{ route('scanner') }}" class="btn-pill-neon !min-h-[46px] !px-5 !py-2.5 !text-sm">
            Pindai Baru
        </a>
    </div>

    @if ($histories->count())
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($histories as $history)
                @php
                    $storagePath = storage_path('app/public/' . ($history->image ?? ''));
                    $imgUrl = ($history->image && file_exists($storagePath))
                        ? asset('storage/' . $history->image)
                        : asset('images/karsa-nirmala-logo.png');
                @endphp

                <article class="kn-feature-card kn-reveal !p-5 flex flex-col">
                    <div class="kn-media-frame relative h-44">
                        <img
                            src="{{ $imgUrl }}"
                            alt="Citra hasil scan {{ $history->category }}"
                            width="420"
                            height="240"
                            loading="lazy"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute right-3 top-3">
                            <span class="kn-badge kn-badge--primary bg-[#09100E]/85">
                                {{ number_format($history->confidence, 0) }}%
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-1 flex-col space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="kn-badge kn-badge--cyan">
                                {{ ucfirst($history->category) }}
                            </span>
                            <time class="font-mono-telemetry text-xs text-[#A5ADA9]">
                                {{ $history->created_at->format('d M Y, H:i') }}
                            </time>
                        </div>

                        <p class="line-clamp-2 text-sm leading-relaxed text-[#A5ADA9]">
                            {{ $history->recommendation ?: 'Belum ada catatan rekomendasi.' }}
                        </p>

                        <div class="mt-auto pt-3">
                            <a href="{{ route('scanner.history.detail', $history) }}" class="btn-outline-neon w-full !min-h-[44px] !py-2 !text-xs">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($histories->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $histories->links() }}
            </div>
        @endif
    @else
        <section class="kn-panel p-12 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#8CFC6F]/40 bg-[#18211F] text-[#8CFC6F]" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="5" width="16" height="15" rx="2" />
                    <path d="M9 5V3h6v2" />
                    <path d="M9 11h6" />
                </svg>
            </div>

            <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">
                Belum ada riwayat pemindaian
            </h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-[#A5ADA9]">
                Pindai objek sampah melalui kamera atau unggah foto, lalu simpan hasilnya agar tercatat pada halaman ini.
            </p>
            <a href="{{ route('scanner') }}" class="btn-pill-neon mt-6 !min-h-[46px] !px-6 !py-2.5 !text-sm">
                Mulai Pemindai
            </a>
        </section>
    @endif

</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard - Karsa Nirmala')

@section('content')
<div class="mx-auto max-w-[1160px] space-y-8">

    {{-- Hero Editorial Welcome & Primary Action --}}
    <section class="kn-hero-band kn-reveal overflow-hidden rounded-[28px] border border-[#8CFC6F]/25 bg-[#131B19]/65 p-6 sm:rounded-[32px] sm:p-10">
        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Ringkasan Aktivitas</p>
                <h1 class="type-headline-md mt-3">
                    Sugeng Rawuh, {{ Auth::user()->name ?? 'Pengguna' }}.
                </h1>
                <p class="type-body-md mt-3 text-[#A5ADA9]">
                    Memayu Hayuning Bawana. Pantau catatan pemindaian sampah Anda atau mulai klasifikasi citra baru hari ini.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('scanner') }}" class="btn-pill-neon !min-h-[48px] !px-6 !py-3 !text-sm">
                    Pindai Sampah Baru
                </a>
                <a href="{{ route('bank-sampah') }}" class="btn-outline-neon !min-h-[48px] !px-5 !py-3 !text-sm">
                    Peta Bank Sampah
                </a>
            </div>
        </div>
    </section>

    {{-- Real Database Metrics --}}
    <section aria-label="Statistik Pemindaian Akun" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stats-card title="Total Pemindaian" value="{{ number_format($totalScans) }}" color="lime">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                <circle cx="12" cy="13" r="3" />
            </svg>
        </x-stats-card>

        <x-stats-card title="Sampah Anorganik" value="{{ number_format($anorganic) }}" color="cyan">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="m5 9 7-4 7 4-7 4Z" />
                <path d="m5 9v6l7 4 7-4V9" />
                <path d="M12 13v6" />
            </svg>
        </x-stats-card>

        <x-stats-card title="Sampah Organik" value="{{ number_format($organic) }}" color="lime">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 18 2 18 2c1 5-1 10-5 12" />
                <path d="M2 21c0-3 1.85-5.36 5.08-6.94C9.33 12.96 12 12 16 12" />
            </svg>
        </x-stats-card>

        <x-stats-card title="Limbah Elektronik" value="{{ number_format($ewaste) }}" color="violet">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="12" x="3" y="4" rx="2" />
                <path d="M8 20h8" />
                <path d="M12 16v4" />
            </svg>
        </x-stats-card>
    </section>

    {{-- Question-Led Analytical Charts --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <x-chart-card
            title="Berapa pemindaian harian Anda dalam 7 hari terakhir?"
            subtitle="Jumlah hasil klasifikasi yang disimpan setiap hari"
            :showAction="false"
        >
            <div class="h-72">
                <canvas id="trendChart" aria-label="Grafik garis pemindaian harian 7 hari terakhir" role="img"></canvas>
            </div>
        </x-chart-card>

        <x-chart-card
            title="Bagaimana komposisi kategori sampah Anda?"
            subtitle="Perbandingan Anorganik, Organik, dan Limbah Elektronik"
            :showAction="true"
            :actionHref="route('scanner.history')"
            actionLabel="Buka Riwayat"
        >
            @if ($totalScans > 0)
                <div class="h-72">
                    <canvas id="distributionChart" aria-label="Grafik komposisi kategori sampah" role="img"></canvas>
                </div>
            @else
                <div class="flex h-72 flex-col items-center justify-center rounded-2xl border border-dashed border-[#424947] bg-[#0D1513] p-6 text-center">
                    <p class="font-editorial text-xl text-[#EEF5F1]">Belum ada data komposisi kategori</p>
                    <p class="mt-2 max-w-sm text-sm text-[#A5ADA9]">
                        Simpan minimal satu hasil pemindaian sampah agar distribusi kategori tampil pada grafik ini.
                    </p>
                    <a href="{{ route('scanner') }}" class="btn-outline-neon mt-4 !min-h-[44px] !px-4 !py-2 !text-xs">
                        Mulai Pemindaian
                    </a>
                </div>
            @endif
        </x-chart-card>
    </div>

    {{-- Recent Scans --}}
    <section class="kn-panel kn-reveal p-6 sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="type-mono-sm text-xs text-[#00E3FD]">Catatan Terbaru</p>
                <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                    Pemindaian Terakhir
                </h2>
            </div>

            @if ($recentActivities->isNotEmpty())
                <a href="{{ route('scanner.history') }}" class="btn-ghost-neon !min-h-[42px] !px-4 !py-2 !text-xs">
                    Lihat Semua Riwayat
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            @forelse ($recentActivities as $activity)
                @php
                    $storagePath = storage_path('app/public/' . ($activity->image ?? ''));
                    $img = (!empty($activity->image) && file_exists($storagePath))
                        ? asset('storage/' . $activity->image)
                        : asset('images/karsa-nirmala-logo.png');
                @endphp

                <a href="{{ route('scanner.history.detail', $activity) }}" class="kn-feature-card !p-4 flex flex-col">
                    <div class="kn-media-frame h-40">
                        <img
                            src="{{ $img }}"
                            alt="Hasil scan {{ $activity->category }}"
                            width="400"
                            height="220"
                            loading="lazy"
                            class="h-full w-full object-cover"
                        >
                    </div>
                    <div class="mt-4 flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-editorial text-xl font-semibold capitalize text-[#EEF5F1]">
                                {{ $activity->category }}
                            </h3>
                            <p class="mt-1 text-xs text-[#A5ADA9]">
                                {{ $activity->created_at->diffForHumans() }}
                            </p>
                        </div>
                        <span class="kn-badge kn-badge--primary">
                            {{ number_format($activity->confidence, 1) }}%
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#424947] bg-[#0D1513] p-10 text-center">
                    <h3 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">
                        Belum ada pemindaian yang tersimpan
                    </h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-[#A5ADA9]">
                        Gunakan kamera atau unggah foto sampah di halaman Pemindai untuk mulai mencatat riwayat klasifikasi Anda.
                    </p>
                    <a href="{{ route('scanner') }}" class="btn-pill-neon mt-5 !min-h-[46px] !px-6 !py-2.5 !text-sm">
                        Buka Pemindai Sampah
                    </a>
                </div>
            @endforelse
        </div>
    </section>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const initCharts = () => {
            if (typeof Chart === 'undefined') {
                setTimeout(initCharts, 60);
                return;
            }

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const animDuration = reducedMotion ? 0 : 650;

            const trendCanvas = document.getElementById('trendChart');
            if (trendCanvas) {
                new Chart(trendCanvas, {
                    type: 'line',
                    data: {
                        labels: @json($trendLabels),
                        datasets: [{
                            label: 'Pemindaian per Hari',
                            data: @json($trendValues),
                            borderColor: '#8CFC6F',
                            backgroundColor: 'rgba(57, 255, 20, 0.14)',
                            tension: 0.32,
                            fill: true,
                            borderWidth: 2.5,
                            pointRadius: 3,
                            pointBackgroundColor: '#00E3FD',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false }
                        },
                        animation: { duration: animDuration },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: '#A5ADA9', font: { family: 'Inter' } }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: '#A5ADA9', font: { family: 'Inter' } },
                                grid: { color: 'rgba(111, 119, 116, 0.22)' }
                            }
                        }
                    }
                });
            }

            const distCanvas = document.getElementById('distributionChart');
            if (distCanvas) {
                new Chart(distCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($distributionLabels),
                        datasets: [{
                            data: @json($distributionValues),
                            backgroundColor: ['#00E3FD', '#8CFC6F', '#AC8AFF'],
                            borderColor: '#131B19',
                            borderWidth: 3,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        animation: { duration: animDuration },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    boxWidth: 9,
                                    padding: 18,
                                    color: '#EEF5F1',
                                    font: { family: 'Inter', size: 13 }
                                }
                            }
                        }
                    }
                });
            }
        };

        initCharts();
    });
</script>
@endpush
@endsection

@extends('layouts.app')

@section('title', 'Analitik Pemindaian - Karsa Nirmala')

@section('content')
@php
    $userId = auth()->id();
    $userScansCount = \App\Models\Classification::where('user_id', $userId)->count();
    $avgConfidence = $userScansCount > 0
        ? round((float) \App\Models\Classification::where('user_id', $userId)->avg('confidence'), 1) . '%'
        : 'Belum ada data';
    $registeredBanksCount = \App\Models\BankSampah::count();
    $availableProductsCount = \App\Models\MarketplaceProduct::where('status', 'Tersedia')->count();
@endphp

<div class="mx-auto max-w-[1160px] space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Data Terukur</p>
            <h1 class="type-headline-md mt-2">Ringkasan Analitik</h1>
            <p class="type-body-md mt-1">Metrik aktual dari akun Anda serta ketersediaan jaringan Bank Sampah.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-ghost-neon">Kembali ke Dashboard</a>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stats-card title="Pemindaian Akun" value="{{ number_format($userScansCount) }}" color="lime" />
        <x-stats-card title="Rata-rata Keyakinan" value="{{ $avgConfidence }}" color="cyan" />
        <x-stats-card title="Bank Sampah GIS" value="{{ number_format($registeredBanksCount) }}" color="lime" />
        <x-stats-card title="Produk Sirkular Aktif" value="{{ number_format($availableProductsCount) }}" color="violet" />
    </div>
</div>
@endsection

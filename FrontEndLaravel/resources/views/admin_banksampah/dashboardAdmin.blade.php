@extends('layouts.app')

@section('title', 'Kelola Bank Sampah - Karsa Nirmala')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Panel Pengelola Bank Sampah</p>
                <h1 class="type-headline-md mt-2">Kelola Bank Sampah</h1>
                <p class="type-body-md mt-1">
                    Perbarui identitas, titik koordinat GIS, dan jam operasional untuk {{ $bankSampah->name }}.
                </p>
            </div>
            <a href="{{ route('admin.bank-sampah.catalog.index') }}" class="btn-outline-neon !min-h-[44px] !px-4 !py-2 !text-sm">
                Kelola Katalog Marketplace
            </a>
        </div>

        @if (session('success'))
            <div class="kn-alert-success text-sm font-medium" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="kn-alert-error text-sm" role="alert">
                <p class="font-semibold">Periksa kembali data yang diisi:</p>
                <ul class="mt-1.5 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.bank-sampah.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="kn-feature-card">
                <p class="type-mono-sm text-xs text-[#00E3FD]">Identitas Unit</p>
                <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1]">Informasi Bank Sampah</h2>
                <div class="mt-5">
                    <label for="name" class="mb-2 block text-sm font-medium text-[#EEF5F1]">Nama bank sampah</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name', $bankSampah->name) }}"
                        class="kn-input"
                    >
                </div>
            </section>

            <section class="kn-panel p-6 sm:p-7">
                <p class="type-mono-sm text-xs text-[#00E3FD]">Koordinat Peta GIS</p>
                <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1]">Lokasi Bank Sampah</h2>
                <p class="mt-1 text-sm text-[#A5ADA9]">
                    Perbarui koordinat apabila titik pelayanan Bank Sampah berpindah lokasi.
                </p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="latitude" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Latitude</label>
                        <input
                            id="latitude"
                            name="latitude"
                            type="number"
                            step="0.0000001"
                            min="-90"
                            max="90"
                            required
                            value="{{ old('latitude', $bankSampah->latitude) }}"
                            class="kn-input"
                        >
                        <p class="mt-1.5 text-xs text-[#A5ADA9]">Rentang valid: -90 sampai 90.</p>
                    </div>

                    <div>
                        <label for="longitude" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Longitude</label>
                        <input
                            id="longitude"
                            name="longitude"
                            type="number"
                            step="0.0000001"
                            min="-180"
                            max="180"
                            required
                            value="{{ old('longitude', $bankSampah->longitude) }}"
                            class="kn-input"
                        >
                        <p class="mt-1.5 text-xs text-[#A5ADA9]">Rentang valid: -180 sampai 180.</p>
                    </div>
                </div>
            </section>

            <section class="kn-panel p-6 sm:p-7">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <p class="type-mono-sm text-xs text-[#8CFC6F]">Jadwal Layanan</p>
                        <h2 class="font-editorial mt-1 text-2xl font-semibold text-[#EEF5F1]">Jam Operasional</h2>
                        <p class="mt-1 text-sm text-[#A5ADA9]">Atur rentang waktu buka dan tutup untuk setiap hari dalam seminggu.</p>
                    </div>
                    <span class="kn-badge kn-badge--primary w-fit">Unit Terhubung</span>
                </div>

                <div class="mt-6 space-y-3">
                    @foreach ($days as $day)
                        @php
                            $dayHours = $hours->get($day, collect());
                            $firstHour = $dayHours->first();
                            $closed = (bool) data_get($firstHour, 'is_closed', false);
                            $is24Hours = (bool) data_get($firstHour, 'is_24_hours', false);
                            $isUnknown = (bool) data_get($firstHour, 'is_unknown', false);
                            $openTime = data_get($firstHour, 'open_time');
                            $closeTime = data_get($firstHour, 'close_time');
                        @endphp
                        <div class="kn-panel-low grid gap-4 p-4 md:grid-cols-[1fr_1fr_1fr_auto] md:items-end">
                            <div>
                                <p class="font-editorial text-xl font-semibold capitalize text-[#EEF5F1]">{{ $day }}</p>
                                @if ($dayHours->count() > 1)
                                    <p class="mt-1 text-xs text-[#A5ADA9]">
                                        {{ $dayHours->map(fn ($item) => substr($item->open_time, 0, 5) . '-' . substr($item->close_time, 0, 5))->join(', ') }}
                                    </p>
                                @elseif ($is24Hours)
                                    <p class="mt-1 text-xs font-medium text-[#8CFC6F]">Buka 24 jam</p>
                                @elseif ($isUnknown)
                                    <p class="mt-1 text-xs text-[#A5ADA9]">Jam belum ditentukan</p>
                                @endif
                            </div>

                            <div>
                                <label for="open-{{ $day }}" class="mb-1.5 block text-xs font-medium text-[#A5ADA9]">Jam Buka</label>
                                <input
                                    id="open-{{ $day }}"
                                    name="hours[{{ $day }}][open_time]"
                                    type="time"
                                    value="{{ old("hours.$day.open_time", $openTime ? substr($openTime, 0, 5) : '') }}"
                                    @disabled($closed || $is24Hours)
                                    class="kn-input !min-h-[44px]"
                                >
                            </div>

                            <div>
                                <label for="close-{{ $day }}" class="mb-1.5 block text-xs font-medium text-[#A5ADA9]">Jam Tutup</label>
                                <input
                                    id="close-{{ $day }}"
                                    name="hours[{{ $day }}][close_time]"
                                    type="time"
                                    value="{{ old("hours.$day.close_time", $closeTime ? substr($closeTime, 0, 5) : '') }}"
                                    @disabled($closed || $is24Hours)
                                    class="kn-input !min-h-[44px]"
                                >
                            </div>

                            <label for="closed-{{ $day }}" class="inline-flex min-h-[44px] items-center gap-2.5 text-sm font-medium text-[#EEF5F1]">
                                <input
                                    id="closed-{{ $day }}"
                                    name="hours[{{ $day }}][is_closed]"
                                    type="checkbox"
                                    value="1"
                                    @checked($closed)
                                    class="h-4 w-4 rounded border-[#6F7774] bg-[#0D1513] accent-[#8CFC6F]"
                                    onchange="toggleDay('{{ $day }}', this.checked)"
                                >
                                <span>Tutup</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </section>

            <button type="submit" class="btn-pill-neon w-full">
                Simpan Perubahan Bank Sampah
            </button>
        </form>
    </div>

    <script>
        function toggleDay(day, isClosed) {
            const openEl = document.getElementById(`open-${day}`);
            const closeEl = document.getElementById(`close-${day}`);
            if (openEl) openEl.disabled = isClosed;
            if (closeEl) closeEl.disabled = isClosed;
        }
    </script>
@endsection

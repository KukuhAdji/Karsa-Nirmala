@extends('layouts.app')

@section('title', 'Peta GIS Bank Sampah - Karsa Nirmala')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #bankSampahMap {
            width: 100%;
            height: 460px;
            border-radius: 16px;
            background-color: #0D1513;
            z-index: 1;
        }

        @media (max-width: 640px) {
            #bankSampahMap {
                height: 360px;
            }
        }

        /* Dark-tuned Leaflet controls & popups */
        .leaflet-container {
            font-family: 'Inter', sans-serif;
            background: #0D1513;
        }

        .leaflet-tile-pane {
            filter: brightness(0.86) contrast(1.06) saturate(0.92);
        }

        .leaflet-popup-content-wrapper,
        .leaflet-popup-tip {
            background-color: #131B19 !important;
            color: #EEF5F1 !important;
            border: 1px solid rgba(140, 252, 111, 0.35);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.65) !important;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 16px !important;
        }

        .leaflet-popup-close-button {
            color: #A5ADA9 !important;
        }

        .leaflet-control-zoom a {
            background-color: #0D1513 !important;
            color: #EEF5F1 !important;
            border-color: #424947 !important;
        }

        .leaflet-control-zoom a:hover {
            background-color: #18211F !important;
            color: #8CFC6F !important;
        }

        /* Custom Recycle Status Marker */
        .recycle-marker-wrapper {
            background: transparent;
            border: 0;
        }

        .recycle-marker {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 9999px;
            background: #0D1513;
            border: 2.5px solid var(--marker-color, #8CFC6F);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--marker-color, #8CFC6F);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.55);
        }

        .recycle-marker-tail {
            position: absolute;
            bottom: -7px;
            left: 50%;
            transform: translateX(-50%) rotate(45deg);
            width: 10px;
            height: 10px;
            background: #0D1513;
            border-right: 2.5px solid var(--marker-color, #8CFC6F);
            border-bottom: 2.5px solid var(--marker-color, #8CFC6F);
        }

        /* Blue User GPS Dot */
        .user-location-marker {
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background: #00E3FD;
            border: 3px solid #EEF5F1;
            box-shadow: 0 0 0 6px rgba(0, 227, 253, 0.25);
        }

        /* Location Modal Visibility */
        .kn-gis-modal {
            display: none;
        }

        .kn-gis-modal.show {
            display: flex;
        }
    </style>
@endpush

@section('content')
<div class="mx-auto max-w-[1220px] space-y-6 pb-10">

    {{-- Editorial Page Heading --}}
    <section class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Sistem Informasi Geografis Surabaya</p>
            <h1 class="type-headline-md mt-2">
                Peta Bank Sampah
            </h1>
            <p class="type-body-md mt-2 max-w-2xl">
                Temukan titik Bank Sampah di sekitar Surabaya berdasarkan jarak lokasi Anda, status operasional harian, serta kategori sampah yang dilayani.
            </p>
        </div>

        {{-- Live Location Telemetry Bar --}}
        <div class="kn-panel-low flex flex-wrap items-center gap-4 px-4 py-3 text-xs sm:text-sm">
            <div class="flex items-center gap-2.5">
                <span id="locationStatusDot" class="h-2.5 w-2.5 rounded-full bg-[#6F7774]" aria-hidden="true"></span>
                <span id="locationStatus" class="font-medium text-[#EEF5F1]" role="status">Menunggu izin lokasi...</span>
            </div>
            <span class="hidden text-[#424947] sm:inline" aria-hidden="true">|</span>
            <div id="nearestInfo" class="text-[#A5ADA9]">
                Bank sampah terdekat: <strong class="text-[#8CFC6F]">Belum tersedia</strong>
            </div>
        </div>
    </section>

    {{-- Real GIS Statistics --}}
    <section aria-label="Ringkasan status operasional Bank Sampah" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="kn-panel p-5">
            <p class="type-mono-sm text-xs text-[#A5ADA9]">Total Bank Sampah</p>
            <p id="totalBank" class="font-editorial mt-2 text-4xl font-semibold text-[#EEF5F1]">0</p>
        </div>

        <div class="kn-panel p-5">
            <p class="type-mono-sm text-xs text-[#8CFC6F]">Sedang Buka</p>
            <p id="openBank" class="font-editorial mt-2 text-4xl font-semibold text-[#8CFC6F]">0</p>
        </div>

        <div class="kn-panel p-5">
            <p class="type-mono-sm text-xs text-[#A5ADA9]">Tutup / Belum Diketahui</p>
            <p id="closedBank" class="font-editorial mt-2 text-4xl font-semibold text-[#EEF5F1]">0</p>
        </div>
    </section>

    {{-- Search & Status Filter --}}
    <section aria-label="Pencarian dan filter Bank Sampah" class="kn-panel p-4 sm:p-5">
        <div class="grid gap-4 md:grid-cols-[1.5fr_1fr_auto] md:items-end">
            <div>
                <label for="bankSearch" class="mb-1.5 block text-xs font-medium text-[#A5ADA9]">
                    Cari Bank Sampah
                </label>
                <input
                    type="search"
                    id="bankSearch"
                    placeholder="Cari nama bank sampah, alamat, atau jenis sampah..."
                    class="kn-input !min-h-[44px]"
                >
            </div>

            <div>
                <label for="bankStatusFilter" class="mb-1.5 block text-xs font-medium text-[#A5ADA9]">
                    Status Operasional
                </label>
                <select id="bankStatusFilter" class="kn-select !min-h-[44px]">
                    <option value="all">Semua Status</option>
                    <option value="open">Buka</option>
                    <option value="closed">Tutup</option>
                    <option value="unknown">Tidak Diketahui</option>
                </select>
            </div>

            <button type="button" id="resetFilter" class="btn-ghost-neon !min-h-[44px]">
                Reset Filter
            </button>
        </div>
    </section>

    {{-- Interactive Leaflet Map Card --}}
    <section id="mapSection" aria-label="Peta sebaran Bank Sampah" class="kn-feature-card !p-3 sm:!p-4 relative">
        <div class="relative">
            <div id="bankSampahMap">
                <div id="mapLoading" class="flex h-full items-center justify-center text-sm text-[#A5ADA9]">
                    Memuat peta sebaran Bank Sampah...
                </div>
            </div>

            <div class="pointer-events-none absolute right-3 top-3 z-[400]">
                <button
                    type="button"
                    id="myLocationButton"
                    class="btn-pill-neon pointer-events-auto !min-h-[44px] !px-4 !py-2 !text-xs shadow-lg"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3" />
                        <path d="M12 2v3M12 19v3M2 12h3M19 12h3" />
                    </svg>
                    <span>Lokasi Saya</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Bank List Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
        <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
            Daftar Bank Sampah
        </h2>
        <span id="resultCount" class="type-mono-sm text-xs text-[#A5ADA9]" role="status">
            Memuat data...
        </span>
    </div>

    {{-- Loading State --}}
    <div id="loadingState" class="kn-panel flex items-center justify-center gap-3 p-10 text-sm text-[#A5ADA9]" role="status">
        <span>Memuat data Bank Sampah dari server...</span>
    </div>

    {{-- Bank Cards Grid --}}
    <div id="bankGrid" class="kn-card-grid-2"></div>

    {{-- Empty Filter State --}}
    <div id="emptyState" class="kn-panel hidden p-10 text-center">
        <h3 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">
            Bank sampah tidak ditemukan
        </h3>
        <p class="mt-2 text-sm text-[#A5ADA9]">
            Ubah kata kunci pencarian atau setel ulang filter status untuk menampilkan seluruh titik lokasi.
        </p>
    </div>

</div>

{{-- Location Permission Prompt Modal --}}
<div
    id="locationModal"
    class="kn-gis-modal fixed inset-0 z-50 items-center justify-center bg-black/75 p-4 sm:p-6"
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
    aria-labelledby="locationModalTitle"
>
    <div class="kn-panel w-full max-w-md p-6 sm:p-8">
        <p class="type-mono-sm text-xs text-[#00E3FD]">Izin Geolokasi</p>
        <h2 id="locationModalTitle" class="font-editorial mt-2 text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
            Aktifkan Deteksi Lokasi
        </h2>
        <p class="mt-3 text-sm leading-relaxed text-[#A5ADA9]">
            Izinkan Karsa Nirmala membaca koordinat perangkat Anda untuk menampilkan penanda posisi pada peta serta mengurutkan Bank Sampah terdekat secara langsung.
        </p>
        <div class="kn-panel-low mt-4 p-3.5 text-xs leading-relaxed text-[#A5ADA9]">
            Koordinat lokasi hanya diproses pada peramban Anda untuk perhitungan jarak peta dan tidak disimpan ke server.
        </div>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <button type="button" id="allowLocationButton" class="btn-pill-neon flex-1 !min-h-[46px] !text-sm">
                Izinkan Lokasi
            </button>
            <button type="button" id="laterLocationButton" class="btn-ghost-neon flex-1 !min-h-[46px] !text-sm">
                Nanti Saja
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const API_URL = '/api/bank-sampah';
    const DEFAULT_CENTER = [-7.2575, 112.7521];
    const DEFAULT_ZOOM = 12;
    const GEO_OPTIONS = {
        enableHighAccuracy: true,
        maximumAge: 5000,
        timeout: 20000
    };

    let banks = [];
    let filteredBanks = [];
    let map = null;
    let mapInitialized = false;
    let userMarker = null;
    let userAccuracyCircle = null;
    let userPosition = null;
    let nearestBank = null;
    let watchId = null;
    let locationRequestInProgress = false;

    const bankMarkers = new Map();
    const $ = (id) => document.getElementById(id);

    const locationModal = $('locationModal');
    const allowLocationButton = $('allowLocationButton');
    const laterLocationButton = $('laterLocationButton');
    const bankSearch = $('bankSearch');
    const bankStatusFilter = $('bankStatusFilter');
    const resetFilter = $('resetFilter');
    const bankGrid = $('bankGrid');
    const emptyState = $('emptyState');
    const loadingState = $('loadingState');
    const resultCount = $('resultCount');
    const totalBank = $('totalBank');
    const openBank = $('openBank');
    const closedBank = $('closedBank');
    const locationStatusDot = $('locationStatusDot');
    const locationStatus = $('locationStatus');
    const nearestInfo = $('nearestInfo');
    const mapLoading = $('mapLoading');
    const myLocationButton = $('myLocationButton');
    const mapSection = $('mapSection');

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getStatusType(bank) {
        const status = String(bank.status ?? '').trim().toLowerCase();
        if (status.includes('buka') || status.includes('open') || status.includes('operasional') || status.includes('24 jam')) {
            return 'open';
        }
        if (status.includes('tutup') || status.includes('closed')) {
            return 'closed';
        }
        return 'unknown';
    }

    function getStatusLabel(bank) {
        const type = getStatusType(bank);
        if (type === 'open') return 'Buka';
        if (type === 'closed') return 'Tutup';
        return 'Tidak diketahui';
    }

    function getStatusBadgeHtml(bank) {
        const type = getStatusType(bank);
        const label = escapeHtml(getStatusLabel(bank));
        if (type === 'open') {
            return `<span class="kn-badge kn-badge--primary">${label}</span>`;
        }
        if (type === 'closed') {
            return `<span class="kn-badge kn-badge--error">${label}</span>`;
        }
        return `<span class="kn-badge">${label}</span>`;
    }

    function normalizeBank(raw) {
        let operatingHours = raw.operating_hours ?? raw.operatingHours ?? [];
        if (operatingHours && !Array.isArray(operatingHours) && Array.isArray(operatingHours.data)) {
            operatingHours = operatingHours.data;
        }
        if (!Array.isArray(operatingHours)) {
            operatingHours = [];
        }

        return {
            ...raw,
            id: raw.id,
            name: raw.name ?? 'Bank Sampah',
            address: raw.address ?? 'Alamat belum tersedia',
            latitude: parseFloat(raw.latitude),
            longitude: parseFloat(raw.longitude),
            whatsapp: raw.whatsapp ?? '',
            status: raw.status ?? 'Tidak diketahui',
            waste_type: raw.waste_type ?? raw.wasteType ?? raw.jenis_sampah ?? 'Tidak diketahui',
            operatingHours: operatingHours
        };
    }

    function formatTime(value) {
        if (!value) return '-';
        return String(value).substring(0, 5);
    }

    function getDayName(item) {
        return item.day_name ?? item.day ?? item.hari ?? item.dayName ?? '-';
    }

    function googleMapsUrl(bank) {
        const query = [bank.name, bank.address].filter(Boolean).join(', ');
        return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(query);
    }

    function whatsappUrl(bank) {
        if (!bank.whatsapp) return '';
        let phone = String(bank.whatsapp).replace(/[^0-9]/g, '');
        if (phone.startsWith('0')) {
            phone = '62' + phone.substring(1);
        }
        if (!phone) return '';
        const message = encodeURIComponent('Halo ' + bank.name + ', saya ingin mendapatkan informasi mengenai bank sampah.');
        return 'https://wa.me/' + phone + '?text=' + message;
    }

    function calculateDistance(lat1, lng1, lat2, lng2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2
            + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLng / 2) ** 2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function formatDistance(distance) {
        if (!Number.isFinite(distance)) return '-';
        if (distance < 1000) return Math.round(distance) + ' m';
        return (distance / 1000).toFixed(2) + ' km';
    }

    function createRecycleIcon(bank) {
        const type = getStatusType(bank);
        let color = '#00E3FD';
        if (type === 'open') color = '#8CFC6F';
        if (type === 'closed') color = '#FF7351';

        return L.divIcon({
            className: 'recycle-marker-wrapper',
            html: `
                <div class="recycle-marker" style="--marker-color:${color}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 19H4.815a1.83 1.83 0 0 1-1.57-.881 1.785 1.785 0 0 1-.004-1.784L7.196 9.5" />
                        <path d="M11 19h8.203a1.83 1.83 0 0 0 1.556-.89 1.784 1.784 0 0 0 0-1.775l-1.226-2.12" />
                        <path d="m14 16-3 3 3 3" />
                        <path d="M8.293 13.596 7.196 9.5 3.1 10.598" />
                        <path d="m9.344 5.811 1.093-1.892A1.83 1.83 0 0 1 11.985 3a1.784 1.784 0 0 1 1.546.888l3.943 6.843" />
                        <path d="m13.378 9.633 4.096 1.098 1.097-4.096" />
                    </svg>
                    <div class="recycle-marker-tail"></div>
                </div>
            `,
            iconSize: [42, 50],
            iconAnchor: [21, 50],
            popupAnchor: [0, -46]
        });
    }

    function createUserIcon() {
        return L.divIcon({
            className: '',
            html: '<div class="user-location-marker"></div>',
            iconSize: [18, 18],
            iconAnchor: [9, 9],
            popupAnchor: [0, -9]
        });
    }

    function createPopup(bank) {
        const googleUrl = googleMapsUrl(bank);
        const waUrl = whatsappUrl(bank);
        const distanceHtml = Number.isFinite(bank._distance)
            ? `<p style="margin:6px 0 0;font-size:12px;color:#8CFC6F;"><strong>Jarak:</strong> ${formatDistance(bank._distance)}</p>`
            : '';
        const waHtml = waUrl
            ? `<a href="${waUrl}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();" style="display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:6px 12px;border-radius:999px;background:#8CFC6F;color:#0C5F00;font-size:12px;font-weight:600;text-decoration:none;">WhatsApp</a>`
            : '';

        return `
            <div style="min-width:220px;max-width:270px;padding:2px;">
                <div style="font-family:'Newsreader',serif;font-size:18px;font-weight:600;color:#EEF5F1;line-height:1.25;">
                    ${escapeHtml(bank.name)}
                </div>
                <p style="margin:6px 0 8px;font-size:12px;color:#A5ADA9;line-height:1.45;">
                    ${escapeHtml(bank.address)}
                </p>
                <div>${getStatusBadgeHtml(bank)}</div>
                <p style="margin:8px 0 0;font-size:12px;color:#EEF5F1;">
                    <strong style="color:#A5ADA9;">Jenis sampah:</strong> ${escapeHtml(bank.waste_type)}
                </p>
                ${bank.whatsapp ? `<p style="margin:4px 0 0;font-size:12px;color:#EEF5F1;"><strong style="color:#A5ADA9;">Kontak:</strong> ${escapeHtml(bank.whatsapp)}</p>` : ''}
                ${distanceHtml}
                <div style="margin-top:12px;display:flex;flex-wrap:wrap;gap:8px;">
                    <a href="${googleUrl}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();" style="display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:6px 12px;border-radius:999px;border:1px solid #00E3FD;background:#0D1513;color:#EEF5F1;font-size:12px;font-weight:500;text-decoration:none;">
                        Google Maps
                    </a>
                    ${waHtml}
                </div>
            </div>
        `;
    }

    function renderOperatingHours(bank) {
        const hours = bank.operatingHours;
        if (!Array.isArray(hours) || hours.length === 0) {
            return `
                <div class="flex items-center justify-between text-xs text-[#A5ADA9]">
                    <span>Jam operasional</span>
                    <strong class="font-medium text-[#EEF5F1]">Tidak tersedia</strong>
                </div>
            `;
        }

        return hours.slice(0, 7).map(function (item) {
            const day = getDayName(item);
            const open = item.open_time ?? item.open ?? item.jam_buka ?? '';
            const close = item.close_time ?? item.close ?? item.jam_tutup ?? '';
            let value = 'Tidak tersedia';

            if (item.is_24_hours) {
                value = 'Buka 24 jam';
            } else if (open && close) {
                value = `${formatTime(open)} - ${formatTime(close)}`;
            } else if (item.is_closed) {
                value = 'Tutup';
            }

            return `
                <div class="flex items-center justify-between text-xs">
                    <span class="capitalize text-[#A5ADA9]">${escapeHtml(day)}</span>
                    <span class="font-mono-telemetry text-[#EEF5F1]">${escapeHtml(value)}</span>
                </div>
            `;
        }).join('');
    }

    function renderBankCards() {
        const keyword = bankSearch.value.trim().toLowerCase();
        const statusFilter = bankStatusFilter.value;

        filteredBanks = banks.filter(function (bank) {
            const statusMatch = statusFilter === 'all' || getStatusType(bank) === statusFilter;
            const searchTarget = [bank.name, bank.address, bank.waste_type].join(' ').toLowerCase();
            const searchMatch = !keyword || searchTarget.includes(keyword);
            return statusMatch && searchMatch;
        });

        if (userPosition) {
            filteredBanks.sort(function (a, b) {
                const da = Number.isFinite(a._distance) ? a._distance : Infinity;
                const db = Number.isFinite(b._distance) ? b._distance : Infinity;
                return da - db;
            });
        }

        resultCount.textContent = `${filteredBanks.length} dari ${banks.length} lokasi`;

        if (filteredBanks.length === 0) {
            bankGrid.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');

        bankGrid.innerHTML = filteredBanks.map(function (bank) {
            const googleUrl = googleMapsUrl(bank);
            const waUrl = whatsappUrl(bank);
            const isNearest = nearestBank && String(nearestBank.id) === String(bank.id);
            const distanceBadge = Number.isFinite(bank._distance)
                ? `<span class="kn-badge kn-badge--cyan">${formatDistance(bank._distance)}</span>`
                : '';

            return `
                <article
                    class="kn-feature-card bank-card flex flex-col justify-between cursor-pointer ${isNearest ? '!border-[#8CFC6F]/65' : ''}"
                    data-bank-id="${escapeHtml(bank.id)}"
                    tabindex="0"
                    role="button"
                    aria-label="Fokus peta ke ${escapeHtml(bank.name)}"
                >
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">
                                ${escapeHtml(bank.name)}
                            </h3>
                            ${getStatusBadgeHtml(bank)}
                        </div>

                        <p class="mt-2.5 text-sm leading-relaxed text-[#A5ADA9]">
                            ${escapeHtml(bank.address)}
                        </p>

                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <span class="kn-badge">
                                ${escapeHtml(bank.waste_type)}
                            </span>
                            ${distanceBadge}
                            ${isNearest ? '<span class="kn-badge kn-badge--primary">Terdekat dari Anda</span>' : ''}
                        </div>

                        <div class="mt-5 border-t border-[#424947] pt-4">
                            <p class="type-mono-sm mb-2.5 text-[11px] text-[#00E3FD]">Jam Operasional</p>
                            <div class="space-y-1.5">
                                ${renderOperatingHours(bank)}
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2.5 border-t border-[#424947] pt-4">
                        <a
                            href="${googleUrl}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-outline-neon flex-1 !min-h-[44px] !px-4 !py-2 !text-xs"
                            onclick="event.stopPropagation();"
                        >
                            Google Maps
                        </a>
                        ${waUrl ? `
                            <a
                                href="${waUrl}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-pill-neon flex-1 !min-h-[44px] !px-4 !py-2 !text-xs"
                                onclick="event.stopPropagation();"
                            >
                                WhatsApp
                            </a>
                        ` : ''}
                    </div>
                </article>
            `;
        }).join('');

        bankGrid.querySelectorAll('.bank-card').forEach(function (card) {
            const activateCard = function () {
                const bankId = card.dataset.bankId;
                const bank = banks.find((item) => String(item.id) === String(bankId));
                if (bank) {
                    focusBankOnMap(bank, true);
                }
            };

            card.addEventListener('click', activateCard);
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    if (e.target.tagName === 'A') return;
                    e.preventDefault();
                    activateCard();
                }
            });
        });
    }

    function updateStatistics() {
        const open = banks.filter((bank) => getStatusType(bank) === 'open').length;
        totalBank.textContent = banks.length;
        openBank.textContent = open;
        closedBank.textContent = banks.length - open;
    }

    function setLocationStatus(text, state) {
        locationStatus.textContent = text;
        if (state === 'active') {
            locationStatusDot.className = 'h-2.5 w-2.5 rounded-full bg-[#8CFC6F]';
        } else if (state === 'error') {
            locationStatusDot.className = 'h-2.5 w-2.5 rounded-full bg-[#FF7351]';
        } else {
            locationStatusDot.className = 'h-2.5 w-2.5 rounded-full bg-[#6F7774]';
        }
    }

    function initializeMap() {
        if (mapInitialized) return;
        const mapElement = $('bankSampahMap');
        if (!mapElement) return;

        map = L.map(mapElement, {
            zoomControl: true,
            attributionControl: true,
            preferCanvas: true,
            zoomAnimation: false,
            fadeAnimation: false,
            markerZoomAnimation: false,
            inertia: false,
            worldCopyJump: false
        });

        map.setView(DEFAULT_CENTER, DEFAULT_ZOOM, { animate: false });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            minZoom: 11,
            maxZoom: 18,
            updateWhenIdle: true,
            updateWhenZooming: false,
            keepBuffer: 0,
            detectRetina: false,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        mapInitialized = true;

        requestAnimationFrame(() => map && map.invalidateSize(false));
        setTimeout(() => {
            if (map) map.invalidateSize(false);
            if (mapLoading) mapLoading.classList.add('hidden');
        }, 250);
    }

    function renderBankMarkers() {
        if (!map) return;

        banks.forEach(function (bank) {
            if (!Number.isFinite(bank.latitude) || !Number.isFinite(bank.longitude)) return;
            const markerId = String(bank.id);
            if (bankMarkers.has(markerId)) return;

            const marker = L.marker([bank.latitude, bank.longitude], {
                icon: createRecycleIcon(bank),
                keyboard: true
            });

            marker.bindPopup(createPopup(bank), {
                autoPan: true,
                autoPanPadding: [20, 20]
            });

            marker.on('click', function () {
                focusBankOnMap(bank, false);
            });

            marker.addTo(map);
            bankMarkers.set(markerId, marker);
        });
    }

    function updateMarkerIcons() {
        bankMarkers.forEach(function (marker, id) {
            const bank = banks.find((item) => String(item.id) === String(id));
            if (bank) {
                marker.setIcon(createRecycleIcon(bank));
                marker.setPopupContent(createPopup(bank));
            }
        });
    }

    function focusBankOnMap(bank, scrollToMap = true) {
        if (!map || !bank) return;
        const marker = bankMarkers.get(String(bank.id));

        if (scrollToMap && mapSection) {
            mapSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        setTimeout(function () {
            map.invalidateSize(false);
            map.flyTo([bank.latitude, bank.longitude], 16, { animate: true, duration: 0.65 });
            if (marker) {
                setTimeout(() => marker.openPopup(), 550);
            }
        }, scrollToMap ? 350 : 50);
    }

    function calculateNearestBank() {
        if (!userPosition || !banks.length) {
            nearestBank = null;
            nearestInfo.innerHTML = 'Bank sampah terdekat: <strong class="text-[#8CFC6F]">Belum tersedia</strong>';
            return;
        }

        let closest = null;
        let closestDistance = Infinity;

        banks.forEach(function (bank) {
            if (!Number.isFinite(bank.latitude) || !Number.isFinite(bank.longitude)) return;
            const distance = calculateDistance(userPosition.lat, userPosition.lng, bank.latitude, bank.longitude);
            bank._distance = distance;
            if (distance < closestDistance) {
                closestDistance = distance;
                closest = bank;
            }
        });

        if (!closest) return;

        nearestBank = closest;
        nearestInfo.innerHTML = `Bank sampah terdekat: <strong class="text-[#8CFC6F]">${escapeHtml(closest.name)}</strong> (${formatDistance(closestDistance)})`;

        updateMarkerIcons();
        renderBankCards();
    }

    function updateUserMarker(position) {
        if (!map) return;

        const latitude = Number(position.coords.latitude);
        const longitude = Number(position.coords.longitude);
        const accuracy = Number(position.coords.accuracy) || 0;

        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) return;

        userPosition = { lat: latitude, lng: longitude, accuracy: accuracy };
        const latLng = [latitude, longitude];

        if (!userMarker) {
            userMarker = L.marker(latLng, {
                icon: createUserIcon(),
                zIndexOffset: 3000,
                keyboard: false
            }).addTo(map);
            userMarker.bindPopup('<strong style="color:#EEF5F1;">Lokasi Saya</strong>');
        } else {
            userMarker.setLatLng(latLng);
        }

        if (!userAccuracyCircle) {
            userAccuracyCircle = L.circle(latLng, {
                radius: Math.max(accuracy, 5),
                color: '#00E3FD',
                fillColor: '#00E3FD',
                fillOpacity: 0.08,
                weight: 1
            }).addTo(map);
        } else {
            userAccuracyCircle.setLatLng(latLng);
            userAccuracyCircle.setRadius(Math.max(accuracy, 5));
        }

        setLocationStatus('Lokasi aktif', 'active');
        calculateNearestBank();
    }

    function handleLocationError(error) {
        let message = 'Lokasi belum tersedia';
        if (error && error.code === 1) message = 'Akses lokasi ditolak';
        else if (error && error.code === 2) message = 'Lokasi tidak tersedia';
        else if (error && error.code === 3) message = 'Permintaan lokasi habis waktu';

        setLocationStatus(message, 'error');
        nearestInfo.innerHTML = 'Bank sampah terdekat: <strong class="text-[#A5ADA9]">Belum diketahui</strong>';
    }

    function startLocationTracking() {
        if (!navigator.geolocation) {
            handleLocationError({ code: 2 });
            return;
        }
        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
        }
        watchId = navigator.geolocation.watchPosition(updateUserMarker, handleLocationError, GEO_OPTIONS);
    }

    function showLocationPermissionPrompt() {
        locationModal.classList.add('show');
        locationModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        allowLocationButton?.focus();
    }

    function hideLocationPermissionPrompt() {
        locationModal.classList.remove('show');
        locationModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function requestUserLocation() {
        if (locationRequestInProgress) return;
        if (!navigator.geolocation) {
            handleLocationError({ code: 2 });
            return;
        }

        locationRequestInProgress = true;
        hideLocationPermissionPrompt();
        startLocationTracking();
        navigator.geolocation.getCurrentPosition(updateUserMarker, handleLocationError, GEO_OPTIONS);

        setTimeout(() => {
            locationRequestInProgress = false;
        }, 1500);
    }

    myLocationButton?.addEventListener('click', function () {
        if (!userPosition) {
            showLocationPermissionPrompt();
            return;
        }
        map.invalidateSize(false);
        map.flyTo([userPosition.lat, userPosition.lng], 16, { animate: true, duration: 0.7 });
        setTimeout(() => userMarker && userMarker.openPopup(), 700);
    });

    allowLocationButton?.addEventListener('click', requestUserLocation);

    laterLocationButton?.addEventListener('click', function () {
        hideLocationPermissionPrompt();
        setLocationStatus('Lokasi belum diaktifkan', '');
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && locationModal.classList.contains('show')) {
            hideLocationPermissionPrompt();
            myLocationButton?.focus();
        }
    });

    bankSearch?.addEventListener('input', renderBankCards);
    bankStatusFilter?.addEventListener('change', renderBankCards);
    resetFilter?.addEventListener('click', function () {
        bankSearch.value = '';
        bankStatusFilter.value = 'all';
        renderBankCards();
    });

    async function loadBanks() {
        loadingState.classList.remove('hidden');
        try {
            const response = await fetch(API_URL, {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
                cache: 'default'
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const result = await response.json();
            const rawData = Array.isArray(result)
                ? result
                : (result && Array.isArray(result.data) ? result.data : []);

            banks = rawData
                .map(normalizeBank)
                .filter((bank) => Number.isFinite(bank.latitude) && Number.isFinite(bank.longitude));

            updateStatistics();
            renderBankMarkers();
            renderBankCards();

            if (userPosition) {
                calculateNearestBank();
            }
        } catch (error) {
            console.error('Bank Sampah API Error:', error);
            resultCount.textContent = 'Gagal memuat data';
            bankGrid.innerHTML = `
                <div class="kn-alert-error col-span-full p-6 text-center">
                    <p class="font-semibold">Gagal memuat data Bank Sampah.</p>
                    <p class="mt-1 text-xs">Pastikan endpoint /api/bank-sampah aktif lalu muat ulang halaman.</p>
                </div>
            `;
        } finally {
            loadingState.classList.add('hidden');
        }
    }

    const bootLeaflet = () => {
        if (typeof window.L === 'undefined') {
            setTimeout(bootLeaflet, 60);
            return;
        }
        initializeMap();
        loadBanks();
        setTimeout(showLocationPermissionPrompt, 350);
    };

    bootLeaflet();

    window.addEventListener('resize', () => {
        if (map) requestAnimationFrame(() => map.invalidateSize(false));
    });

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && map) requestAnimationFrame(() => map.invalidateSize(false));
    });

    window.addEventListener('beforeunload', () => {
        if (watchId !== null && navigator.geolocation) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }
    });
});
</script>
@endpush

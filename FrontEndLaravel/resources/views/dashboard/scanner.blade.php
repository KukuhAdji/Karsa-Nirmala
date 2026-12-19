@extends('layouts.app')

@section('title', 'Pemindai Sampah - Karsa Nirmala')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 pb-12">

    @if (session('success'))
        <div class="kn-alert-success text-sm font-medium" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="kn-feature-card space-y-6">
        <div class="flex flex-col justify-between gap-4 border-b border-[#424947] pb-5 sm:flex-row sm:items-end">
            <div>
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Computer Vision Klasifikasi</p>
                <h1 class="type-headline-md mt-2">
                    Pemindai Sampah Karsa Nirmala
                </h1>
                <p class="type-body-md mt-2">
                    Aktifkan kamera langsung atau unggah foto sampah untuk mengenali kategori dan langkah pengelolaannya.
                </p>
            </div>
            <a href="{{ route('scanner.history') }}" class="btn-ghost-neon shrink-0 !min-h-[44px] !px-4 !py-2 !text-xs">
                Riwayat Scan
            </a>
        </div>

        {{-- Viewport Frame --}}
        <div class="relative overflow-hidden rounded-2xl border border-[#424947] bg-[#0D1513]">
            <video
                id="cameraVideo"
                width="960"
                height="540"
                class="hidden h-[280px] w-full object-cover sm:h-[380px]"
                autoplay
                muted
                playsinline
            ></video>

            <img
                id="preview"
                width="960"
                height="540"
                class="hidden h-[280px] w-full object-contain bg-[#09100E] sm:h-[380px]"
                alt="Pratinjau citra sampah yang dipindai"
            >

            <div id="cameraFallback" class="flex h-[280px] w-full flex-col items-center justify-center gap-3 px-6 text-center sm:h-[380px]">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#8CFC6F]/40 bg-[#131B19] text-[#8CFC6F]" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z" />
                        <circle cx="12" cy="13" r="3" />
                    </svg>
                </span>
                <p class="font-editorial text-xl text-[#EEF5F1]">Pratinjau kamera atau foto akan tampil di sini</p>
                <p class="max-w-md text-sm text-[#A5ADA9]">Pilih tombol Aktifkan Kamera untuk memindai langsung, atau Unggah Foto dari penyimpanan perangkat Anda.</p>
            </div>
        </div>

        <canvas id="canvas" class="hidden"></canvas>

        {{-- Action Controls --}}
        <div class="flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:flex-wrap sm:items-center">
            <button id="startCamera" type="button" class="btn-pill-neon">
                Aktifkan Kamera
            </button>

            <button id="captureBtn" type="button" class="btn-outline-neon hidden !border-[#00E3FD] !text-[#00E3FD]">
                Ambil Gambar
            </button>

            <button id="stopCamera" type="button" class="btn-ghost-neon hidden">
                Hentikan Kamera
            </button>

            <label for="imageInput" class="btn-outline-neon cursor-pointer">
                <span>Unggah Foto Sampah</span>
                <input type="file" accept="image/*" id="imageInput" class="sr-only">
            </label>
        </div>

        <p id="cameraHint" class="text-center text-xs text-[#A5ADA9]" role="status">
            Izinkan akses kamera peramban bila ingin memindai objek secara langsung.
        </p>

        {{-- Classification Output Panel --}}
        <div class="kn-panel p-5 sm:p-7">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="w-full space-y-2.5">
                    <p class="type-mono-sm text-xs text-[#00E3FD]">Hasil Identifikasi</p>
                    <h2 id="resultCategory" class="font-editorial text-3xl font-semibold tracking-tight text-[#EEF5F1] sm:text-4xl">
                        Menunggu pemindaian
                    </h2>

                    <div class="space-y-2 pt-1">
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-[#18211F]">
                            <div id="scanProgress" class="h-full w-0 rounded-full bg-gradient-to-r from-[#39FF14] to-[#00E3FD] transition-all duration-500"></div>
                        </div>
                        <p id="resultCategoryType" class="text-sm text-[#A5ADA9]" role="status">
                            Pilih atau ambil foto sampah untuk memulai analisis.
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 flex-col items-stretch gap-2 sm:items-end">
                    <button id="saveScanBtn" type="button" class="btn-pill-neon hidden !min-h-[46px] !px-5 !py-2.5 !text-sm">
                        Simpan Scan
                    </button>
                    <p id="saveStatus" class="hidden text-xs font-medium text-[#8CFC6F]" role="status"></p>
                </div>
            </div>

            {{-- Confidence Meter --}}
            <div class="mt-6 space-y-2 border-t border-[#424947] pt-5">
                <div class="flex items-center justify-between">
                    <span class="type-mono-sm text-xs text-[#A5ADA9]">Tingkat Keyakinan Prediksi</span>
                    <span id="confidenceValue" class="font-mono-telemetry text-base font-medium text-[#8CFC6F]">0%</span>
                </div>
                <div class="h-3 overflow-hidden rounded-full bg-[#18211F]">
                    <div id="confidenceBar" class="h-full rounded-full bg-gradient-to-r from-[#8CFC6F] to-[#00E3FD] transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>

            {{-- Nearby Waste Banks --}}
            <div id="nearbyBanksSection" class="kn-panel-low mt-6 hidden p-4 sm:p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="font-editorial text-xl font-semibold text-[#EEF5F1]">
                            Bank Sampah Terdekat
                        </h3>
                        <p id="nearbyBanksStatus" class="mt-1 text-xs text-[#A5ADA9]">
                            Mencari lokasi bank sampah...
                        </p>
                    </div>
                    <button id="nearbyBanksRetry" type="button" class="btn-ghost-neon hidden !min-h-[40px] !px-3.5 !py-1.5 !text-xs">
                        Coba lagi
                    </button>
                </div>

                <div id="nearbyBanksList" class="mt-4 space-y-2.5"></div>
            </div>

            {{-- YouTube Tutorial --}}
            <div id="youtubeSection" class="kn-panel-low mt-6 hidden p-4 sm:p-5">
                <p class="type-mono-sm text-xs text-[#00E3FD]">Rujukan Video</p>
                <h3 class="font-editorial mt-1 text-xl font-semibold text-[#EEF5F1]">
                    Tutorial Pengolahan Sampah
                </h3>
                <p id="youtubeTitle" class="mt-1.5 text-sm text-[#A5ADA9]"></p>
                <a
                    id="youtubeLink"
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-outline-neon mt-4 !min-h-[44px] !px-4 !py-2 !text-sm"
                >
                    Tonton Tutorial di YouTube
                </a>
            </div>

            {{-- Waste Management Recommendations --}}
            <div class="kn-panel-low mt-6 p-4 sm:p-5">
                <p class="type-mono-sm text-xs text-[#8CFC6F]">Panduan Pengelolaan</p>
                <h3 class="font-editorial mt-1 text-xl font-semibold text-[#EEF5F1]">
                    Rekomendasi Pemilahan &amp; Daur Ulang
                </h3>
                <div id="recommendations" class="mt-3 space-y-2 text-sm leading-relaxed text-[#EEF5F1]">
                    <p class="text-[#A5ADA9]">Mulai pemindaian kamera atau unggah foto terlebih dahulu untuk menampilkan rekomendasi pengelolaan.</p>
                </div>
            </div>

            <button id="askAssistantBtn" type="button" class="btn-outline-neon mt-6 w-full">
                Tanyakan Pengolahan Lanjutan ke Asisten Nirmala
            </button>
        </div>
    </section>
</div>

<script>
const FASTAPI_URL = "{{ env('FASTAPI_URL', 'http://127.0.0.1:8001') }}".replace(/\/+$/g, '');
const PREDICT_ENDPOINT = `${FASTAPI_URL}/predict`;
const CHAT_PAGE_URL = "{{ route('chatbot') }}";
const cameraVideo = document.getElementById('cameraVideo');
const preview = document.getElementById('preview');
const cameraFallback = document.getElementById('cameraFallback');
const canvas = document.getElementById('canvas');
const startCameraBtn = document.getElementById('startCamera');
const captureBtn = document.getElementById('captureBtn');
const stopCameraBtn = document.getElementById('stopCamera');
const imageInput = document.getElementById('imageInput');
const askAssistantBtn = document.getElementById('askAssistantBtn');
const cameraHint = document.getElementById('cameraHint');
const saveScanBtn = document.getElementById('saveScanBtn');
const saveStatus = document.getElementById('saveStatus');
const resultCategory = document.getElementById('resultCategory');
const resultCategoryType = document.getElementById('resultCategoryType');
const confidenceBar = document.getElementById('confidenceBar');
const confidenceValue = document.getElementById('confidenceValue');
const recommendations = document.getElementById('recommendations');
const scanProgress = document.getElementById('scanProgress');
const nearbyBanksSection = document.getElementById('nearbyBanksSection');
const nearbyBanksStatus = document.getElementById('nearbyBanksStatus');
const nearbyBanksList = document.getElementById('nearbyBanksList');
const nearbyBanksRetry = document.getElementById('nearbyBanksRetry');
const BANKS_ENDPOINT = '/api/bank-sampah';

let cameraStream = null;
let currentImageFile = null;
let currentUserLocation = null;
let currentCategoryKey = null;
let currentPredictedClass = null;
let currentRecommendations = [
    'Mulai pemindaian kamera atau unggah foto terlebih dahulu untuk menampilkan rekomendasi pengelolaan.'
];
let currentYoutube = {
    title: 'Tutorial Pengelolaan Sampah',
    url: '#'
};

const classLabels = {
    accu: 'Accu',
    battery: 'Baterai',
    botol_kaca: 'Botol Kaca',
    botol_plastik: 'Botol Plastik',
    buah_sayur: 'Buah & Sayur',
    bungkus_plastik_makanan: 'Bungkus Plastik Makanan',
    cup_plastik: 'Cup Plastik',
    kaleng_minuman: 'Kaleng Minuman',
    kardus: 'Kardus',
    kertas: 'Kertas',
    pakaian: 'Pakaian',
    sepatu: 'Sepatu',
    sisa_makanan: 'Sisa Makanan'
};

const categoryNames = {
    organik: 'Organik',
    anorganik: 'Anorganik',
    'e-waste': 'Limbah Elektronik'
};

const categoryRecommendations = {
    organik: [
        'Pisahkan sampah organik dari sampah lainnya.',
        'Taruh pada tempat kompos atau tempat sampah organik.',
        'Gunakan sampah organik untuk kompos atau pupuk tanaman.'
    ],
    anorganik: [
        'Bersihkan sampah anorganik sebelum dibuang.',
        'Masukkan ke dalam tempat sampah daur ulang yang sesuai.',
        'Pisahkan plastik, kaca, kertas, dan logam.'
    ],
    'e-waste': [
        'Kumpulkan limbah elektronik di tempat khusus e-waste.',
        'Jangan buang bersama sampah biasa.',
        'Lepaskan baterai sebelum dibuang jika memungkinkan.'
    ]
};

function showPreview(imageSrc) {
    preview.src = imageSrc;
    preview.classList.remove('hidden');
    cameraVideo.classList.add('hidden');
    cameraFallback.classList.add('hidden');
    cameraHint.textContent = 'Gambar siap dianalisis oleh model klasifikasi.';
    saveScanBtn.classList.remove('hidden');
}

function getReadableLabel(classKey) {
    return classLabels[classKey] || classKey.replace(/_/g, ' ');
}

function getRecommendations(category, predictedClass) {
    const categoryKey = category || 'anorganik';
    const baseRecommendations = categoryRecommendations[categoryKey] || categoryRecommendations.anorganik;
    const extra = predictedClass ? [`Pastikan ${getReadableLabel(predictedClass)} dibuang dengan benar sesuai kategori.`] : [];
    return [...extra, ...baseRecommendations];
}

function formatDistance(distanceKm) {
    if (distanceKm < 1) {
        return `${Math.round(distanceKm * 1000)} m`;
    }
    return `${distanceKm.toFixed(1)} km`;
}

function calculateDistanceKm(latitude1, longitude1, latitude2, longitude2) {
    const earthRadiusKm = 6371;
    const latitudeDelta = (latitude2 - latitude1) * Math.PI / 180;
    const longitudeDelta = (longitude2 - longitude1) * Math.PI / 180;
    const latitude1Radians = latitude1 * Math.PI / 180;
    const latitude2Radians = latitude2 * Math.PI / 180;
    const haversine = Math.sin(latitudeDelta / 2) ** 2
        + Math.sin(longitudeDelta / 2) ** 2
        * Math.cos(latitude1Radians)
        * Math.cos(latitude2Radians);

    return earthRadiusKm * 2 * Math.atan2(Math.sqrt(haversine), Math.sqrt(1 - haversine));
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function renderNearbyBanks(banks, userLatitude, userLongitude) {
    const nearestBanks = banks
        .map(bank => ({
            ...bank,
            distanceKm: calculateDistanceKm(
                userLatitude,
                userLongitude,
                Number(bank.latitude),
                Number(bank.longitude)
            )
        }))
        .filter(bank => Number.isFinite(bank.distanceKm))
        .sort((first, second) => first.distanceKm - second.distanceKm)
        .slice(0, 3);

    if (!nearestBanks.length) {
        nearbyBanksStatus.textContent = 'Belum ada data bank sampah dengan koordinat valid.';
        nearbyBanksList.innerHTML = '';
        return;
    }

    nearbyBanksStatus.textContent = 'Diurutkan berdasarkan jarak terdekat dari lokasi Anda.';
    nearbyBanksList.innerHTML = nearestBanks.map((bank, index) => {
        const name = escapeHtml(bank.name || 'Bank Sampah');
        const address = escapeHtml(bank.address || 'Alamat belum tersedia');
        const distance = formatDistance(bank.distanceKm);
        const mapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${bank.latitude},${bank.longitude}`)}`;

        return `
            <div class="rounded-xl border border-[#424947] bg-[#131B19] p-3.5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold text-[#EEF5F1]">${index + 1}. ${name}</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#A5ADA9]">${address}</p>
                    </div>
                    <span class="kn-badge kn-badge--primary shrink-0">
                        ${distance}
                    </span>
                </div>
                <a
                    href="${mapsUrl}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-2.5 inline-flex min-h-[36px] items-center text-xs font-semibold text-[#00E3FD] hover:underline">
                    Buka rute di Google Maps
                </a>
            </div>
        `;
    }).join('');
}

async function loadNearbyBanks() {
    nearbyBanksSection.classList.remove('hidden');
    nearbyBanksRetry.classList.add('hidden');
    nearbyBanksStatus.textContent = 'Meminta izin lokasi...';
    nearbyBanksList.innerHTML = '';

    if (!navigator.geolocation) {
        nearbyBanksStatus.textContent = 'Peramban ini tidak mendukung akses lokasi.';
        nearbyBanksRetry.classList.remove('hidden');
        return;
    }

    navigator.geolocation.getCurrentPosition(async position => {
        const userLatitude = Number(position.coords.latitude);
        const userLongitude = Number(position.coords.longitude);
        currentUserLocation = { latitude: userLatitude, longitude: userLongitude };

        try {
            nearbyBanksStatus.textContent = 'Mengambil data bank sampah...';
            const response = await fetch(BANKS_ENDPOINT, {
                headers: { 'Accept': 'application/json' }
            });
            const result = await response.json();

            if (!response.ok || !result.success || !Array.isArray(result.data)) {
                throw new Error(result.message || 'Data bank sampah tidak tersedia.');
            }

            renderNearbyBanks(result.data, userLatitude, userLongitude);
        } catch (error) {
            nearbyBanksStatus.textContent = error.message || 'Gagal mengambil data bank sampah.';
            nearbyBanksRetry.classList.remove('hidden');
            console.error(error);
        }
    }, error => {
        const messages = {
            1: 'Izin lokasi ditolak. Aktifkan izin lokasi untuk melihat bank sampah terdekat.',
            2: 'Lokasi tidak dapat ditemukan. Pastikan GPS atau jaringan aktif.',
            3: 'Permintaan lokasi habis waktu. Silakan coba lagi.'
        };
        nearbyBanksStatus.textContent = messages[error.code] || 'Lokasi tidak dapat diakses.';
        nearbyBanksRetry.classList.remove('hidden');
    }, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 300000
    });
}

function updateYoutubeTutorial(category) {
    const youtubeSection = document.getElementById('youtubeSection');
    const youtubeTitle = document.getElementById('youtubeTitle');
    const youtubeLink = document.getElementById('youtubeLink');

    if (currentYoutube && currentYoutube.title && currentYoutube.url && currentYoutube.url !== '#') {
        youtubeTitle.textContent = currentYoutube.title;
        youtubeLink.textContent = 'Tonton Tutorial di YouTube';
        youtubeLink.href = currentYoutube.url;
        youtubeLink.onclick = null;
        youtubeSection.classList.remove('hidden');
        return;
    }

    const searchQuery = encodeURIComponent(`cara daur ulang sampah ${category || 'rumah tangga'}`);
    youtubeTitle.textContent = `Telusuri panduan video pengolahan sampah ${categoryNames[category] || 'terkait'} di YouTube.`;
    youtubeLink.textContent = 'Cari Tutorial di YouTube';
    youtubeLink.href = `https://www.youtube.com/results?search_query=${searchQuery}`;
    youtubeLink.onclick = null;
    youtubeSection.classList.remove('hidden');
}

function updateResult(label, categoryKey, confidence, recommendationsText) {
    currentCategoryKey = categoryKey || 'anorganik';
    currentPredictedClass = label;

    resultCategory.textContent = label;
    resultCategoryType.textContent = categoryNames[categoryKey] || categoryNames.anorganik;
    scanProgress.style.width = '100%';

    confidenceBar.style.width = `${confidence}%`;
    confidenceValue.textContent = `${confidence}%`;

    currentRecommendations = recommendationsText;

    if (typeof recommendationsText === 'string') {
        recommendations.innerHTML = recommendationsText;
    } else if (Array.isArray(recommendationsText)) {
        recommendations.innerHTML = `
            <ol class="list-decimal space-y-2 pl-5">
                ${recommendationsText.map(item => `<li>${escapeHtml(item)}</li>`).join('')}
            </ol>
        `;
    }

    updateYoutubeTutorial(categoryKey);
    saveScanBtn.classList.remove('hidden');
}

function setStatus(message, isError = false) {
    resultCategoryType.textContent = message;
    scanProgress.style.width = isError ? '40%' : '60%';
    if (isError) {
        scanProgress.classList.remove('from-[#39FF14]', 'to-[#00E3FD]');
        scanProgress.classList.add('from-[#FF7351]', 'to-[#B92902]');
    } else {
        scanProgress.classList.remove('from-[#FF7351]', 'to-[#B92902]');
        scanProgress.classList.add('from-[#39FF14]', 'to-[#00E3FD]');
    }
}

async function startCamera() {
    try {
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment' },
            audio: false
        });

        cameraVideo.srcObject = cameraStream;
        cameraVideo.classList.remove('hidden');
        cameraFallback.classList.add('hidden');
        captureBtn.classList.remove('hidden');
        stopCameraBtn.classList.remove('hidden');
        preview.classList.add('hidden');
        cameraHint.textContent = 'Arahkan kamera ke objek sampah lalu tekan Ambil Gambar.';
    } catch (error) {
        cameraHint.textContent = 'Akses kamera diblokir atau tidak tersedia. Silakan gunakan tombol Unggah Foto Sampah.';
        console.error(error);
    }
}

function stopCamera(showFallback = true) {
    if (cameraStream) {
        cameraStream.getTracks().forEach(track => track.stop());
        cameraStream = null;
    }

    cameraVideo.classList.add('hidden');
    captureBtn.classList.add('hidden');
    stopCameraBtn.classList.add('hidden');

    if (showFallback && preview.classList.contains('hidden')) {
        cameraFallback.classList.remove('hidden');
    } else {
        cameraFallback.classList.add('hidden');
    }
}

async function saveScan() {
    if (!currentImageFile) {
        setStatus('Pilih gambar atau ambil foto terlebih dahulu sebelum menyimpan.', true);
        return;
    }

    const category = currentCategoryKey || 'anorganik';
    const confidence = parseFloat(confidenceValue.textContent.replace('%', '')) || 0;

    let recommendationText = '';
    if (typeof currentRecommendations === 'string') {
        const temp = document.createElement('div');
        temp.innerHTML = currentRecommendations;
        recommendationText = temp.textContent || temp.innerText || '';
    } else if (Array.isArray(currentRecommendations)) {
        recommendationText = currentRecommendations.join('\n');
    } else {
        recommendationText = 'Rekomendasi pengelolaan sampah sesuai kategori.';
    }

    const formData = new FormData();
    formData.append('image', currentImageFile);
    formData.append('category', category);
    formData.append('confidence', confidence);
    formData.append('recommendation', recommendationText);

    saveScanBtn.disabled = true;
    saveScanBtn.textContent = 'Menyimpan...';
    saveStatus.textContent = 'Sedang menyimpan hasil scan...';
    saveStatus.classList.remove('hidden', 'text-[#FF7351]');
    saveStatus.classList.add('text-[#8CFC6F]');

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!csrfToken) {
            throw new Error('Token keamanan halaman tidak tersedia. Muat ulang halaman lalu coba lagi.');
        }

        const response = await fetch('/scanner/upload', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            credentials: 'same-origin',
            body: formData,
        });

        const contentType = response.headers.get('content-type') || '';
        const result = contentType.includes('application/json')
            ? await response.json()
            : { success: false, message: `Server merespons dengan status ${response.status}.` };

        if (!response.ok || !result.success) {
            const validationMessage = result.errors
                ? Object.values(result.errors).flat().join(' ')
                : '';
            throw new Error(validationMessage || result.message || 'Terjadi kesalahan saat menyimpan scan.');
        }

        saveStatus.textContent = 'Hasil scan tersimpan.';
        saveStatus.classList.remove('hidden', 'text-[#FF7351]');
        saveStatus.classList.add('text-[#8CFC6F]');
        saveScanBtn.textContent = 'Tersimpan';
        resultCategoryType.textContent = 'Hasil scan berhasil disimpan ke Riwayat Scan Anda.';
        scanProgress.style.width = '100%';
        currentImageFile = null;
        saveScanBtn.disabled = false;

        setTimeout(() => {
            saveStatus.classList.add('hidden');
            saveScanBtn.textContent = 'Simpan Scan';
        }, 1800);
    } catch (error) {
        saveStatus.textContent = 'Gagal menyimpan hasil scan.';
        saveStatus.classList.remove('hidden', 'text-[#8CFC6F]');
        saveStatus.classList.add('text-[#FF7351]');
        setStatus(error.message, true);
        saveScanBtn.textContent = 'Simpan Scan';
        saveScanBtn.disabled = false;
        console.error(error);
    }
}

async function classifyImage(file) {
    if (!file) {
        setStatus('Berkas gambar tidak ditemukan.', true);
        return;
    }

    scanProgress.classList.remove('from-[#FF7351]', 'to-[#B92902]');
    scanProgress.classList.add('from-[#39FF14]', 'to-[#00E3FD]');
    scanProgress.style.width = '30%';
    resultCategory.textContent = 'Menganalisis citra...';
    resultCategoryType.textContent = 'Sedang mengirim gambar ke layanan klasifikasi...';

    const formData = new FormData();
    formData.append('file', file);

    try {
        const response = await fetch(PREDICT_ENDPOINT, {
            method: 'POST',
            body: formData,
        });

        const data = await response.json();

        if (!response.ok || !data.predicted_class) {
            throw new Error(data.detail || data.error || 'Prediksi gagal dijalankan.');
        }

        scanProgress.style.width = '75%';

        const classLabel = getReadableLabel(data.predicted_class);
        const categoryKey = data.category || 'anorganik';
        const categoryLabel = categoryNames[categoryKey] || categoryNames.anorganik;
        const confidencePercent = Math.round((data.confidence || 0) * 10000) / 100;
        const recommendationsText = data.recommendation || getRecommendations(categoryKey, data.predicted_class);

        if (data.youtube) {
            currentYoutube = data.youtube;
        }

        updateResult(classLabel, categoryKey, confidencePercent, recommendationsText);
        resultCategoryType.textContent = `Prediksi selesai: kategori ${categoryLabel}`;
        currentImageFile = file;
        loadNearbyBanks();
    } catch (error) {
        scanProgress.style.width = '100%';
        resultCategory.textContent = 'Pemindaian belum berhasil';
        resultCategoryType.textContent = error.message || 'Pastikan layanan FastAPI aktif lalu coba kembali.';
        scanProgress.classList.remove('from-[#39FF14]', 'to-[#00E3FD]');
        scanProgress.classList.add('from-[#FF7351]', 'to-[#B92902]');
        console.error(error);
    }
}

startCameraBtn?.addEventListener('click', startCamera);
stopCameraBtn?.addEventListener('click', () => stopCamera(true));
nearbyBanksRetry?.addEventListener('click', loadNearbyBanks);

captureBtn?.addEventListener('click', () => {
    if (!cameraStream) return;

    const width = cameraVideo.videoWidth || 640;
    const height = cameraVideo.videoHeight || 480;

    canvas.width = width;
    canvas.height = height;

    const ctx = canvas.getContext('2d');
    ctx.drawImage(cameraVideo, 0, 0, width, height);

    canvas.toBlob(async blob => {
        if (!blob) {
            setStatus('Tidak dapat menangkap gambar dari kamera.', true);
            return;
        }

        const file = new File([blob], 'scan.jpg', { type: 'image/jpeg' });
        currentImageFile = file;
        showPreview(URL.createObjectURL(blob));
        stopCamera(false);
        await classifyImage(file);
    }, 'image/jpeg');
});

imageInput?.addEventListener('change', function (event) {
    const file = event.target.files[0];
    if (!file) return;

    currentImageFile = file;

    const reader = new FileReader();
    reader.onload = async function (e) {
        showPreview(e.target.result);
        stopCamera(false);
        await classifyImage(file);
    };
    reader.readAsDataURL(file);
});

askAssistantBtn?.addEventListener('click', () => {
    window.location.href = CHAT_PAGE_URL;
});

saveScanBtn?.addEventListener('click', saveScan);
</script>
@endsection

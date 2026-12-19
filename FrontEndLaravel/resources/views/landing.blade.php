@extends('layouts.guest')

@section('title', 'Karsa Nirmala - Sistem Cerdas Pengelolaan Sampah & Ekonomi Sirkular')

@section('content')
    {{-- Sticky Frosted Navigation Track --}}
    <header class="kn-sticky-track sticky top-0 z-50">
        <div class="kn-editorial-container">
            <div class="flex h-20 items-center justify-between gap-4">
                <a href="{{ route('landing') }}" class="flex items-center gap-3" aria-label="Beranda Karsa Nirmala">
                    <img
                        src="{{ asset('images/karsa-nirmala-logo.png') }}"
                        alt="Logo Karsa Nirmala"
                        width="52"
                        height="52"
                        fetchpriority="high"
                        class="h-12 w-12 shrink-0 object-contain sm:h-13 sm:w-13"
                    >
                    <div class="leading-tight">
                        <span class="font-editorial block text-xl font-semibold tracking-tight text-[#EEF5F1] sm:text-2xl">
                            Karsa Nirmala
                        </span>
                        <span class="hidden text-xs text-[#A5ADA9] sm:block">
                            Pengelolaan Sampah &middot; Ekonomi Sirkular
                        </span>
                    </div>
                </a>

                <nav aria-label="Navigasi Utama" class="hidden items-center md:flex">
                    <div class="kn-pill-track">
                        <a href="#features" class="kn-pill-item">
                            Tentang Karsa
                        </a>
                        <a href="{{ route('how-it-works') }}" class="kn-pill-item">
                            Cara Kerja
                        </a>
                        <a href="#pertanyaan" class="kn-pill-item">
                            Tanya Jawab
                        </a>
                    </div>
                </nav>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('login') }}" class="btn-pill-neon hidden md:inline-flex !min-h-[46px] !px-5 !py-2.5 !text-sm">
                        Masuk ke Pemindai
                    </a>

                    <button
                        id="mobileMenuToggle"
                        type="button"
                        aria-label="Buka menu navigasi"
                        aria-controls="mobileMenu"
                        aria-expanded="false"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full border border-[#6F7774] bg-[#0D1513] px-3.5 text-xs font-medium text-[#EEF5F1] transition hover:border-[#8CFC6F] md:hidden"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Menu</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu Sheet --}}
        <div id="mobileMenu" class="hidden border-t border-[#424947] bg-[#0D1513] md:hidden">
            <nav aria-label="Navigasi Seluler" class="kn-editorial-container space-y-2 py-5">
                <a href="#features" class="flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium text-[#EEF5F1] hover:bg-[#18211F]">
                    <span>Tentang Karsa</span>
                </a>
                <a href="{{ route('how-it-works') }}" class="flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium text-[#EEF5F1] hover:bg-[#18211F]">
                    <span>Cara Kerja</span>
                </a>
                <a href="#pertanyaan" class="flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium text-[#EEF5F1] hover:bg-[#18211F]">
                    <span>Tanya Jawab</span>
                </a>
                <div class="pt-3">
                    <a href="{{ route('login') }}" class="btn-pill-neon w-full">
                        Masuk ke Pemindai
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main id="mainContent" class="flex-1">
        {{-- Signature Neural Hero Band (design.md: 567px+ opening band) --}}
        <section class="kn-hero-band flex min-h-[580px] items-center border-b border-[#424947]/60 py-20 sm:py-28">
            <div class="kn-editorial-container">
                <div class="mx-auto max-w-3xl text-center">
                    <h1 class="type-display-lg">
                        Saka Karsa Becik,
                        <span class="block text-[#8CFC6F]">Tumuju Bawana Resik.</span>
                    </h1>

                    <p class="type-body-lg mx-auto mt-7 max-w-2xl">
                        Kenali kategori sampah dari kamera atau berkas foto, pelajari langkah pengelolaannya, temukan Bank Sampah terdekat di Surabaya, dan dukung produk daur ulang warga dalam satu ekosistem terhubung.
                    </p>

                    <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <a href="{{ route('login') }}" class="btn-pill-neon w-full sm:w-auto">
                            <span>Mulai Pindai Sampah</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m13 6 6 6-6 6" />
                            </svg>
                        </a>

                        <a href="{{ route('how-it-works') }}" class="btn-outline-neon w-full sm:w-auto">
                            Pelajari Cara Kerja Sistem
                        </a>
                    </div>

                    <p class="type-mono-sm mt-10 text-[#A5ADA9]">
                        Klasifikasi Citra &middot; Peta GIS Surabaya &middot; Katalog Daur Ulang
                    </p>
                </div>
            </div>
        </section>

        {{-- Asymmetric Editorial Narrative & Real Taxonomy Overview --}}
        <section class="py-16 sm:py-24">
            <div class="kn-editorial-container">
                <div class="grid items-start gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16">
                    <div class="kn-reveal">
                        <p class="type-mono-sm text-[#8CFC6F]">Cakupan Klasifikasi</p>
                        <h2 class="type-headline-md mt-4">
                            Dari pemilahan rumah tangga hingga penyaluran ke Bank Sampah.
                        </h2>
                        <p class="type-body-lg mt-5">
                            Setiap foto yang Anda pindai dipetakan dari 13 kelas objek sampah spesifik ke kelompok pengelolaan yang tepat, dilengkapi saran pemilahan serta rujukan titik Bank Sampah di sekitar Anda.
                        </p>
                        <div class="mt-8 border-t border-[#424947] pt-6">
                            <dl class="grid grid-cols-2 gap-6">
                                <div>
                                    <dt class="type-mono-sm text-xs text-[#A5ADA9]">Objek Terlatih</dt>
                                    <dd class="font-editorial mt-2 text-3xl font-semibold text-[#EEF5F1]">13 kelas objek</dd>
                                    <p class="mt-1 text-xs text-[#A5ADA9]">Botol plastik, kaca, kardus, kertas, baterai, sisa makanan, dan lainnya.</p>
                                </div>
                                <div>
                                    <dt class="type-mono-sm text-xs text-[#A5ADA9]">Jaringan GIS</dt>
                                    <dd class="font-editorial mt-2 text-3xl font-semibold text-[#00E3FD]">15 Bank Sampah</dd>
                                    <p class="mt-1 text-xs text-[#A5ADA9]">Terpetakan di wilayah Surabaya lengkap dengan jadwal operasional.</p>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="kn-panel kn-reveal p-6 sm:p-8">
                        <p class="type-mono-sm text-xs text-[#00E3FD]">Kelompok Sampah yang Dikenali</p>
                        <div class="mt-5 divide-y divide-[#424947]">
                            <div class="py-4 first:pt-0">
                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">Organik</h3>
                                    <span class="kn-badge kn-badge--primary">Kompos &amp; Biopori</span>
                                </div>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#A5ADA9]">
                                    Sisa makanan, buah, dan sayuran yang dapat diolah menjadi kompos rumah tangga atau pupuk tanaman.
                                </p>
                            </div>

                            <div class="py-4">
                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">Anorganik</h3>
                                    <span class="kn-badge kn-badge--cyan">Setor Daur Ulang</span>
                                </div>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#A5ADA9]">
                                    Botol plastik, cup plastik, bungkus kemasan, botol kaca, kaleng minuman, kertas, kardus, pakaian, dan sepatu.
                                </p>
                            </div>

                            <div class="py-4 last:pb-0">
                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">Limbah Elektronik (E-Waste)</h3>
                                    <span class="kn-badge kn-badge--violet">Penanganan Khusus</span>
                                </div>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#A5ADA9]">
                                    Baterai dan aki bekas yang memerlukan pengumpulan terpisah agar komponen berbahayanya tidak mencemari tanah.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Core Features: Flagship Lead + 2-Column Responsive Glassmorphic Cards --}}
        <section id="features" class="kn-section-transition border-t border-[#424947]/60 py-20 sm:py-28">
            <div class="kn-editorial-container">
                <div class="max-w-2xl kn-reveal">
                    <p class="type-mono-sm text-[#8CFC6F]">Ekosistem Karsa Nirmala</p>
                    <h2 class="type-headline-lg mt-4">
                        Empat ruang kerja yang saling menyambung.
                    </h2>
                    <p class="type-body-lg mt-4">
                        Mulai dari mengenali satu jenis sampah di tangan Anda hingga menemukan fasilitas pengolahan dan produk sirkular dari Bank Sampah mitra.
                    </p>
                </div>

                {{-- Flagship Feature Card (Full-width hierarchy anchor, R-14) --}}
                <article class="kn-feature-card kn-reveal mt-12">
                    <div class="grid items-center gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                        <div>
                            <p class="type-mono-sm text-[#8CFC6F]">01 &middot; Computer Vision MobileNetV2</p>
                            <h3 class="type-headline-md mt-3">
                                Pemindai Sampah Kamera &amp; Unggah Citra
                            </h3>
                            <p class="type-body-lg mt-4">
                                Arahkan kamera perangkat atau pilih foto dari galeri. Model klasifikasi membaca pola visual objek, menampilkan persentase keyakinan, menyusun langkah pemilahan, dan menyimpan riwayatnya ke akun Anda.
                            </p>
                            <div class="mt-7 flex flex-wrap gap-3">
                                <a href="{{ route('login') }}" class="btn-pill-neon !min-h-[46px] !px-5 !py-2.5 !text-sm">
                                    Coba Pemindai Sekarang
                                </a>
                                <a href="{{ route('how-it-works') }}" class="btn-ghost-neon">
                                    Lihat Alur Pemindaian
                                </a>
                            </div>
                        </div>

                        <div class="kn-media-frame border border-[#424947] p-6">
                            <p class="type-mono-sm text-xs text-[#00E3FD]">Contoh Keluaran Klasifikasi</p>
                            <p class="font-editorial mt-3 text-3xl font-semibold text-[#EEF5F1]">Botol Plastik</p>
                            <p class="mt-1 text-sm text-[#8CFC6F]">Kategori: Anorganik &middot; Tingkat keyakinan terukur</p>
                            <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-[#18211F]">
                                <div class="h-full w-4/5 rounded-full bg-gradient-to-r from-[#39FF14] to-[#00E3FD]"></div>
                            </div>
                            <ul class="mt-5 space-y-2 text-sm text-[#A5ADA9]">
                                <li>1. Kosongkan sisa cairan dan bilas botol sebelum disetor.</li>
                                <li>2. Pisahkan tutup dan tekan botol untuk menghemat ruang simpan.</li>
                                <li>3. Salurkan ke Bank Sampah terdekat melalui peta GIS.</li>
                            </ul>
                        </div>
                    </div>
                </article>

                {{-- Responsive 2-Column Glassmorphic Feature Grid (design.md spec) --}}
                <div class="kn-card-grid-2 mt-8">
                    <article class="kn-feature-card kn-reveal flex flex-col justify-between">
                        <div>
                            <p class="type-mono-sm text-[#00E3FD]">02 &middot; Peta Interaktif Leaflet</p>
                            <h3 class="font-editorial mt-3 text-3xl font-semibold tracking-tight text-[#EEF5F1]">
                                Sistem Informasi Geografis Bank Sampah
                            </h3>
                            <p class="type-body-md mt-4">
                                Pantau titik lokasi Bank Sampah di Surabaya secara langsung, lihat status jam buka harian, hitung jarak dari posisi GPS Anda, dan buka navigasi Google Maps maupun kontak WhatsApp pengelola.
                            </p>
                        </div>
                        <div class="mt-6 border-t border-[#424947] pt-4 text-xs font-mono-telemetry uppercase tracking-wider text-[#A5ADA9]">
                            Deteksi jarak terdekat &middot; Filter status buka/tutup
                        </div>
                    </article>

                    <article class="kn-feature-card kn-reveal flex flex-col justify-between">
                        <div>
                            <div class="kn-media-frame mb-5 h-44">
                                <img
                                    src="{{ asset('images/tas-belanja-kain-daur ulang.jpg') }}"
                                    alt="Produk tas belanja hasil daur ulang Bank Sampah"
                                    width="640"
                                    height="360"
                                    loading="lazy"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                            <p class="type-mono-sm text-[#8CFC6F]">03 &middot; Ekonomi Sirkular</p>
                            <h3 class="font-editorial mt-3 text-3xl font-semibold tracking-tight text-[#EEF5F1]">
                                Marketplace Produk Olahan Daur Ulang
                            </h3>
                            <p class="type-body-md mt-4">
                                Jelajahi katalog karya daur ulang dari masing-masing Bank Sampah, lakukan pemesanan dengan pembayaran QRIS resmi milik unit Bank Sampah terkait, dan pantau verifikasi pesanan dari akun Anda.
                            </p>
                        </div>
                    </article>

                    <article class="kn-feature-card kn-reveal flex flex-col justify-between lg:col-span-2">
                        <div class="grid items-center gap-6 md:grid-cols-[auto_1fr_auto]">
                            <img
                                src="{{ asset('images/chatbot-avatar-peri.png') }}"
                                alt="Ilustrasi Asisten Edukasi Peri Nirmala"
                                width="72"
                                height="72"
                                loading="lazy"
                                class="h-18 w-18 rounded-2xl border border-[#8CFC6F]/40 bg-[#0D1513] object-cover"
                            >
                            <div>
                                <p class="type-mono-sm text-[#AC8AFF]">04 &middot; Konsultasi Pengelolaan</p>
                                <h3 class="font-editorial mt-2 text-3xl font-semibold tracking-tight text-[#EEF5F1]">
                                    Asisten Edukasi Peri Nirmala
                                </h3>
                                <p class="type-body-md mt-2">
                                    Tanyakan cara memilah kemasan berlapis, mengolah kompos tanpa bau, atau menyiapkan setoran sampah bernilai ekonomi melalui percakapan interaktif yang terhubung ke layanan bahasa Karsa Nirmala.
                                </p>
                            </div>
                            <a href="{{ route('login') }}" class="btn-outline-neon shrink-0">
                                Mulai Bertanya
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        {{-- Signature Question Accordion (design.md: faq-row 75px hairline) --}}
        <section id="pertanyaan" class="border-t border-[#424947]/60 py-20 sm:py-24">
            <div class="kn-editorial-container">
                <div class="max-w-2xl kn-reveal">
                    <p class="type-mono-sm text-[#00E3FD]">Pertanyaan Pengguna</p>
                    <h2 class="type-headline-md mt-3">
                        Hal penting sebelum memindai dan menyetor sampah.
                    </h2>
                </div>

                <div class="mt-10 border-t border-[#424947]">
                    <details class="kn-faq-row group">
                        <summary class="kn-faq-summary">
                            <span>Jenis sampah apa saja yang dapat dikenali oleh Pemindai Karsa Nirmala?</span>
                            <span class="font-mono-telemetry text-sm text-[#8CFC6F] transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="pb-6 pr-8 text-base leading-relaxed text-[#A5ADA9]">
                            Pemindai mengenali 13 kelas objek sampah harian: aki, baterai, botol kaca, botol plastik, buah dan sayur, bungkus plastik makanan, cup plastik, kaleng minuman, kardus, kertas, pakaian, sepatu, serta sisa makanan. Setiap objek otomatis dikelompokkan ke kategori Organik, Anorganik, atau Limbah Elektronik.
                        </div>
                    </details>

                    <details class="kn-faq-row group">
                        <summary class="kn-faq-summary">
                            <span>Bagaimana cara menemukan Bank Sampah terdekat setelah hasil scan keluar?</span>
                            <span class="font-mono-telemetry text-sm text-[#8CFC6F] transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="pb-6 pr-8 text-base leading-relaxed text-[#A5ADA9]">
                            Saat izin lokasi diaktifkan di peramban, halaman Pemindai maupun halaman Peta GIS menghitung jarak dari koordinat Anda ke 15 Bank Sampah terdaftar di Surabaya dan mengurutkan titik terdekat beserta tautan rute Google Maps.
                        </div>
                    </details>

                    <details class="kn-faq-row group">
                        <summary class="kn-faq-summary">
                            <span>Bagaimana mekanisme pembayaran produk daur ulang di Marketplace?</span>
                            <span class="font-mono-telemetry text-sm text-[#8CFC6F] transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="pb-6 pr-8 text-base leading-relaxed text-[#A5ADA9]">
                            Setiap Bank Sampah mengelola katalog produk dan kode QRIS resminya sendiri. Pembeli memilih jumlah produk, memindai QRIS Bank Sampah terkait, lalu mengunggah bukti pembayaran pada formulir pesanan untuk diverifikasi langsung oleh admin Bank Sampah tersebut.
                        </div>
                    </details>
                </div>
            </div>
        </section>
    </main>

    {{-- Editorial Footer --}}
    <footer class="border-t border-[#424947] bg-[#0D1513] py-14">
        <div class="kn-editorial-container flex flex-col items-start justify-between gap-8 sm:flex-row sm:items-center">
            <div>
                <p class="font-editorial text-2xl font-semibold text-[#EEF5F1]">
                    Karsa Nirmala
                </p>
                <p class="mt-2 text-sm text-[#A5ADA9]">
                    Sistem Cerdas Rekomendasi Pengelolaan Sampah Terintegrasi Computer Vision, GIS, dan Asisten Edukasi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('how-it-works') }}" class="btn-ghost-neon">
                    Cara Kerja
                </a>
                <a href="{{ route('login') }}" class="btn-pill-neon !min-h-[46px] !px-5 !py-2.5 !text-sm">
                    Masuk Akun
                </a>
            </div>
        </div>
    </footer>
@endsection

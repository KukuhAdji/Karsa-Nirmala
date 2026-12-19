@extends('layouts.guest')

@section('title', 'Cara Kerja Karsa Nirmala')

@section('content')
    <header class="kn-sticky-track sticky top-0 z-50">
        <div class="kn-editorial-container flex h-20 items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-3" aria-label="Kembali ke Beranda Karsa Nirmala">
                <img
                    src="{{ asset('images/karsa-nirmala-logo.png') }}"
                    alt="Logo Karsa Nirmala"
                    width="48"
                    height="48"
                    fetchpriority="high"
                    class="h-12 w-12 object-contain"
                >
                <span class="font-editorial text-xl font-semibold tracking-tight text-[#EEF5F1] sm:text-2xl">
                    Karsa Nirmala
                </span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="btn-ghost-neon hidden sm:inline-flex">
                    Beranda
                </a>
                <a href="{{ route('login') }}" class="btn-pill-neon !min-h-[46px] !px-5 !py-2.5 !text-sm">
                    Buka Pemindai
                </a>
            </div>
        </div>
    </header>

    <main id="mainContent" class="flex-1">
        {{-- Hero Band --}}
        <section class="kn-hero-band border-b border-[#424947]/60 py-20 sm:py-24">
            <div class="kn-editorial-container">
                <p class="type-mono-sm text-[#8CFC6F]">Cara Kerja Karsa Nirmala</p>
                <h1 class="type-headline-lg mt-4 max-w-3xl">
                    Dari kenali sampah hingga ambil tindakan nyata.
                </h1>
                <p class="type-body-lg mt-6 max-w-2xl">
                    Ikuti rangkaian alur terpadu untuk memindai objek sampah, mempelajari rekomendasi pengelolaannya, menyimpan catatan riwayat, hingga menyalurkannya ke Bank Sampah terdekat.
                </p>
            </div>
        </section>

        {{-- 4-Stage Editorial Timeline Rail (avoids 3-step AI template while preserving all workflow milestones) --}}
        <section class="py-16 sm:py-24">
            <div class="kn-editorial-container">
                <div class="relative space-y-8 border-l border-[#424947] pl-6 sm:pl-10">

                    <article class="kn-feature-card kn-reveal relative">
                        <span class="absolute -left-[33px] top-9 h-3.5 w-3.5 rounded-full border-2 border-[#09100E] bg-[#8CFC6F] sm:-left-[49px]" aria-hidden="true"></span>
                        <p class="type-mono-sm text-[#8CFC6F]">Tahap 01 &middot; Input Visual</p>
                        <h2 class="font-editorial mt-2 text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                            Ambil atau unggah foto
                        </h2>
                        <p class="type-body-md mt-3">
                            Masuk ke halaman Pemindai Sampah, aktifkan pratinjau kamera perangkat secara langsung untuk menangkap objek, atau pilih berkas foto sampah dari penyimpanan perangkat Anda.
                        </p>
                    </article>

                    <article class="kn-feature-card kn-reveal relative">
                        <span class="absolute -left-[33px] top-9 h-3.5 w-3.5 rounded-full border-2 border-[#09100E] bg-[#00E3FD] sm:-left-[49px]" aria-hidden="true"></span>
                        <p class="type-mono-sm text-[#00E3FD]">Tahap 02 &middot; Klasifikasi Model</p>
                        <h2 class="font-editorial mt-2 text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                            AI mengenali sampah
                        </h2>
                        <p class="type-body-md mt-3">
                            Layanan klasifikasi menganalisis citra untuk mengenali jenis objek beserta kategori Organik, Anorganik, atau Limbah Elektronik, menampilkan tingkat keyakinan prediksi, serta menyajikan rekomendasi pengelolaan dan rujukan video tutorial.
                        </p>
                    </article>

                    <article class="kn-feature-card kn-reveal relative">
                        <span class="absolute -left-[33px] top-9 h-3.5 w-3.5 rounded-full border-2 border-[#09100E] bg-[#8CFC6F] sm:-left-[49px]" aria-hidden="true"></span>
                        <p class="type-mono-sm text-[#8CFC6F]">Tahap 03 &middot; Dokumentasi Akun</p>
                        <h2 class="font-editorial mt-2 text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                            Hasil scan tersimpan di Riwayat
                        </h2>
                        <p class="type-body-md mt-3">
                            Tekan tombol Simpan Scan untuk mencatat foto, kategori, persentase keyakinan, dan saran pengolahan ke dalam basis data akun Anda sehingga dapat ditinjau kembali kapan pun melalui menu Riwayat Scan.
                        </p>
                    </article>

                    <article class="kn-feature-card kn-reveal relative">
                        <span class="absolute -left-[33px] top-9 h-3.5 w-3.5 rounded-full border-2 border-[#09100E] bg-[#AC8AFF] sm:-left-[49px]" aria-hidden="true"></span>
                        <p class="type-mono-sm text-[#AC8AFF]">Tahap 04 &middot; Aksi Sirkular</p>
                        <h2 class="font-editorial mt-2 text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                            Salurkan ke Bank Sampah &amp; jelajahi produk sirkular
                        </h2>
                        <p class="type-body-md mt-3">
                            Gunakan daftar Bank Sampah terdekat atau Peta GIS untuk menemukan titik penyetoran di Surabaya, konsultasikan pertanyaan lanjutan kepada Asisten Peri Nirmala, dan temukan karya daur ulang di Marketplace.
                        </p>
                    </article>

                </div>

                <div class="kn-panel kn-reveal mt-14 flex flex-col items-start justify-between gap-6 p-7 sm:flex-row sm:items-center sm:p-10">
                    <div>
                        <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1] sm:text-3xl">
                            Mulai dari satu foto sampah hari ini.
                        </h2>
                        <p class="mt-2 text-sm text-[#A5ADA9] sm:text-base">
                            Masuk ke akun Karsa Nirmala untuk menggunakan pemindai kamera dan menyimpan riwayat klasifikasi Anda.
                        </p>
                    </div>
                    <a href="{{ route('login') }}" class="btn-pill-neon shrink-0">
                        Mulai Pindai Sekarang
                    </a>
                </div>
            </div>
        </section>
    </main>
@endsection

@extends('layouts.app')

@section('title', 'Edukasi Pengelolaan Sampah - Karsa Nirmala')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div>
        <p class="type-mono-sm text-xs text-[#8CFC6F]">Pustaka Keberlanjutan</p>
        <h1 class="type-headline-md mt-2">Edukasi Pengelolaan Sampah</h1>
        <p class="type-body-md mt-1">Artikel panduan pemilahan dan pemanfaatan limbah rumah tangga.</p>
    </div>

    @if ($educations->count())
        <div class="kn-card-grid-2">
            @foreach ($educations as $item)
                <article class="kn-feature-card flex flex-col justify-between">
                    <div>
                        <span class="kn-badge kn-badge--cyan">{{ $item->category }}</span>
                        <h2 class="font-editorial mt-3 text-2xl font-semibold text-[#EEF5F1]">{{ $item->title }}</h2>
                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-[#A5ADA9]">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 160) }}
                        </p>
                    </div>
                    <div class="mt-5 pt-3">
                        <a href="{{ route('education.show', $item->slug) }}" class="btn-outline-neon !min-h-[42px] !px-4 !py-2 !text-xs">
                            Baca Artikel
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <section class="kn-panel p-10 text-center">
            <h2 class="font-editorial text-2xl font-semibold text-[#EEF5F1]">Belum ada artikel edukasi</h2>
            <p class="mt-2 text-sm text-[#A5ADA9]">Gunakan Asisten Edukasi Peri Nirmala untuk berkonsultasi langsung mengenai pengelolaan sampah.</p>
            <a href="{{ route('chatbot') }}" class="btn-pill-neon mt-5 !min-h-[46px] !px-5 !py-2.5 !text-sm">
                Tanya Peri Nirmala
            </a>
        </section>
    @endif
</div>
@endsection

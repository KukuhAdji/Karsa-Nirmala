@extends('layouts.app')

@section('title', $education->title . ' - Karsa Nirmala')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <a href="{{ route('education') }}" class="btn-ghost-neon !min-h-[44px] !px-4 !py-2 !text-sm">
        Kembali ke Daftar Edukasi
    </a>

    <article class="kn-feature-card space-y-5">
        <span class="kn-badge kn-badge--cyan">{{ $education->category }}</span>
        <h1 class="type-headline-md">{{ $education->title }}</h1>
        <div class="border-t border-[#424947] pt-5 text-base leading-8 text-[#EEF5F1] whitespace-pre-line">
            {{ $education->content }}
        </div>
    </article>
</div>
@endsection

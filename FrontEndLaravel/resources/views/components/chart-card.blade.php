@props([
    'title',
    'subtitle' => null,
    'showAction' => false,
    'actionHref' => null,
    'actionLabel' => 'Lihat Riwayat',
])

<section class="kn-panel kn-reveal p-6 sm:p-7">
    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="font-editorial text-2xl font-semibold tracking-tight text-[#EEF5F1]">
                {{ $title }}
            </h2>
            @if ($subtitle)
                <p class="mt-1 text-sm text-[#A5ADA9]">{{ $subtitle }}</p>
            @endif
        </div>

        @if ($showAction && $actionHref)
            <a href="{{ $actionHref }}" class="btn-ghost-neon !min-h-[40px] !px-4 !py-2 !text-xs">
                {{ $actionLabel }}
            </a>
        @endif
    </div>

    {{ $slot }}
</section>

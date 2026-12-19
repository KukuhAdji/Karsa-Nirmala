@props([
    'title',
    'value',
    'icon' => null,
    'color' => 'lime',
])

@php
    $accentTone = match ($color) {
        'cyan', 'sky' => 'border-[#00E3FD]/40 bg-[#006875]/20 text-[#00E3FD]',
        'violet' => 'border-[#AC8AFF]/40 bg-[#8F60FA]/20 text-[#AC8AFF]',
        default => 'border-[#8CFC6F]/40 bg-[#49B733]/15 text-[#8CFC6F]',
    };
@endphp

<div class="kn-feature-card kn-reveal">
    <div class="flex items-start justify-between gap-4">
        <div class="space-y-2.5">
            <p class="type-mono-sm text-xs text-[#A5ADA9]">
                {{ $title }}
            </p>
            <p class="font-editorial text-4xl font-semibold leading-none tracking-tight text-[#EEF5F1]">
                {{ $value }}
            </p>
        </div>

        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $accentTone }}" aria-hidden="true">
            @if ($slot->isNotEmpty())
                {{ $slot }}
            @elseif ($icon)
                {{ $icon }}
            @else
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v20M2 12h20" />
                </svg>
            @endif
        </span>
    </div>
</div>

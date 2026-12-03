@props([
    'variant' => 'auto',
    'size' => 'md',
    'iconOnly' => false,
])

@php
    $iconPx = match ($size) {
        'sm' => 28,
        'lg' => 42,
        default => 34,
    };
@endphp

<span {{ $attributes->merge(['class' => "goldbit-logo goldbit-logo--{$variant} goldbit-logo--{$size}"]) }}>
    <svg width="{{ $iconPx }}" height="{{ $iconPx }}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="goldbit-logo__mark">
        <defs>
            <linearGradient id="goldbitGrad-{{ $variant }}-{{ $size }}" x1="4" y1="4" x2="44" y2="44" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FFE875"/>
                <stop offset="55%" stop-color="#FCD535"/>
                <stop offset="100%" stop-color="#E59800"/>
            </linearGradient>
        </defs>
        <path d="M24 2L42.5 12.75V35.25L24 46L5.5 35.25V12.75L24 2Z" fill="url(#goldbitGrad-{{ $variant }}-{{ $size }})"/>
        <path d="M24 6.2L38.9 14.85V33.15L24 41.8L9.1 33.15V14.85L24 6.2Z" stroke="#0C263A" stroke-opacity="0.16" stroke-width="1.2"/>
        <path d="M31.5 19.2C29.8 16.9 27.1 15.6 24 15.6C18.8 15.6 14.8 19.3 14.8 24C14.8 28.7 18.8 32.4 24 32.4C28.4 32.4 31.8 29.8 32.6 25.9H24.2V22.4H35.8C36 23.1 36.1 23.8 36.1 24.6C36.1 31.5 31.1 36.2 24 36.2C16.8 36.2 11.2 30.8 11.2 24C11.2 17.2 16.8 11.8 24 11.8C28.1 11.8 31.7 13.4 34.2 16.3L31.5 19.2Z" fill="#0C263A"/>
    </svg>
    @unless($iconOnly)
        <span class="goldbit-logo__wordmark">
            <span class="goldbit-logo__gold">Gold</span><span class="goldbit-logo__bit">bit</span>
        </span>
    @endunless
</span>

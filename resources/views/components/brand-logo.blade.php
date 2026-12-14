@props(['variant' => 'orange'])

@php
    $isWhite = $variant === 'white';
    $iconColor = $isWhite ? '#FFFFFF' : '#F26722';
    $logoClass = $isWhite ? 'kc-brand-logo kc-brand-logo--white' : 'kc-brand-logo kc-brand-logo--orange';
@endphp

<span {{ $attributes->merge(['class' => $logoClass]) }}>
    <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M7 4H14.5L12.6 12.2L20.5 4H28.5L20.2 12.5H24.6L28.5 16L24.6 19.5H20.2L26.2 28H18.4L13.1 19.4L11.2 28H4L7 4ZM16.8 14.2H22.2V11.6L26.6 16L22.2 20.4V17.8H16.8V14.2Z"
            fill="{{ $iconColor }}"
        />
    </svg>
    <span>KirimCepat</span>
</span>

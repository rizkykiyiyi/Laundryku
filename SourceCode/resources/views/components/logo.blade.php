@props(['terang' => false])
@php
    $bg = $terang ? '#0f4c5c' : '#ffffff';
    $fg = $terang ? '#ffffff' : '#0f4c5c';
@endphp
<svg {{ $attributes->merge(['class' => 'w-8 h-8']) }} viewBox="0 0 32 32" aria-hidden="true">
    <rect x="2" y="2" width="28" height="28" rx="8" fill="{{ $bg }}"/>
    <circle cx="9" cy="8" r="1.3" fill="{{ $fg }}"/>
    <circle cx="13" cy="8" r="1.3" fill="{{ $fg }}"/>
    <circle cx="16" cy="18" r="8" fill="none" stroke="{{ $fg }}" stroke-width="2.5"/>
    <path d="M10.5 18.5c1.8-2 3.6-2 5.5 0s3.7 2 5.5 0" fill="none" stroke="{{ $fg }}" stroke-width="2" stroke-linecap="round"/>
</svg>

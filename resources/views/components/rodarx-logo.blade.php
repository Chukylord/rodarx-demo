@props(['variant' => 'horizontal'])

@php
    $candidates = $variant === 'iso'
        ? [
            'images/rodarx/isotipo.svg',
            'images/rodarx/isotipo.png',
            'images/rodarx/isotipo.webp',
            'images/rodarx/rx-isotipo.svg',
            'images/rodarx/rx-isotipo.png',
            'images/rodarx/rx-isotipo.webp',
        ]
        : [
            'images/rodarx/logo-horizontal.svg',
            'images/rodarx/logo-horizontal.png',
            'images/rodarx/logo-horizontal.webp',
            'images/rodarx/rodarx-horizontal.svg',
            'images/rodarx/rodarx-horizontal.png',
            'images/rodarx/rodarx-horizontal.webp',
        ];

    $fallback = $variant === 'iso'
        ? 'images/rodarx/isotipo.png'
        : 'images/rodarx/logo-horizontal.png';

    $path = collect($candidates)->first(fn ($candidate) => file_exists(public_path($candidate))) ?? $fallback;
    $src = asset($path);

    $defaultClass = $variant === 'iso' ? 'h-10 w-10' : 'h-10 w-auto';
@endphp

<img src="{{ $src }}" alt="Rodar X" {{ $attributes->merge(['class' => $defaultClass]) }}>

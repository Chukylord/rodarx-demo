@php
    $candidates = [
        'images/rodarx/isotipo.svg',
        'images/rodarx/isotipo.png',
        'images/rodarx/isotipo.webp',
        'images/rodarx/rx-isotipo.svg',
        'images/rodarx/rx-isotipo.png',
        'images/rodarx/rx-isotipo.webp',
    ];

    $path = collect($candidates)->first(fn ($candidate) => file_exists(public_path($candidate))) ?? 'images/rodarx/isotipo.png';
@endphp

<img src="{{ asset($path) }}" alt="Rodar X" {{ $attributes->merge(['class' => 'block h-10 w-10']) }}>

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
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $type = match ($extension) {
        'png' => 'image/png',
        'webp' => 'image/webp',
        default => 'image/svg+xml',
    };
@endphp

<link rel="icon" type="{{ $type }}" href="{{ asset($path) }}">

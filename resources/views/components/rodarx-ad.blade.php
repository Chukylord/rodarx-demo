@props([
    'title' => 'Espacio publicitario premium',
    'subtitle' => 'Tu agencia acá',
    'eyebrow' => 'Banner demo',
    'tone' => 'light',
])

@php
    $classes = $tone === 'dark'
        ? 'border-white/15 bg-white/10 text-white'
        : 'border-blue-100 bg-white text-slate-950';
@endphp

<aside {{ $attributes->merge(['class' => "rounded-lg border {$classes} overflow-hidden shadow-sm"]) }}>
    <div class="relative p-5">
        <div class="absolute inset-y-0 right-0 w-1/3 bg-[#0066ff]/10"></div>
        <div class="relative">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#0066ff]">{{ $eyebrow }}</p>
            <h3 class="mt-2 text-xl font-bold">{{ $title }}</h3>
            <p class="mt-1 text-sm {{ $tone === 'dark' ? 'text-slate-200' : 'text-slate-500' }}">{{ $subtitle }}</p>
        </div>
    </div>
</aside>

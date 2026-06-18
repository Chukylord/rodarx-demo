@props(['compact' => false])

@php
    $photos = [
        'Principal 1',
        'Principal 2',
        'Lateral izquierdo',
        'Lateral derecho',
        'Frente',
        'Trasero',
        'Interior delantero',
        'Interior trasero',
        'Motor',
        'Cubiertas',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-lg border border-blue-100 bg-blue-50 p-5']) }}>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Carga real requerida</p>
            <h3 class="mt-2 text-2xl font-bold text-slate-950">10 fotos obligatorias</h3>
            <p class="mt-1 text-sm text-slate-600">
                En la versión real, la publicación pedirá este set mínimo antes de aprobarse.
            </p>
        </div>
        <span class="rounded-md bg-[#0066ff] px-3 py-2 text-sm font-bold text-white">10/10 demo</span>
    </div>

    <div class="mt-5 grid gap-2 {{ $compact ? 'sm:grid-cols-2' : 'sm:grid-cols-2 lg:grid-cols-5' }}">
        @foreach ($photos as $photo)
            <div class="flex items-center gap-2 rounded-md border border-blue-100 bg-white px-3 py-2 text-sm font-bold text-slate-700">
                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0066ff] text-xs text-white">{{ $loop->iteration }}</span>
                <span>{{ $photo }}</span>
            </div>
        @endforeach
    </div>
</div>

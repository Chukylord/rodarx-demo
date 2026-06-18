@props(['active' => 'inicio'])

@php
    $items = [
        ['key' => 'inicio', 'label' => 'Inicio', 'href' => route('premium.home')],
        ['key' => 'vehiculos', 'label' => 'Vehiculos', 'href' => route('premium.vehicles.index')],
        ['key' => 'planes', 'label' => 'Planes', 'href' => route('premium.seller.plan')],
        ['key' => 'vendedor', 'label' => 'Vendedor', 'href' => route('premium.seller.dashboard')],
        ['key' => 'admin', 'label' => 'Admin', 'href' => route('premium.admin.dashboard')],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-white/10 bg-[#0d1120]/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3">
        <a href="{{ route('premium.home') }}" class="flex items-center gap-3">
            <x-rodarx-logo class="h-10 w-auto md:h-11" />
            <span class="hidden rounded-md border border-white/15 px-2.5 py-1 text-xs font-bold uppercase tracking-[0.16em] text-blue-100 sm:inline-flex">
                Opcion 2
            </span>
        </a>

        <nav class="hidden items-center gap-1 text-sm font-semibold text-slate-200 lg:flex">
            @foreach ($items as $item)
                <a href="{{ $item['href'] }}"
                   class="rounded-md px-3 py-2 transition hover:bg-white/10 hover:text-white {{ $active === $item['key'] ? 'bg-white/10 text-white' : '' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}"
               class="hidden rounded-md px-3 py-2 text-sm font-bold text-slate-300 transition hover:bg-white/10 hover:text-white sm:inline-flex">
                Ver Opcion 1
            </a>
            <a href="https://wa.me/5493515550000?text=Hola,%20quiero%20consultar%20por%20Rodar%20X"
               target="_blank"
               class="rounded-md bg-[#0066ff] px-4 py-2 text-sm font-bold text-white shadow-lg shadow-blue-950/30 transition hover:-translate-y-0.5 hover:bg-blue-500">
                WhatsApp
            </a>
        </div>
    </div>

    <nav class="flex gap-1 overflow-x-auto border-t border-white/10 px-3 py-2 text-xs font-semibold text-slate-200 lg:hidden">
        @foreach ($items as $item)
            <a href="{{ $item['href'] }}"
               class="whitespace-nowrap rounded-md px-2.5 py-2 {{ $active === $item['key'] ? 'bg-white/10 text-white' : '' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>

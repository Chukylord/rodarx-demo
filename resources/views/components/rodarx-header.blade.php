@props(['active' => 'inicio'])

@php
    $navItems = [
        ['key' => 'inicio', 'label' => 'Inicio', 'href' => url('/')],
        ['key' => 'vehiculos', 'label' => 'Vehiculos', 'href' => route('vehicles.index')],
        ['key' => 'vender', 'label' => 'Vender', 'href' => url('/#planes')],
        ['key' => 'planes', 'label' => 'Planes', 'href' => url('/#planes')],
        ['key' => 'contacto', 'label' => 'Contacto', 'href' => 'https://wa.me/5493515550000?text=Hola,%20quiero%20consultar%20por%20Rodar%20X'],
    ];

    $publishUrl = auth()->check() ? route('seller.vehicles.create') : route('register');
@endphp

<header class="sticky top-0 z-50 border-b border-white/10 bg-[#0d1120]/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <x-rodarx-logo class="h-11 w-auto" />
        </a>

        <nav class="hidden items-center gap-1 text-sm font-semibold text-slate-200 lg:flex">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="rounded-md px-3 py-2 transition hover:bg-white/10 hover:text-white {{ $active === $item['key'] ? 'bg-white/10 text-white' : '' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('login') }}"
               class="hidden rounded-md px-3 py-2 text-sm font-semibold text-slate-200 transition hover:bg-white/10 hover:text-white sm:inline-flex">
                Ingresar
            </a>
            <a href="{{ $publishUrl }}"
               class="rounded-md bg-[#0066ff] px-4 py-2 text-sm font-bold text-white shadow-lg shadow-blue-950/30 transition hover:bg-blue-500">
                Publicar vehiculo
            </a>
        </div>
    </div>

    <nav class="flex gap-1 overflow-x-auto border-t border-white/10 px-3 py-2 text-xs font-semibold text-slate-200 lg:hidden">
        @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}"
               class="whitespace-nowrap rounded-md px-2.5 py-2 {{ $active === $item['key'] ? 'bg-white/10 text-white' : '' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</header>

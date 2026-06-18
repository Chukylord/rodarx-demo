<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vehículos publicados | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-950">

    <x-rodarx-header active="vehiculos" />

    <section class="bg-[#0d1120] text-white">
        <div class="mx-auto max-w-7xl px-4 py-12">
            <p class="text-sm font-bold uppercase tracking-[0.18em] text-blue-200">Listado demo</p>
            <h1 class="mt-3 max-w-3xl text-4xl font-bold md:text-5xl">Vehículos publicados en Rodar X</h1>
            <p class="mt-3 max-w-2xl text-slate-300">
                Publicaciones con vendedor verificado, ID de inventario, estado puntuado y ficha completa.
            </p>
        </div>
    </section>

    <main class="mx-auto max-w-7xl px-4 py-8">
        <section class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:p-5">
            <form action="{{ route('vehicles.index') }}" method="GET" class="space-y-4">
                <div class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_auto_auto]">
                    <input name="q"
                           type="search"
                           placeholder="Buscar por marca, modelo, año, kilometraje..."
                           class="w-full rounded-md border-slate-300 bg-slate-50 px-4 py-3 text-base font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                    <button type="submit"
                            class="rounded-md bg-[#0066ff] px-6 py-3 font-bold text-white transition hover:bg-blue-500">
                        Buscar
                    </button>
                    <a href="{{ route('vehicles.index') }}"
                       class="rounded-md border border-slate-300 px-6 py-3 text-center font-bold text-slate-700 transition hover:bg-slate-50">
                        Limpiar filtros
                    </a>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-7">
                    <select class="rounded-md border-slate-300 bg-white text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                        <option>Marca</option>
                        <option>Toyota</option>
                        <option>Volkswagen</option>
                        <option>Ford</option>
                        <option>Chevrolet</option>
                        <option>Fiat</option>
                        <option>Peugeot</option>
                    </select>
                    <input type="text" placeholder="Modelo" class="rounded-md border-slate-300 text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                    <input type="text" placeholder="Año" class="rounded-md border-slate-300 text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                    <input type="text" placeholder="Precio" class="rounded-md border-slate-300 text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                    <input type="text" placeholder="Kilómetros" class="rounded-md border-slate-300 text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                    <input type="text" placeholder="Ubicación" class="rounded-md border-slate-300 text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                    <select class="rounded-md border-slate-300 bg-white text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                        <option>Estado</option>
                        <option>Nuevo</option>
                        <option>Usado</option>
                    </select>
                </div>
            </form>
        </section>

        <x-rodarx-ad
            class="mt-5"
            eyebrow="Banner principal"
            title="Banner principal para agencia"
            subtitle="Publicidad mensual Rodar X debajo del buscador." />

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
            <section>
                <div class="mb-5 flex flex-col justify-between gap-4 md:flex-row md:items-center">
                    <div>
                        <h2 class="text-2xl font-bold">Publicaciones encontradas</h2>
                        <p class="text-slate-600">{{ count($vehicles) }} vehículos disponibles como datos de muestra.</p>
                    </div>

                    <form method="GET" action="{{ route('vehicles.index') }}">
                        <select name="orden"
                                onchange="this.form.submit()"
                                class="rounded-md border-slate-300 focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <option value="recomendados" {{ $orden == 'recomendados' ? 'selected' : '' }}>Ordenar por recomendados</option>
                            <option value="menor_precio" {{ $orden == 'menor_precio' ? 'selected' : '' }}>Menor precio</option>
                            <option value="mayor_precio" {{ $orden == 'mayor_precio' ? 'selected' : '' }}>Mayor precio</option>
                            <option value="mas_recientes" {{ $orden == 'mas_recientes' ? 'selected' : '' }}>Más recientes</option>
                            <option value="menor_km" {{ $orden == 'menor_km' ? 'selected' : '' }}>Menor kilometraje</option>
                        </select>
                    </form>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($vehicles as $vehicle)
                        <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="relative aspect-[16/10] bg-[#0d1120]">
                                <img src="{{ asset('images/rodarx/vehicle-placeholder.svg') }}"
                                     alt="Imagen demo de {{ $vehicle['titulo'] }}"
                                     class="h-full w-full object-cover">
                                <div class="absolute left-3 top-3 flex flex-wrap gap-2">
                                    <span class="rounded-md bg-white px-2.5 py-1 text-xs font-bold text-[#0066ff]">Verificado</span>
                                    @if ($vehicle['destacado'])
                                        <span class="rounded-md bg-[#0066ff] px-2.5 py-1 text-xs font-bold text-white">Destacado</span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#0066ff]">{{ $vehicle['inventory_id'] }}</p>
                                        <h3 class="mt-1 text-xl font-bold leading-tight">{{ $vehicle['titulo'] }}</h3>
                                        <p class="text-sm text-slate-500">{{ $vehicle['version'] }}</p>
                                    </div>
                                    <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold text-[#0066ff]">
                                        {{ $vehicle['estado_general_puntaje'] }}/10
                                    </span>
                                </div>

                                <p class="mt-4 text-2xl font-bold text-[#0066ff]">{{ $vehicle['precio'] }}</p>

                                <div class="mt-4 flex flex-wrap gap-2 text-sm">
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $vehicle['anio'] }}</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $vehicle['km'] }} km</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">{{ $vehicle['ciudad'] }}, {{ $vehicle['provincia'] }}</span>
                                    <span class="rounded-md bg-slate-100 px-3 py-1">Único dueño: {{ $vehicle['unico_dueno'] }}</span>
                                </div>

                                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                    <a href="{{ route('vehicles.show', $vehicle['id']) }}"
                                       class="rounded-md bg-[#0d1120] px-4 py-3 text-center font-bold text-white transition hover:bg-slate-800">
                                        Ver detalle
                                    </a>
                                    <a href="https://wa.me/54{{ $vehicle['telefono'] }}?text={{ urlencode('Hola, vi el ' . $vehicle['titulo'] . ' en Rodar X y quiero más información.') }}"
                                       target="_blank"
                                       class="rounded-md bg-green-600 px-4 py-3 text-center font-bold text-white transition hover:bg-green-700">
                                        Consultar por WhatsApp
                                    </a>
                                </div>
                            </div>
                        </article>

                        @if ($loop->iteration === 3)
                            <x-rodarx-ad
                                class="md:col-span-2"
                                eyebrow="Banner entre publicaciones"
                                title="Tu agencia acá"
                                subtitle="Espacio publicitario disponible dentro del listado." />
                        @endif
                    @endforeach
                </div>
            </section>

            <aside class="space-y-5">
                <x-rodarx-ad
                    eyebrow="Desktop"
                    title="Publicidad mensual Rodar X"
                    subtitle="Bloque lateral para agencias, talleres, seguros o financiación." />

                <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Demo comercial</p>
                    <h3 class="mt-2 text-xl font-bold">Espacio publicitario disponible</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        El lateral se apila como card en mobile y permite mostrar banners mensuales.
                    </p>
                    <a href="https://wa.me/5493515550000?text=Hola,%20quiero%20consultar%20por%20publicidad%20en%20Rodar%20X"
                       target="_blank"
                       class="mt-5 block rounded-md bg-[#0066ff] px-4 py-3 text-center font-bold text-white transition hover:bg-blue-500">
                        Consultar por WhatsApp
                    </a>
                </div>
            </aside>
        </div>
    </main>

</body>
</html>

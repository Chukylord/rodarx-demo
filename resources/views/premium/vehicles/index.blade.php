<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vehiculos premium | Rodar X Opcion 2</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-950">
    <x-rodarx-premium-header active="vehiculos" />

    <main>
        <section class="bg-[#0d1120] text-white">
            <div class="mx-auto max-w-7xl px-4 py-10 md:py-14">
                <div class="grid gap-8 lg:grid-cols-[1fr_360px] lg:items-end">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-200">Opcion 2 marketplace premium</p>
                        <h1 class="mt-3 text-4xl font-black leading-tight md:text-6xl">Elegir auto tambien puede ser una experiencia.</h1>
                        <p class="mt-4 max-w-2xl text-lg font-semibold leading-relaxed text-slate-300">
                            Cards mas visuales, confianza a primera vista y contacto directo para convertir mejor.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('premium.vehicles.index') }}" class="rounded-lg border border-white/10 bg-white p-4 text-slate-950 shadow-2xl shadow-slate-950/20">
                        <label for="orden" class="text-xs font-black uppercase tracking-[0.18em] text-slate-500">Ordenar</label>
                        <select id="orden" name="orden" class="mt-2 w-full rounded-md border-slate-200 text-sm focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <option value="recomendados" @selected($orden === 'recomendados')>Recomendados</option>
                            <option value="menor_precio" @selected($orden === 'menor_precio')>Menor precio</option>
                            <option value="mayor_precio" @selected($orden === 'mayor_precio')>Mayor precio</option>
                            <option value="menor_km" @selected($orden === 'menor_km')>Menor kilometraje</option>
                            <option value="mas_recientes" @selected($orden === 'mas_recientes')>Mas recientes</option>
                        </select>
                        <button class="mt-3 w-full rounded-md bg-[#0066ff] px-4 py-3 text-sm font-black text-white transition hover:bg-blue-500">Aplicar</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-8">
            <div class="flex gap-2 overflow-x-auto pb-2">
                @foreach (['Solo verificados', 'Financiables', 'Primer dueño', 'Menor kilometraje', 'Publicados hoy'] as $filter)
                    <button class="whitespace-nowrap rounded-md border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-700 shadow-sm transition hover:border-[#0066ff] hover:text-[#0066ff]">
                        {{ $filter }}
                    </button>
                @endforeach
            </div>

            <div class="mt-5 flex flex-col gap-4 rounded-lg border border-blue-100 bg-blue-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-black text-slate-950">Compara hasta 3 vehiculos</p>
                    <p class="mt-1 text-sm font-semibold text-slate-600">0/3 seleccionados · Demo visual sin logica compleja.</p>
                </div>
                <button class="w-fit rounded-md bg-[#0d1120] px-4 py-2 text-sm font-bold text-white">Comparar seleccionados</button>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-8 px-4 pb-12 lg:grid-cols-[1fr_320px]">
            <div class="space-y-8">
                <div class="grid gap-6 md:grid-cols-2">
                    @foreach ($vehicles as $vehicle)
                        <x-rodarx-premium-vehicle-card :vehicle="$vehicle" />

                        @if ($loop->iteration === 2)
                            <div class="md:col-span-2">
                                <x-rodarx-premium-ad title="Tu agencia en Rodar X" subtitle="Banner entre publicaciones para captar compradores durante la busqueda." />
                            </div>
                        @endif
                    @endforeach
                </div>

                <x-rodarx-premium-ad title="Banner final disponible" subtitle="Publicidad mensual para agencias al cierre del listado." />
            </div>

            <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
                <x-rodarx-premium-ad compact eyebrow="Card lateral" title="Espacio destacado" subtitle="Una ubicacion premium para agencias con stock activo." />

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[#0066ff]">Busqueda inteligente</p>
                    <h2 class="mt-2 text-2xl font-black">Decinos que estas buscando.</h2>
                    <p class="mt-2 text-sm font-semibold leading-relaxed text-slate-600">Busco una SUV para familia hasta 30 mil dolares.</p>
                    <a href="https://wa.me/5493515550000?text=Hola,%20busco%20un%20vehiculo%20en%20Rodar%20X"
                       target="_blank"
                       class="mt-5 inline-flex rounded-md bg-[#0066ff] px-4 py-3 text-sm font-bold text-white transition hover:bg-blue-500">
                        Pedir ayuda
                    </a>
                </section>
            </aside>
        </section>
    </main>
</body>
</html>

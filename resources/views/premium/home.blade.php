<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rodar X Premium | Opcion 2</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Opcion 2 visual premium de Rodar X.">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-950">
    <x-rodarx-premium-header active="inicio" />

    <main>
        <section class="relative overflow-hidden bg-[#0d1120] text-white">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(0,102,255,0.24),transparent_34%),linear-gradient(135deg,#0d1120_0%,#141927_60%,#0d1120_100%)]"></div>
            <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 md:grid-cols-[0.95fr_1.05fr] md:items-center md:py-20">
                <div>
                    <x-rodarx-logo class="mb-8 h-14 w-auto md:h-16" />
                    <p class="text-xs font-black uppercase tracking-[0.24em] text-blue-200">Marketplace verificado de vehiculos</p>
                    <h1 class="mt-4 max-w-3xl text-4xl font-black leading-[1.02] md:text-6xl">
                        Encontrá el auto que ya te imaginás manejando.
                    </h1>
                    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-300 md:text-xl">
                        Publicaciones verificadas, contacto directo y vehiculos seleccionados para que compres con mas confianza.
                    </p>

                    <form action="{{ route('premium.vehicles.index') }}" method="GET" class="mt-8 rounded-lg border border-white/10 bg-white p-4 text-slate-950 shadow-2xl shadow-slate-950/30">
                        <div class="grid gap-3 lg:grid-cols-[1fr_auto_auto]">
                            <label class="block">
                                <span class="sr-only">Busqueda general</span>
                                <input type="text"
                                       name="q"
                                       placeholder="Buscar por marca, modelo, versión, año, kilometraje..."
                                       class="w-full rounded-md border-slate-200 px-4 py-3 text-base font-bold text-slate-900 placeholder:text-slate-400 focus:border-[#0066ff] focus:ring-[#0066ff]">
                            </label>
                            <button class="rounded-md bg-[#0066ff] px-7 py-3 text-sm font-black text-white transition hover:-translate-y-0.5 hover:bg-blue-500">
                                Buscar
                            </button>
                            <a href="{{ route('premium.home') }}"
                               class="inline-flex items-center justify-center rounded-md border border-slate-200 px-5 py-3 text-sm font-black text-slate-700 transition hover:border-[#0066ff] hover:text-[#0066ff]">
                                Limpiar
                            </a>
                        </div>

                        <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                            <input type="text" name="marca" placeholder="Marca" class="rounded-md border-slate-200 text-sm font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <input type="text" name="modelo" placeholder="Modelo" class="rounded-md border-slate-200 text-sm font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <input type="text" name="anio" placeholder="Año" class="rounded-md border-slate-200 text-sm font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <input type="text" name="precio_maximo" placeholder="Precio máximo" class="rounded-md border-slate-200 text-sm font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <input type="text" name="kilometros" placeholder="Kilómetros" class="rounded-md border-slate-200 text-sm font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <input type="text" name="ubicacion" placeholder="Ubicación" class="rounded-md border-slate-200 text-sm font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <select name="estado" class="rounded-md border-slate-200 text-sm font-semibold text-slate-500 focus:border-[#0066ff] focus:ring-[#0066ff]">
                                <option value="">Estado</option>
                                <option>Usado</option>
                                <option>Nuevo</option>
                                <option>Destacado</option>
                            </select>
                        </div>
                    </form>

                    <div class="mt-6 grid gap-2 text-sm font-bold text-slate-200 sm:grid-cols-2">
                        <span class="rounded-md border border-white/10 bg-white/5 px-3 py-2">OK Publicaciones verificadas</span>
                        <span class="rounded-md border border-white/10 bg-white/5 px-3 py-2">OK Contacto directo por WhatsApp</span>
                        <span class="rounded-md border border-white/10 bg-white/5 px-3 py-2">OK Vehiculos destacados</span>
                        <span class="rounded-md border border-white/10 bg-white/5 px-3 py-2">OK Planes para particulares y agencias</span>
                    </div>
                </div>

                <div class="relative">
                    <div class="aspect-[4/3] overflow-hidden rounded-lg bg-slate-900 shadow-2xl shadow-slate-950/40">
                        <img src="{{ asset('images/rodarx/premium/hero-car.jpg') }}"
                             alt="Auto destacado Rodar X"
                             class="h-full w-full object-cover">
                    </div>
                    <article class="absolute bottom-5 left-5 right-5 rounded-lg border border-white/20 bg-white/95 p-5 text-slate-950 shadow-2xl backdrop-blur sm:left-auto sm:w-80">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-black uppercase tracking-[0.14em] text-[#0066ff]">Verificado</span>
                            <span class="text-sm font-black text-emerald-600">Confianza 94/100</span>
                        </div>
                        <h2 class="mt-4 text-2xl font-black">Toyota Corolla XEI</h2>
                        <p class="mt-1 text-sm font-bold text-slate-500">2022 · 34.000 km</p>
                        <p class="mt-4 text-3xl font-black text-slate-950">USD 24.500</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-8">
            <x-rodarx-premium-ad title="Banner principal disponible" subtitle="Publicidad mensual para agencias en una ubicacion de alta visibilidad debajo del hero." />
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Seleccion Rodar X</p>
                    <h2 class="mt-2 text-3xl font-black md:text-5xl">Vehiculos que invitan a mirar dos veces.</h2>
                </div>
                <a href="{{ route('premium.vehicles.index') }}" class="w-fit rounded-md bg-[#0d1120] px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
                    Ver todos
                </a>
            </div>

            <div class="mt-7 flex gap-2 overflow-x-auto pb-2 text-sm font-black">
                @foreach (['Recien publicados', 'Oportunidades del dia', 'Mas vistos', 'SUV', 'Entrega inmediata'] as $tab)
                    <button class="whitespace-nowrap rounded-md border border-slate-200 bg-white px-4 py-2 text-slate-700 shadow-sm transition hover:border-[#0066ff] hover:text-[#0066ff]">
                        {{ $tab }}
                    </button>
                @endforeach
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach (array_slice($vehicles, 0, 3) as $vehicle)
                    <x-rodarx-premium-vehicle-card :vehicle="$vehicle" />
                @endforeach
            </div>
        </section>

        <section class="border-y border-slate-200 bg-white">
            <div class="mx-auto grid max-w-7xl gap-6 px-4 py-12 md:grid-cols-4">
                @foreach ([
                    ['title' => 'Favoritos + alertas', 'text' => 'Avisame cuando aparezca un Corolla menor a USD 20.000'],
                    ['title' => 'Historial de precio', 'text' => 'Bajo USD 1.000 en los ultimos dias'],
                    ['title' => 'Buscador conversacional', 'text' => 'Busco una SUV para familia hasta 30 mil dolares'],
                    ['title' => 'Indicador de confianza', 'text' => 'Score basado en fotos, documentacion, vendedor y actividad'],
                ] as $feature)
                    <article class="rounded-lg border border-slate-200 bg-[#f8fafc] p-5">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-[#0066ff]">Diferencial</p>
                        <h3 class="mt-3 text-xl font-black">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm font-semibold leading-relaxed text-slate-600">{{ $feature['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12">
            <div class="grid gap-6 lg:grid-cols-[1fr_0.8fr] lg:items-start">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Planes comerciales</p>
                    <h2 class="mt-2 text-3xl font-black md:text-5xl">Publicar tambien tiene que sentirse simple.</h2>
                    <p class="mt-4 max-w-2xl text-lg font-semibold text-slate-600">
                        Valores tomados del Excel de Rodar X, presentados con jerarquia comercial para particulares, agencias y banners.
                    </p>
                </div>
                <x-rodarx-premium-ad compact title="Banner final de pagina" subtitle="Espacio destacado para agencias que quieren sostener presencia durante el recorrido." />
            </div>

            <x-rodarx-premium-plans class="mt-8" />
        </section>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rodar X | Tu portal de vehículos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Demo visual de Rodar X, portal de compra y venta de vehículos.">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-950">

    <x-rodarx-header active="inicio" />

    <section class="relative overflow-hidden bg-[#0d1120] text-white">
        <img src="{{ asset('images/rodarx/hero-vehicle.svg') }}"
             alt=""
             class="absolute inset-0 h-full w-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0d1120] via-[#0d1120]/90 to-[#0d1120]/35"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-16 md:py-20">
            <div class="max-w-3xl">
                <x-rodarx-logo class="mb-6 h-14 w-auto md:h-16" />
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-blue-200">Publicaciones verificadas · Ficha completa</p>
                <h1 class="mt-4 max-w-3xl text-4xl font-bold leading-tight md:text-6xl">
                    Encontrá tu próximo vehículo en Rodar X
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-200">
                    Tu portal de vehículos para comprar, vender y conectar con agencias y particulares, con vendedor verificado, historial de mantenimiento y estado general puntuado.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('vehicles.index') }}"
                       class="rounded-md bg-[#0066ff] px-5 py-3 text-center font-bold text-white shadow-lg shadow-blue-950/30 transition hover:bg-blue-500">
                        Ver vehículos
                    </a>
                    <a href="#planes"
                       class="rounded-md border border-white/20 bg-white/10 px-5 py-3 text-center font-bold text-white transition hover:bg-white/20">
                        Ver planes
                    </a>
                </div>
            </div>
        </div>
    </section>

    <main>
        <section id="buscar" class="relative z-10 mx-auto -mt-8 max-w-7xl px-4">
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-xl md:p-5">
                <form action="{{ route('vehicles.index') }}" method="GET" class="space-y-4">
                    <div class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_auto_auto]">
                        <label class="block">
                            <span class="sr-only">Buscar por marca, modelo, año o kilometraje</span>
                            <input name="q"
                                   type="search"
                                   placeholder="Buscar por marca, modelo, año, kilometraje..."
                                   class="w-full rounded-md border-slate-300 bg-slate-50 px-4 py-3 text-base font-semibold focus:border-[#0066ff] focus:ring-[#0066ff]">
                        </label>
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
            </div>

            <x-rodarx-ad
                class="mt-5"
                eyebrow="Banner principal"
                title="Banner principal para agencia"
                subtitle="Publicidad mensual Rodar X debajo del buscador." />
        </section>

        <section class="mx-auto max-w-7xl px-4 py-14">
            <div class="mb-7 max-w-3xl">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">¿Por qué publicar en Rodar X?</p>
                <h2 class="mt-2 text-3xl font-bold md:text-4xl">Más datos para comprar y vender mejor</h2>
                <p class="mt-2 text-slate-600">
                    La demo ya contempla la estructura solicitada por la clienta: verificación, ficha completa, mantenimiento, negociación y planes comerciales.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['title' => 'Publicaciones verificadas', 'text' => 'Vendedor con estado Verificado OK y validación de rostro visual.'],
                    ['title' => 'Ficha completa del vehículo', 'text' => 'Datos técnicos, 10 fotos obligatorias, documentación y detalles.'],
                    ['title' => 'Planes para particulares y agencias', 'text' => 'Opciones gratis, destacadas, mensuales y paquetes de agencia.'],
                    ['title' => 'Espacios publicitarios para agencias', 'text' => 'Banner principal, entre publicaciones, final de página y dentro de la ficha.'],
                ] as $feature)
                    <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-[#0066ff] text-sm font-bold text-white">{{ $loop->iteration }}</span>
                        <h3 class="mt-4 text-xl font-bold">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feature['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="vehiculos" class="mx-auto max-w-7xl px-4 pb-14">
            <div class="mb-7 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Publicaciones demo</p>
                    <h2 class="mt-2 text-3xl font-bold md:text-4xl">Vehículos destacados</h2>
                    <p class="mt-2 max-w-2xl text-slate-600">
                        Cards compactas con ID, verificación, estado general y acceso a ficha detallada.
                    </p>
                </div>
                <a href="{{ route('vehicles.index') }}" class="font-bold text-[#0066ff] hover:underline">
                    Ver listado completo
                </a>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($vehicles as $vehicle)
                    <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative aspect-[16/10] bg-[#0d1120]">
                            <img src="{{ asset('images/rodarx/vehicle-placeholder.svg') }}"
                                 alt="Imagen demo de {{ $vehicle['titulo'] }}"
                                 class="h-full w-full object-cover">
                            <span class="absolute left-3 top-3 rounded-md bg-white px-2.5 py-1 text-xs font-bold text-[#0066ff]">
                                {{ $vehicle['inventory_id'] }}
                            </span>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-xl font-bold leading-tight">{{ $vehicle['titulo'] }}</h3>
                                    <p class="text-sm text-slate-500">{{ $vehicle['version'] }}</p>
                                </div>
                                <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold text-[#0066ff]">
                                    {{ $vehicle['estado_general_puntaje'] }}/10
                                </span>
                            </div>

                            <p class="mt-4 text-2xl font-bold text-[#0066ff]">{{ $vehicle['precio'] }}</p>

                            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                                <span class="rounded-md bg-green-50 px-3 py-1 font-bold text-green-700">Verificado</span>
                                <span class="rounded-md bg-slate-100 px-3 py-1">{{ $vehicle['km'] }} km</span>
                                <span class="rounded-md bg-slate-100 px-3 py-1">{{ $vehicle['ciudad'] }}</span>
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
                @endforeach
            </div>
        </section>

        <section class="bg-[#0d1120] py-14 text-white">
            <div class="mx-auto grid max-w-7xl gap-5 px-4 lg:grid-cols-3">
                <x-rodarx-ad
                    tone="dark"
                    eyebrow="Banner entre publicaciones"
                    title="Tu agencia acá"
                    subtitle="Ubicación destacada para agencias y servicios." />
                <x-rodarx-ad
                    tone="dark"
                    eyebrow="Banner final de página"
                    title="Publicidad mensual Rodar X"
                    subtitle="Espacio publicitario disponible para campañas mensuales." />
                <div class="rounded-lg border border-white/10 bg-white p-5 text-slate-950">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Gestion manual</p>
                    <h3 class="mt-2 text-2xl font-bold">Contratación manual</h3>
                    <p class="mt-2 text-slate-600">
                        Los planes y banners se consultan por WhatsApp y se activan manualmente desde administración.
                    </p>
                </div>
            </div>
        </section>

        <section id="planes" class="mx-auto max-w-7xl px-4 py-14">
            <div class="mb-7 max-w-3xl">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Planes reales del Excel</p>
                <h2 class="mt-2 text-3xl font-bold md:text-4xl">Opciones para publicar y anunciar</h2>
                <p class="mt-2 text-slate-600">
                    Valores cargados desde la información entregada por la clienta. Todos los planes se consultan por WhatsApp.
                </p>
            </div>

            <x-rodarx-plans />
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-4 px-4 py-8 text-sm text-slate-500 md:flex-row md:items-center">
            <p>© {{ date('Y') }} Rodar X. Demo visual de portal de compra y venta de vehículos.</p>
            <div class="flex flex-wrap gap-4 font-semibold">
                <a href="{{ route('vehicles.index') }}" class="hover:text-[#0066ff]">Vehículos</a>
                <a href="#planes" class="hover:text-[#0066ff]">Planes</a>
                <a href="https://wa.me/5493515550000" class="hover:text-[#0066ff]">Contacto</a>
            </div>
        </div>
    </footer>

</body>
</html>

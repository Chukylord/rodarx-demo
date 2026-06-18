<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $vehicle['titulo'] }} | Rodar X Premium</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-950">
    <x-rodarx-premium-header active="vehiculos" />

    <main>
        <section class="bg-[#0d1120] text-white">
            <div class="mx-auto max-w-7xl px-4 py-8">
                <a href="{{ route('premium.vehicles.index') }}" class="text-sm font-bold text-blue-200 hover:text-white">Volver al listado</a>
                <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_360px] lg:items-start">
                    <div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($vehicle['badges_premium'] as $badge)
                                <span class="rounded-md bg-white/10 px-2.5 py-1 text-xs font-black uppercase tracking-[0.14em] text-blue-100">{{ $badge }}</span>
                            @endforeach
                        </div>
                        <h1 class="mt-4 text-4xl font-black leading-tight md:text-6xl">{{ $vehicle['titulo'] }}</h1>
                        <p class="mt-3 text-xl font-semibold text-slate-300">{{ $vehicle['version'] }} · {{ $vehicle['ciudad'] }}, {{ $vehicle['provincia'] }}</p>
                    </div>

                    <aside class="rounded-lg border border-white/10 bg-white p-5 text-slate-950 shadow-2xl shadow-slate-950/20 lg:sticky lg:top-28">
                        <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Precio publicado</p>
                        <p class="mt-2 text-4xl font-black">{{ $vehicle['precio'] }}</p>
                        <div class="mt-5 grid gap-2">
                            <a href="https://wa.me/54{{ $vehicle['telefono'] }}?text={{ urlencode('Hola, quiero consultar por ' . $vehicle['titulo'] . ' publicado en Rodar X.') }}"
                               target="_blank"
                               class="rounded-md bg-[#0066ff] px-4 py-3 text-center text-sm font-black text-white transition hover:bg-blue-500">
                                WhatsApp
                            </a>
                            <a href="https://wa.me/54{{ $vehicle['telefono'] }}?text={{ urlencode('Hola, quiero reservar una visita por ' . $vehicle['titulo'] . ' en Rodar X.') }}"
                               target="_blank"
                               class="rounded-md bg-[#0d1120] px-4 py-3 text-center text-sm font-black text-white transition hover:bg-slate-800">
                                Reservar
                            </a>
                            <a href="https://wa.me/54{{ $vehicle['telefono'] }}?text={{ urlencode('Hola, quiero coordinar una visita por ' . $vehicle['titulo'] . ' en Rodar X.') }}"
                               target="_blank"
                               class="rounded-md border border-slate-200 px-4 py-3 text-center text-sm font-black text-slate-800 transition hover:border-[#0066ff] hover:text-[#0066ff]">
                                Coordinar visita
                            </a>
                        </div>

                        <dl class="mt-5 grid grid-cols-2 gap-2 text-sm">
                            @foreach ([
                                'Año' => $vehicle['anio'],
                                'Km' => $vehicle['km'],
                                'Caja' => $vehicle['transmision'],
                                'Ubicacion' => $vehicle['ciudad'],
                                'Estado' => $vehicle['estado_general_puntaje'] . '/10',
                                'ID' => $vehicle['inventory_id'],
                            ] as $label => $value)
                                <div class="rounded-md bg-slate-50 p-3">
                                    <dt class="text-xs font-black uppercase tracking-[0.14em] text-slate-400">{{ $label }}</dt>
                                    <dd class="mt-1 font-black text-slate-950">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </aside>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-8 lg:grid-cols-[1fr_360px]">
            <div class="min-w-0 space-y-8">
                <section>
                    <div class="grid min-w-0 grid-cols-1 gap-3 lg:grid-cols-[1fr_190px]">
                        <div class="aspect-[16/10] overflow-hidden rounded-lg bg-slate-200">
                            <img src="{{ asset($vehicle['imagen']) }}" alt="{{ $vehicle['titulo'] }}" class="h-full w-full object-cover">
                        </div>
                        <div class="grid grid-cols-3 gap-3 lg:grid-cols-1">
                            @foreach (['images/rodarx/premium/car-2.jpg', 'images/rodarx/premium/car-3.jpg', 'images/rodarx/premium/car-4.jpg'] as $image)
                                <div class="aspect-video overflow-hidden rounded-lg bg-slate-200 lg:aspect-[16/10]">
                                    <img src="{{ asset($image) }}" alt="Vista del vehiculo" class="h-full w-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
                        @foreach (['Fotos', 'Video', 'Interior', 'Motor', '360°'] as $tab)
                            <button class="whitespace-nowrap rounded-md border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-700 shadow-sm transition hover:border-[#0066ff] hover:text-[#0066ff]">
                                {{ $tab }}
                            </button>
                        @endforeach
                    </div>
                </section>

                <section class="grid gap-4 md:grid-cols-4">
                    @foreach ([
                        ['label' => 'Precio competitivo', 'value' => $vehicle['variacion_precio']],
                        ['label' => 'Alta demanda', 'value' => $vehicle['demanda']],
                        ['label' => 'Interesados', 'value' => $vehicle['consultas'] . ' consultas'],
                        ['label' => 'Vendedor', 'value' => 'Verificado OK'],
                    ] as $item)
                        <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                            <p class="text-xs font-black uppercase tracking-[0.18em] text-[#0066ff]">{{ $item['label'] }}</p>
                            <p class="mt-3 text-lg font-black text-slate-950">{{ $item['value'] }}</p>
                        </article>
                    @endforeach
                </section>

                <x-rodarx-photo-checklist />

                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Ficha completa</p>
                    <h2 class="mt-2 text-3xl font-black">Datos del vehiculo</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            'Marca' => $vehicle['marca'],
                            'Modelo' => $vehicle['modelo'],
                            'Año' => $vehicle['anio'],
                            'Version' => $vehicle['version'],
                            'Combustible' => $vehicle['combustible'],
                            'Caja' => $vehicle['transmision'],
                            'Origen' => $vehicle['ciudad'] . ', ' . $vehicle['provincia'],
                            'Unico dueño' => $vehicle['unico_dueno'],
                        ] as $label => $value)
                            <div class="rounded-md bg-slate-50 p-4">
                                <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-400">{{ $label }}</p>
                                <p class="mt-1 font-black text-slate-950">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Equipamiento</p>
                        <h2 class="mt-2 text-2xl font-black">Extras destacados</h2>
                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($vehicle['extras'] as $extra)
                                <span class="rounded-md bg-blue-50 px-3 py-2 text-sm font-black text-[#0066ff]">{{ $extra }}</span>
                            @endforeach
                        </div>
                    </article>

                    <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Estado general</p>
                        <h2 class="mt-2 text-2xl font-black">{{ $vehicle['estado_general_puntaje'] }}/10</h2>
                        <div class="mt-5 space-y-3">
                            @foreach ($vehicle['estado_items'] as $item)
                                <div>
                                    <div class="flex justify-between text-sm font-black">
                                        <span>{{ $item['label'] }}</span>
                                        <span>{{ $item['score'] }}/10</span>
                                    </div>
                                    <div class="mt-1 h-2 rounded-full bg-slate-100">
                                        <div class="h-2 rounded-full bg-[#0066ff]" style="width: {{ $item['score'] * 10 }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                </section>

                <section class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Mantenimiento</p>
                        <h2 class="mt-2 text-2xl font-black">Historial declarado</h2>
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            @foreach ($vehicle['mantenimiento'] as $label => $value)
                                <div class="rounded-md bg-slate-50 p-4">
                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-400">{{ $label }}</p>
                                    <p class="mt-1 font-black">{{ $value }}</p>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Documentacion</p>
                        <h2 class="mt-2 text-2xl font-black">Transferencia</h2>
                        <div class="mt-5 grid gap-3">
                            @foreach ($vehicle['transferencia'] as $label => $value)
                                <div class="rounded-md bg-slate-50 p-4">
                                    <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-400">{{ $label }}</p>
                                    <p class="mt-1 font-black">{{ $value }}</p>
                                </div>
                            @endforeach
                        </div>
                    </article>
                </section>

                <section class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Detalles</p>
                        <h2 class="mt-2 text-2xl font-black">Choques y observaciones</h2>
                        <p class="mt-4 text-sm font-bold text-slate-500">Choque: {{ $vehicle['detalles_publicacion']['Choque'] }}</p>
                        <p class="mt-2 leading-relaxed text-slate-700">{{ $vehicle['detalles_publicacion']['Detalles'] }}</p>
                    </article>

                    <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Negociacion</p>
                        <h2 class="mt-2 text-2xl font-black">Puntos de oferta</h2>
                        <div class="mt-5 space-y-2">
                            @foreach ($vehicle['negociacion'] as $item)
                                <p class="rounded-md bg-slate-50 px-4 py-3 text-sm font-black text-slate-700">{{ $item }}</p>
                            @endforeach
                        </div>
                    </article>
                </section>

                <x-rodarx-premium-ad title="Banner dentro de ficha" subtitle="Espacio publicitario integrado a la ficha para agencias y servicios asociados." />
            </div>

            <aside class="min-w-0 space-y-5 lg:sticky lg:top-28 lg:self-start">
                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Simula tu compra</p>
                    <h2 class="mt-2 text-2xl font-black">Cuota estimada</h2>
                    <div class="mt-5 space-y-3">
                        <input type="text" value="Entrega USD 8.000" class="w-full rounded-md border-slate-200 text-sm font-bold focus:border-[#0066ff] focus:ring-[#0066ff]">
                        <select class="w-full rounded-md border-slate-200 text-sm font-bold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            <option>24 cuotas</option>
                            <option>36 cuotas</option>
                            <option>48 cuotas</option>
                        </select>
                    </div>
                    <div class="mt-5 rounded-md bg-[#0d1120] p-4 text-white">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-blue-200">Resultado visual</p>
                        <p class="mt-2 text-3xl font-black">USD 720</p>
                        <p class="mt-1 text-sm font-semibold text-slate-300">Cuota estimada demo/no funcional.</p>
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Vendedor</p>
                    <h2 class="mt-2 text-2xl font-black">{{ $vehicle['vendedor_nombre'] }}</h2>
                    <p class="mt-2 text-sm font-semibold text-slate-600">{{ $vehicle['vendedor_tipo'] }} · Rostro {{ $vehicle['verificacion_rostro'] }}</p>
                    <p class="mt-4 rounded-md bg-emerald-50 px-3 py-2 text-sm font-black text-emerald-700">Vendedor verificado OK</p>
                </section>
            </aside>
        </section>
    </main>
</body>
</html>

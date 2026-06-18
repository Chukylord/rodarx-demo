<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $vehicle['titulo'] }} | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-950">

    <x-rodarx-header active="vehiculos" />

    <main class="mx-auto max-w-7xl px-4 py-8">
        <div class="mb-5">
            <a href="{{ route('vehicles.index') }}" class="font-bold text-[#0066ff] hover:underline">
                Volver al listado
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
            <section class="space-y-6">
                <section class="overflow-hidden rounded-lg border border-slate-200 bg-[#0d1120] text-white shadow-sm">
                    <div class="grid gap-6 p-5 md:grid-cols-[1fr_auto] md:p-6">
                        <div>
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-md bg-[#0066ff] px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-white">
                                    {{ $vehicle['inventory_id'] }}
                                </span>
                                <span class="rounded-md bg-white px-3 py-1 text-xs font-bold text-[#0066ff]">
                                    Vendedor verificado
                                </span>
                                @if ($vehicle['destacado'])
                                    <span class="rounded-md border border-white/20 bg-white/10 px-3 py-1 text-xs font-bold text-white">
                                        Publicación destacada
                                    </span>
                                @endif
                            </div>

                            <h1 class="mt-5 text-3xl font-bold leading-tight md:text-5xl">{{ $vehicle['titulo'] }}</h1>
                            <p class="mt-2 text-lg text-slate-200">{{ $vehicle['version'] }}</p>
                            <p class="mt-2 text-slate-300">{{ $vehicle['ciudad'] }}, {{ $vehicle['provincia'] }} · {{ $vehicle['estado'] }}</p>

                            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                <div class="rounded-md bg-white/10 p-3">
                                    <p class="text-xs text-slate-300">Marca</p>
                                    <p class="font-bold">{{ $vehicle['marca'] }}</p>
                                </div>
                                <div class="rounded-md bg-white/10 p-3">
                                    <p class="text-xs text-slate-300">Modelo</p>
                                    <p class="font-bold">{{ $vehicle['modelo'] }}</p>
                                </div>
                                <div class="rounded-md bg-white/10 p-3">
                                    <p class="text-xs text-slate-300">Año</p>
                                    <p class="font-bold">{{ $vehicle['anio'] }}</p>
                                </div>
                                <div class="rounded-md bg-white/10 p-3">
                                    <p class="text-xs text-slate-300">Kilometraje</p>
                                    <p class="font-bold">{{ $vehicle['km'] }} km</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-lg bg-white p-5 text-slate-950 md:min-w-64">
                            <p class="text-sm text-slate-500">Precio</p>
                            <p class="text-4xl font-bold text-[#0066ff]">{{ $vehicle['precio'] }}</p>
                            <p class="mt-4 text-sm text-slate-500">Estado general</p>
                            <div class="mt-2 flex items-end gap-2">
                                <span class="text-4xl font-bold">{{ $vehicle['estado_general_puntaje'] }}/10</span>
                                <span class="pb-1 text-sm font-semibold text-green-600">Verificado OK</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="aspect-[16/9] bg-[#0d1120]">
                        <img src="{{ asset('images/rodarx/vehicle-placeholder.svg') }}"
                             alt="Imagen demo de {{ $vehicle['titulo'] }}"
                             class="h-full w-full object-cover">
                    </div>
                    <div class="grid grid-cols-2 gap-3 p-3 sm:grid-cols-5">
                        @for ($i = 1; $i <= 10; $i++)
                            <div class="aspect-[4/3] rounded-md border border-slate-200 bg-slate-50">
                                <img src="{{ asset('images/rodarx/vehicle-placeholder.svg') }}"
                                     alt="Foto obligatoria demo {{ $i }}"
                                     class="h-full w-full rounded-md object-cover">
                            </div>
                        @endfor
                    </div>
                </section>

                <x-rodarx-photo-checklist />

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="text-2xl font-bold">Datos del vehículo</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ([
                            'Marca' => $vehicle['marca'],
                            'Modelo' => $vehicle['modelo'],
                            'Año' => $vehicle['anio'],
                            'Versión' => $vehicle['version'],
                            'Combustible' => $vehicle['combustible'],
                            'Tipo de caja' => $vehicle['transmision'],
                            'Ciudad' => $vehicle['ciudad'],
                            'Provincia' => $vehicle['provincia'],
                            'Único dueño' => $vehicle['unico_dueno'],
                        ] as $label => $value)
                            <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm text-slate-500">{{ $label }}</p>
                                <p class="mt-1 text-lg font-bold">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="text-2xl font-bold">Extras / equipamiento</h2>
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($vehicle['extras'] as $extra)
                            <span class="rounded-md bg-blue-50 px-3 py-2 text-sm font-bold text-[#0066ff]">{{ $extra }}</span>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold">Estado general</h2>
                            <p class="text-sm text-slate-500">Puntuación visual del 1 al 10 solicitada en el Excel.</p>
                        </div>
                        <div class="rounded-md bg-[#0066ff] px-4 py-3 text-center text-white">
                            <p class="text-xs font-bold uppercase tracking-[0.16em]">General</p>
                            <p class="text-3xl font-bold">{{ $vehicle['estado_general_puntaje'] }}/10</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @foreach ($vehicle['estado_items'] as $item)
                            <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-bold">{{ $item['label'] }}</p>
                                    <span class="text-sm font-bold text-[#0066ff]">{{ $item['score'] }}/10</span>
                                </div>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-full rounded-full bg-[#0066ff]" style="width: {{ $item['score'] * 10 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="text-2xl font-bold">Historial de mantenimiento</h2>
                    <p class="mt-1 text-sm text-slate-500">Fechas manuales con barras, formato DD/MM/AA.</p>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($vehicle['mantenimiento'] as $label => $value)
                            <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm text-slate-500">{{ $label }}</p>
                                <p class="mt-1 text-lg font-bold">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="text-2xl font-bold">Transferencia y documentación</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        @foreach ($vehicle['transferencia'] as $label => $value)
                            <div class="rounded-md border border-green-100 bg-green-50 p-4">
                                <p class="text-sm font-semibold text-green-700">{{ $label }}</p>
                                <p class="mt-1 text-lg font-bold text-green-950">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="text-2xl font-bold">Detalles del vehículo</h2>
                    <div class="mt-5 grid gap-3 md:grid-cols-[220px_1fr]">
                        <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Choque</p>
                            <p class="mt-1 text-lg font-bold">{{ $vehicle['detalles_publicacion']['Choque'] }}</p>
                        </div>
                        <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Detalles</p>
                            <p class="mt-1 font-semibold text-slate-700">{{ $vehicle['detalles_publicacion']['Detalles'] }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="text-2xl font-bold">Negociación</h2>
                    <p class="mt-1 text-sm text-slate-500">Opciones visuales, sin cálculo real en esta sub-etapa.</p>
                    <div class="mt-5 grid gap-3 md:grid-cols-3">
                        @foreach ($vehicle['negociacion'] as $option)
                            <div class="rounded-md border border-blue-100 bg-blue-50 p-4">
                                <p class="font-bold text-slate-950">{{ $option }}</p>
                                <span class="mt-3 inline-flex rounded-md bg-white px-3 py-1 text-xs font-bold text-[#0066ff]">Oferta</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <x-rodarx-ad
                    eyebrow="Banner en ficha de vehículo"
                    title="Espacio publicitario disponible"
                    subtitle="Publicidad mensual Rodar X para agencias, seguros, créditos o servicios." />

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="text-2xl font-bold">Descripción</h2>
                    <p class="mt-3 leading-relaxed text-slate-600">{{ $vehicle['descripcion'] }}</p>
                </section>
            </section>

            <aside class="space-y-5">
                <div class="sticky top-28 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Datos del vendedor</p>
                    <h2 class="mt-2 text-2xl font-bold">Consultar publicación</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Contacto por WhatsApp y gestión manual de la consulta.
                    </p>

                    <div class="mt-5 space-y-3 rounded-md border border-slate-200 bg-slate-50 p-4">
                        <div>
                            <p class="text-sm text-slate-500">Nombre y apellido</p>
                            <p class="text-lg font-bold">{{ $vehicle['vendedor_nombre'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Teléfono</p>
                            <p class="font-bold">+54 {{ $vehicle['telefono'] }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="rounded-md bg-green-50 p-3">
                                <p class="text-xs text-green-700">Estado</p>
                                <p class="font-bold text-green-950">Verificado OK</p>
                            </div>
                            <div class="rounded-md bg-blue-50 p-3">
                                <p class="text-xs text-[#0066ff]">Rostro</p>
                                <p class="font-bold text-slate-950">{{ $vehicle['verificacion_rostro'] }}</p>
                            </div>
                        </div>
                    </div>

                    <a href="https://wa.me/54{{ $vehicle['telefono'] }}?text={{ urlencode('Hola, vi el ' . $vehicle['titulo'] . ' en Rodar X y quiero más información.') }}"
                       target="_blank"
                       class="mt-5 block rounded-md bg-green-600 px-5 py-4 text-center font-bold text-white shadow-sm transition hover:bg-green-700">
                        Consultar por WhatsApp
                    </a>
                    <a href="{{ route('vehicles.index') }}"
                       class="mt-3 block rounded-md bg-[#0d1120] px-5 py-4 text-center font-bold text-white transition hover:bg-slate-800">
                        Ver más vehículos
                    </a>

                    <p class="mt-5 text-xs leading-relaxed text-slate-500">
                        Rodar X no interviene en la operación comercial. Comprador y vendedor deben verificar documentación, estado y condiciones del vehículo.
                    </p>
                </div>

                <x-rodarx-ad
                    eyebrow="Ficha"
                    title="Tu agencia acá"
                    subtitle="Banner lateral en desktop; en mobile se apila debajo de la ficha." />
            </aside>
        </div>
    </main>

</body>
</html>

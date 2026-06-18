<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carga premium | Rodar X Opcion 2</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-950">
    <x-rodarx-premium-header active="vendedor" />

    <main class="mx-auto max-w-7xl px-4 py-10">
        <div class="grid gap-8 lg:grid-cols-[300px_1fr]">
            <aside class="space-y-4 lg:sticky lg:top-28 lg:self-start">
                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Publicacion</p>
                    <h1 class="mt-2 text-3xl font-black">82% optimizada</h1>
                    <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full w-[82%] rounded-full bg-[#0066ff]"></div>
                    </div>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-xl font-black">Checklist</h2>
                    <div class="mt-4 space-y-2 text-sm font-bold">
                        <p class="rounded-md bg-emerald-50 px-3 py-2 text-emerald-700">OK Fotos cargadas</p>
                        <p class="rounded-md bg-emerald-50 px-3 py-2 text-emerald-700">OK Descripcion completa</p>
                        <p class="rounded-md bg-emerald-50 px-3 py-2 text-emerald-700">OK Kilometraje informado</p>
                        <p class="rounded-md bg-amber-50 px-3 py-2 text-amber-700">Falta: agregar foto del motor</p>
                    </div>
                </section>
            </aside>

            <section class="space-y-6">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Vender en Rodar X</p>
                    <h1 class="mt-2 text-4xl font-black md:text-5xl">Una carga mas guiada, visual y vendible.</h1>
                    <p class="mt-4 max-w-2xl text-lg font-semibold text-slate-600">
                        La demo muestra pasos y asistencia comercial sin tocar logica real ni base de datos.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-4">
                    @foreach (['Subi fotos', 'Datos del vehiculo', 'Precio sugerido', 'Publicar'] as $step)
                        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-400">Paso {{ $loop->iteration }}</p>
                            <p class="mt-2 font-black text-slate-950">{{ $step }}</p>
                        </div>
                    @endforeach
                </div>

                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Paso 1</p>
                    <h2 class="mt-2 text-3xl font-black">Subi fotos</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                        @foreach (['Principal', 'Lateral', 'Frente', 'Interior', 'Motor'] as $photo)
                            <div class="aspect-[4/3] rounded-lg border border-dashed border-slate-300 bg-slate-50 p-4">
                                <p class="text-sm font-black text-slate-500">{{ $photo }}</p>
                            </div>
                        @endforeach
                    </div>
                    <x-rodarx-photo-checklist compact class="mt-5" />
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Paso 2</p>
                    <h2 class="mt-2 text-3xl font-black">Datos del vehiculo</h2>
                    <div class="mt-5 grid gap-4 md:grid-cols-3">
                        @foreach ([
                            ['Marca', 'Toyota'],
                            ['Modelo', 'Corolla'],
                            ['Año', '2022'],
                            ['Version', 'XEI 2.0 CVT'],
                            ['Kilometraje', '34.000'],
                            ['Caja', 'Automatica'],
                            ['Combustible', 'Nafta'],
                            ['Ciudad', 'Cordoba Capital'],
                            ['ID inventario', 'RX-0042'],
                        ] as $field)
                            <label class="block">
                                <span class="text-xs font-black uppercase tracking-[0.16em] text-slate-400">{{ $field[0] }}</span>
                                <input type="text" value="{{ $field[1] }}" class="mt-2 w-full rounded-md border-slate-200 text-sm font-bold focus:border-[#0066ff] focus:ring-[#0066ff]">
                            </label>
                        @endforeach
                    </div>
                </section>

                <section class="grid gap-6 lg:grid-cols-2">
                    <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Paso 3</p>
                        <h2 class="mt-2 text-3xl font-black">Precio sugerido</h2>
                        <p class="mt-4 text-5xl font-black">USD 24.500</p>
                        <p class="mt-3 text-sm font-semibold text-slate-600">Referencia visual demo segun estado, kilometraje y publicaciones similares.</p>
                    </article>

                    <article class="rounded-lg border border-slate-200 bg-[#0d1120] p-6 text-white shadow-sm">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-200">Concepto visual</p>
                        <h2 class="mt-2 text-3xl font-black">Descripcion sugerida por Rodar X</h2>
                        <p class="mt-4 leading-relaxed text-slate-300">
                            Toyota Corolla XEI 2022 en excelente estado general, con caja automatica, bajo kilometraje y mantenimiento declarado. Ideal para uso diario y ruta, con vendedor verificado y documentacion lista para revisar.
                        </p>
                        <p class="mt-4 text-sm font-bold text-blue-200">Demo visual/no IA real implementada.</p>
                    </article>
                </section>

                <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Paso 4</p>
                    <h2 class="mt-2 text-3xl font-black">Publicar</h2>
                    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                        <button class="rounded-md bg-[#0066ff] px-5 py-3 text-sm font-black text-white transition hover:bg-blue-500">Enviar a revision</button>
                        <a href="{{ route('premium.seller.dashboard') }}" class="rounded-md border border-slate-200 px-5 py-3 text-center text-sm font-black text-slate-700 transition hover:border-[#0066ff] hover:text-[#0066ff]">Ver dashboard</a>
                    </div>
                </section>
            </section>
        </div>
    </main>
</body>
</html>

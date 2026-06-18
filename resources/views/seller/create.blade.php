<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar vehículo | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900">

    <div class="min-h-screen flex">
        <aside class="hidden lg:flex lg:w-72 bg-slate-950 text-white flex-col">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <x-rodarx-logo variant="iso" class="h-12 w-12" />
                    <div>
                        <h1 class="text-xl font-bold">Rodar X</h1>
                        <p class="text-xs text-slate-400">Panel vendedor</p>
                    </div>
                </div>
            </div>

            <nav class="p-4 space-y-2 text-sm font-semibold">
                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    Mi panel
                </a>
                <a href="{{ route('seller.vehicles.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-blue-600">
                    Cargar vehículo
                </a>
                <a href="{{ route('seller.plan') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    Mi plan
                </a>
                <a href="{{ route('seller.metrics') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    Métricas
                </a>
                <a href="{{ route('vehicles.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    Ver portal
                </a>
            </nav>

            <div class="mt-auto p-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-3 rounded-2xl hover:bg-white/10 text-sm font-semibold">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1">
            <header class="bg-white border-b border-slate-200">
                <div class="px-4 md:px-8 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Demo carga publicación</p>
                        <h2 class="text-2xl md:text-3xl font-extrabold">
                            Estructura solicitada para publicar vehículo
                        </h2>
                    </div>

                    <a href="{{ route('seller.dashboard') }}"
                       class="px-4 py-3 rounded-xl bg-slate-100 text-slate-700 font-bold text-center hover:bg-slate-200">
                        Volver al panel
                    </a>
                </div>
            </header>

            <div class="p-4 md:p-8">
                <form method="POST" action="{{ route('seller.vehicles.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="grid xl:grid-cols-[minmax(0,1fr)_360px] gap-8">
                        <section class="space-y-6">
                            <div class="bg-[#0d1120] rounded-3xl p-6 md:p-8 text-white shadow-xl">
                                <p class="text-sm font-bold uppercase tracking-[0.18em] text-blue-200">Publicación demo</p>
                                <h3 class="mt-3 text-3xl font-extrabold">Carga visual dividida en 8 pasos</h3>
                                <p class="mt-3 max-w-3xl text-slate-300">
                                    Los campos reflejan la hoja PUBLICACION del Excel. Esta pantalla no agrega lógica nueva de base de datos.
                                </p>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 1</span>
                                <h3 class="text-2xl font-extrabold">Datos del vendedor</h3>
                                <p class="text-slate-500 text-sm">Teléfono, nombre y verificación visual.</p>

                                <div class="mt-6 grid md:grid-cols-2 gap-5">
                                    <label class="block">
                                        <span class="text-sm font-bold text-slate-700">Teléfono</span>
                                        <input type="text" name="telefono" placeholder="Ej: 3515551234" class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                    </label>
                                    <label class="block">
                                        <span class="text-sm font-bold text-slate-700">Nombre y apellido</span>
                                        <input type="text" name="nombre_apellido" placeholder="Ej: Marina Peralta" class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                    </label>
                                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-4">
                                        <p class="text-sm font-bold text-[#0066ff]">Verificación de rostro</p>
                                        <p class="mt-1 text-sm text-slate-600">Pendiente / Verificado, solo visual para demo.</p>
                                    </div>
                                    <div class="rounded-2xl border border-green-100 bg-green-50 p-4">
                                        <p class="text-sm font-bold text-green-700">Estado</p>
                                        <p class="mt-1 text-lg font-extrabold text-green-950">Verificado OK</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 2</span>
                                <h3 class="text-2xl font-extrabold">Fotos obligatorias</h3>
                                <p class="text-slate-500 text-sm">La versión real solicitará diez fotos antes de publicar.</p>

                                <x-rodarx-photo-checklist class="mt-6" compact />

                                <label class="mt-6 block border-2 border-dashed border-slate-300 rounded-3xl p-8 text-center bg-slate-50 hover:bg-slate-100 cursor-pointer">
                                    <input type="file" name="fotos[]" multiple class="hidden">
                                    <p class="text-4xl font-bold text-[#0066ff]">10</p>
                                    <p class="font-bold text-slate-700">Seleccionar fotos demo</p>
                                    <p class="text-sm text-slate-500 mt-1">Placeholder visual; no se implementa carga real en esta etapa.</p>
                                </label>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 3</span>
                                <h3 class="text-2xl font-extrabold">Datos del vehículo</h3>

                                <div class="mt-6 grid md:grid-cols-2 gap-5">
                                    @foreach ([
                                        ['ID de inventario', 'inventory_id', 'RX-0001'],
                                        ['Marca', 'marca', 'Toyota'],
                                        ['Modelo', 'modelo', 'Corolla'],
                                        ['Año', 'anio', '2020'],
                                        ['Versión', 'version', 'XEI 2.0 CVT'],
                                        ['Combustible', 'combustible', 'Nafta'],
                                        ['Tipo de caja', 'tipo_caja', 'Automática'],
                                        ['Ciudad', 'ciudad', 'Córdoba Capital'],
                                        ['Provincia', 'provincia', 'Córdoba'],
                                    ] as $field)
                                        <label class="block">
                                            <span class="text-sm font-bold text-slate-700">{{ $field[0] }}</span>
                                            <input type="text" name="{{ $field[1] }}" placeholder="{{ $field[2] }}" class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                        </label>
                                    @endforeach

                                    <div>
                                        <span class="text-sm font-bold text-slate-700">Único dueño</span>
                                        <div class="mt-2 grid grid-cols-2 gap-3">
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="unico_dueno" class="mr-2"> Sí</label>
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="unico_dueno" class="mr-2"> No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 4</span>
                                <h3 class="text-2xl font-extrabold">Extras</h3>
                                <div class="mt-6 grid sm:grid-cols-2 gap-3">
                                    @foreach (['Aire acondicionado', 'Tapizado de cuero', 'Pantalla', 'Cámara retrovisora'] as $extra)
                                        <label class="rounded-xl border border-slate-200 bg-slate-50 p-4 font-bold">
                                            <input type="checkbox" class="mr-2 rounded border-slate-300 text-[#0066ff] focus:ring-[#0066ff]">
                                            {{ $extra }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 5</span>
                                <h3 class="text-2xl font-extrabold">Estado general</h3>
                                <p class="text-slate-500 text-sm">Puntuación general y subitems del 1 al 10.</p>

                                <div class="mt-6 grid md:grid-cols-2 gap-5">
                                    @foreach (['Puntuación general 1 a 10', 'Caja', 'Tracción', 'Suspensión', 'Detalles', 'Aire acondicionado', 'Ventilación', 'Motor', 'Tapizado e interior'] as $field)
                                        <label class="block">
                                            <span class="text-sm font-bold text-slate-700">{{ $field }}</span>
                                            <input type="text" placeholder="{{ $field === 'Detalles' ? 'Texto breve' : '8/10' }}" class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 6</span>
                                <h3 class="text-2xl font-extrabold">Historial de mantenimiento</h3>
                                <p class="text-slate-500 text-sm">Fechas manuales con barras, sin almanaque/calendario.</p>

                                <div class="mt-6 grid md:grid-cols-2 gap-5">
                                    @foreach ([
                                        'Último cambio de aceite' => '01/02/26',
                                        'Último cambio de correa' => '15/09/25',
                                        'Último cambio de filtros' => '01/02/26',
                                        'Cubiertas por porcentaje' => '50%',
                                        'Frenos' => '12/12/25',
                                        'VTV' => '20/03/26',
                                    ] as $label => $placeholder)
                                        <label class="block">
                                            <span class="text-sm font-bold text-slate-700">{{ $label }}</span>
                                            <input type="text" placeholder="{{ $placeholder }}" class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 7</span>
                                <h3 class="text-2xl font-extrabold">Transferencia y documentación</h3>

                                <div class="mt-6 grid md:grid-cols-2 gap-5">
                                    <div>
                                        <span class="text-sm font-bold text-slate-700">Patente</span>
                                        <div class="mt-2 grid grid-cols-2 gap-3">
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="patente" class="mr-2"> Al día</label>
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="patente" class="mr-2"> Adeuda</label>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-sm font-bold text-slate-700">Verificación de chasis</span>
                                        <div class="mt-2 grid grid-cols-2 gap-3">
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="chasis" class="mr-2"> Sí</label>
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="chasis" class="mr-2"> No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold mb-3">Paso 8</span>
                                <h3 class="text-2xl font-extrabold">Detalles y negociación</h3>

                                <div class="mt-6 space-y-5">
                                    <div>
                                        <span class="text-sm font-bold text-slate-700">Choque</span>
                                        <div class="mt-2 grid grid-cols-2 gap-3 md:w-80">
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="choque" class="mr-2"> Sí</label>
                                            <label class="rounded-xl border border-slate-200 bg-slate-50 p-3 font-bold"><input type="radio" name="choque" class="mr-2"> No</label>
                                        </div>
                                    </div>

                                    <label class="block">
                                        <span class="text-sm font-bold text-slate-700">Detalles</span>
                                        <textarea rows="4" placeholder="Describir detalles visibles, deuda o puntos a negociar." class="mt-1 w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    </label>

                                    <div class="grid md:grid-cols-3 gap-3">
                                        @foreach (['Oferta al comprador por motor', 'Oferta al comprador por mantenimiento', 'Oferta al vendedor por deuda administrativa'] as $offer)
                                            <label class="rounded-xl border border-blue-100 bg-blue-50 p-4 font-bold">
                                                <input type="checkbox" class="mr-2 rounded border-slate-300 text-[#0066ff] focus:ring-[#0066ff]">
                                                {{ $offer }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </section>

                        <aside>
                            <div class="sticky top-8 bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                                <h3 class="text-2xl font-extrabold">Resumen demo</h3>
                                <p class="text-slate-500 text-sm mt-1">
                                    Al guardar, se usa el flujo existente y la publicación queda pendiente de aprobación.
                                </p>

                                <div class="mt-6 space-y-4">
                                    <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100">
                                        <p class="text-sm text-blue-700 font-bold">ID sugerido</p>
                                        <p class="text-xl font-extrabold text-blue-900">RX-0001</p>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-green-50 border border-green-100">
                                        <p class="text-sm text-green-700 font-bold">Vendedor</p>
                                        <p class="text-xl font-extrabold text-green-950">Verificado OK</p>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-100">
                                        <p class="text-sm text-amber-700 font-bold">Importante</p>
                                        <p class="text-sm text-amber-900 mt-1">
                                            Fechas manuales con barras. La gestión comercial queda manual para esta demo.
                                        </p>
                                    </div>
                                </div>

                                <button type="submit"
                                        class="mt-6 w-full px-5 py-4 rounded-2xl bg-blue-700 text-white font-bold hover:bg-blue-800 shadow">
                                    Guardar publicación demo
                                </button>

                                <a href="{{ route('seller.dashboard') }}"
                                   class="mt-3 block text-center px-5 py-4 rounded-2xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">
                                    Cancelar
                                </a>
                            </div>
                        </aside>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>

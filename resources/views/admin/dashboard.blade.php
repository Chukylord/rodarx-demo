<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel administrador | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="hidden lg:flex lg:w-72 bg-slate-950 text-white flex-col">
            <div class="p-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <x-rodarx-logo variant="iso" class="h-12 w-12" />
                    <div>
                        <h1 class="text-xl font-bold">Rodar X</h1>
                        <p class="text-xs text-slate-400">Panel administrador</p>
                    </div>
                </div>
            </div>

            <nav class="p-4 space-y-2 text-sm font-semibold">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-blue-600">
                    📊 Dashboard
                </a>

                <a href="#publicaciones"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    🚘 Publicaciones
                </a>

                <a href="#vendedores"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    👥 Vendedores
                </a>

                <a href="#planes"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    💳 Planes
                </a>

                <a href="{{ route('vehicles.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    🌐 Ver portal
                </a>
            </nav>

            <div class="mt-auto p-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-3 rounded-2xl hover:bg-white/10 text-sm font-semibold">
                        🚪 Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>

        {{-- Contenido --}}
        <main class="flex-1">

            {{-- Topbar --}}
            <header class="bg-white border-b border-slate-200">
                <div class="px-4 md:px-8 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Administración general</p>
                        <h2 class="text-2xl md:text-3xl font-extrabold">
                            Panel administrador
                        </h2>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('vehicles.index') }}"
                           class="px-4 py-3 rounded-xl bg-blue-700 text-white font-bold text-center hover:bg-blue-800 shadow">
                            Ver portal público
                        </a>
                    </div>
                </div>
            </header>

            <div class="p-4 md:p-8">

                {{-- Resumen superior --}}
                <section class="mb-8">
                    <div class="bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 rounded-3xl p-6 md:p-8 text-white shadow-xl">
                        <div class="grid lg:grid-cols-2 gap-8 items-center">
                            <div>
                                <span class="inline-flex px-3 py-1 rounded-full bg-white/10 text-blue-100 text-xs font-bold mb-3">
                                    Vista general del negocio
                                </span>

                                <h3 class="text-2xl md:text-4xl font-extrabold">
                                    Controlá publicaciones, vendedores, planes e ingresos desde un solo lugar
                                </h3>

                                <p class="text-slate-300 mt-3">
                                    Esta vista permite a la administradora revisar vehículos antes de publicarlos, detectar usuarios sospechosos y medir el rendimiento del portal.
                                </p>
                            </div>

                            <div class="grid grid-cols-3 gap-3 text-center">
                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-2xl font-extrabold">{{ $stats['publicaciones_aceptadas'] }}</p>
                                    <p class="text-xs text-blue-100">Aceptadas</p>
                                </div>

                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-2xl font-extrabold">{{ $stats['publicaciones_pendientes'] }}</p>
                                    <p class="text-xs text-blue-100">Pendientes</p>
                                </div>

                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-2xl font-extrabold">{{ $stats['ingresos_mes'] }}</p>
                                    <p class="text-xs text-blue-100">Ingresos mes</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Cards métricas --}}
                <section class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Vendedores activos</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['vendedores_activos'] }}</p>
                        <p class="text-xs text-green-600 mt-2 font-bold">Cuentas habilitadas</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Usuarios sospechosos</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['usuarios_sospechosos'] }}</p>
                        <p class="text-xs text-red-600 mt-2 font-bold">Requieren revisión</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Usuarios premium</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['premium'] }}</p>
                        <p class="text-xs text-blue-600 mt-2 font-bold">Planes destacados</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Conversaciones</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['conversaciones'] }}</p>
                        <p class="text-xs text-slate-500 mt-2">Contactos generados</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Visitas del portal</p>
                        <p class="text-3xl font-extrabold mt-2">{{ number_format($stats['visitas'], 0, ',', '.') }}</p>
                        <p class="text-xs text-green-600 mt-2 font-bold">Tráfico total</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Pendientes</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['publicaciones_pendientes'] }}</p>
                        <p class="text-xs text-amber-600 mt-2 font-bold">A revisar</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Rechazadas</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['publicaciones_rechazadas'] }}</p>
                        <p class="text-xs text-red-600 mt-2 font-bold">Con observaciones</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Ingresos del mes</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['ingresos_mes'] }}</p>
                        <p class="text-xs text-blue-600 mt-2 font-bold">Planes y destacados</p>
                    </div>
                </section>

                {{-- Publicaciones --}}
                <section id="publicaciones" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-8">
                    <div class="p-6 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-extrabold">Publicaciones</h3>
                            <p class="text-slate-500 text-sm">
                                Revisión de vehículos cargados por vendedores.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3">
                            <select class="rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                                <option>Todas</option>
                                <option>Pendientes</option>
                                <option>Aceptadas</option>
                                <option>Rechazadas</option>
                            </select>

                            <button class="px-4 py-3 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">
                                Exportar
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 text-left">Vehículo</th>
                                    <th class="px-6 py-4 text-left">Vendedor</th>
                                    <th class="px-6 py-4 text-left">Ciudad</th>
                                    <th class="px-6 py-4 text-left">Precio</th>
                                    <th class="px-6 py-4 text-left">Avance</th>
                                    <th class="px-6 py-4 text-left">Estado</th>
                                    <th class="px-6 py-4 text-right">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @foreach ($publicaciones as $pub)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-3xl">
                                                    {{ $pub['emoji'] }}
                                                </div>

                                                <div>
                                                    <p class="font-bold text-slate-900">{{ $pub['vehiculo'] }}</p>
                                                    <p class="text-xs text-slate-500">ID publicación #{{ $pub['id'] }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <p class="font-bold">{{ $pub['vendedor'] }}</p>
                                            <p class="text-xs text-slate-500">{{ $pub['tipo_vendedor'] }}</p>
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $pub['ciudad'] }}
                                        </td>

                                        <td class="px-6 py-4 font-bold">
                                            {{ $pub['precio'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="w-36">
                                                <div class="flex justify-between text-xs mb-1">
                                                    <span class="text-slate-500">Carga</span>
                                                    <span class="font-bold">{{ $pub['avance'] }}%</span>
                                                </div>

                                                <div class="h-2 rounded-full bg-slate-200 overflow-hidden">
                                                    <div class="h-full rounded-full bg-blue-600"
                                                         style="width: {{ $pub['avance'] }}%">
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($pub['estado'] == 'Aceptada')
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                    Aceptada
                                                </span>
                                            @elseif ($pub['estado'] == 'Pendiente')
                                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                                    Pendiente
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                                    Rechazada
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('vehicles.show', 1) }}"
                                                   class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">
                                                    Ver
                                                </a>

                                                <button class="px-3 py-2 rounded-xl bg-green-100 text-green-700 font-bold hover:bg-green-200">
                                                    Aprobar
                                                </button>

                                                <button class="px-3 py-2 rounded-xl bg-red-100 text-red-700 font-bold hover:bg-red-200">
                                                    Rechazar
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Vendedores --}}
                <section id="vendedores" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-8">
                    <div class="p-6 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-extrabold">Vendedores</h3>
                            <p class="text-slate-500 text-sm">
                                Base de datos de vendedores particulares y agencias.
                            </p>
                        </div>

                        <button class="px-4 py-3 rounded-xl bg-blue-700 text-white font-bold hover:bg-blue-800">
                            Nuevo vendedor
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 text-left">Vendedor</th>
                                    <th class="px-6 py-4 text-left">Tipo</th>
                                    <th class="px-6 py-4 text-left">Ciudad</th>
                                    <th class="px-6 py-4 text-left">Plan</th>
                                    <th class="px-6 py-4 text-left">Publicaciones</th>
                                    <th class="px-6 py-4 text-left">Categoría</th>
                                    <th class="px-6 py-4 text-right">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @foreach ($vendedores as $seller)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4 font-bold">
                                            {{ $seller['nombre'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $seller['tipo'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $seller['ciudad'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $seller['plan'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $seller['publicaciones'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($seller['estado'] == 'Premium')
                                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                                    Premium
                                                </span>
                                            @elseif ($seller['estado'] == 'Sospechoso')
                                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                                    Sospechoso
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                    Activo
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <button class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">
                                                    Ver
                                                </button>

                                                <button class="px-3 py-2 rounded-xl bg-blue-100 text-blue-700 font-bold hover:bg-blue-200">
                                                    Editar
                                                </button>

                                                <button class="px-3 py-2 rounded-xl bg-red-100 text-red-700 font-bold hover:bg-red-200">
                                                    Suspender
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Planes --}}
                <section id="planes" class="grid lg:grid-cols-3 gap-6">
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                        <h3 class="text-xl font-extrabold">Particular</h3>
                        <p class="text-slate-500 text-sm mt-2">Para una persona que vende su vehículo.</p>

                        <p class="text-3xl font-extrabold mt-5">$ 9.999</p>
                        <p class="text-sm text-slate-500">30 días</p>

                        <ul class="mt-5 space-y-2 text-sm text-slate-600">
                            <li>✅ 1 publicación activa</li>
                            <li>✅ Contacto por WhatsApp</li>
                            <li>✅ Publicación revisada</li>
                        </ul>
                    </div>

                    <div class="bg-blue-700 rounded-3xl border border-blue-700 shadow-xl p-6 text-white">
                        <h3 class="text-xl font-extrabold">Agencia Básico</h3>
                        <p class="text-blue-100 text-sm mt-2">Para agencias pequeñas y medianas.</p>

                        <p class="text-3xl font-extrabold mt-5">$ 39.999</p>
                        <p class="text-sm text-blue-100">mensual</p>

                        <ul class="mt-5 space-y-2 text-sm text-blue-50">
                            <li>✅ Hasta 10 publicaciones</li>
                            <li>✅ Métricas básicas</li>
                            <li>✅ Logo de agencia</li>
                        </ul>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                        <h3 class="text-xl font-extrabold">Agencia Premium</h3>
                        <p class="text-slate-500 text-sm mt-2">Para más exposición y mayor volumen.</p>

                        <p class="text-3xl font-extrabold mt-5">$ 79.999</p>
                        <p class="text-sm text-slate-500">mensual</p>

                        <ul class="mt-5 space-y-2 text-sm text-slate-600">
                            <li>✅ Hasta 30 publicaciones</li>
                            <li>✅ Destacadas</li>
                            <li>✅ Mejor posicionamiento</li>
                        </ul>
                    </div>
                </section>

            </div>
        </main>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel vendedor | Rodar X</title>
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
                        <p class="text-xs text-slate-400">Panel vendedor</p>
                    </div>
                </div>
            </div>

            <nav class="p-4 space-y-2 text-sm font-semibold">
                <a href="{{ route('seller.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-blue-600">
                    🏠 Mi panel
                </a>

                <a href="{{ route('seller.vehicles.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    🚘 Cargar vehículo
                </a>

                <a href="{{ route('seller.plan') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    💳 Mi plan
                </a>

                <a href="{{ route('seller.metrics') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
                    📊 Métricas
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
                        <p class="text-sm text-slate-500">Bienvenido</p>
                        <h2 class="text-2xl md:text-3xl font-extrabold">
                            Panel del vendedor
                        </h2>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('vehicles.index') }}"
                        class="px-4 py-3 rounded-xl bg-slate-100 text-slate-700 font-bold text-center hover:bg-slate-200">
                            Ver portal
                        </a>

                        <a href="{{ route('seller.vehicles.create') }}"
                        class="px-4 py-3 rounded-xl bg-blue-700 text-white font-bold text-center hover:bg-blue-800 shadow">
                            + Cargar vehículo
                        </a>
                    </div>
                </div>
            </header>

            <div class="p-4 md:p-8">

                @if (session('success'))
                    <div class="mb-6 rounded-2xl bg-green-100 border border-green-200 text-green-800 px-5 py-4 font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Estado del plan --}}
                <section class="mb-8">
                    <div class="bg-gradient-to-br from-blue-700 to-slate-950 rounded-3xl p-6 md:p-8 text-white shadow-xl">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                            <div>
                                <span class="inline-flex px-3 py-1 rounded-full bg-white/10 text-blue-100 text-xs font-bold mb-3">
                                    Plan activo
                                </span>

                                <h3 class="text-2xl md:text-3xl font-extrabold">
                                    Agencia Básico
                                </h3>

                                <p class="text-blue-100 mt-2">
                                    Tenés hasta 10 publicaciones activas. Tu plan vence el 28/06/2026.
                                </p>
                            </div>

                            <div class="grid grid-cols-3 gap-3 text-center">
                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-2xl font-extrabold">3</p>
                                    <p class="text-xs text-blue-100">Publicadas</p>
                                </div>

                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-2xl font-extrabold">7</p>
                                    <p class="text-xs text-blue-100">Disponibles</p>
                                </div>

                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-2xl font-extrabold">30</p>
                                    <p class="text-xs text-blue-100">Días</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Métricas --}}
                <section class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Visitas totales</p>
                        <p class="text-3xl font-extrabold mt-2">248</p>
                        <p class="text-xs text-green-600 mt-2 font-bold">+18% esta semana</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Consultas recibidas</p>
                        <p class="text-3xl font-extrabold mt-2">13</p>
                        <p class="text-xs text-slate-500 mt-2">Por WhatsApp / formulario</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Pendientes</p>
                        <p class="text-3xl font-extrabold mt-2">1</p>
                        <p class="text-xs text-amber-600 mt-2 font-bold">En revisión</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Rechazadas</p>
                        <p class="text-3xl font-extrabold mt-2">1</p>
                        <p class="text-xs text-red-600 mt-2 font-bold">Requiere corrección</p>
                    </div>
                </section>

                {{-- Publicaciones --}}
                <section class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-extrabold">Mis publicaciones</h3>
                            <p class="text-slate-500 text-sm">
                                Estado de los vehículos cargados para la venta.
                            </p>
                        </div>

                        <a href="{{ route('seller.vehicles.create') }}"
                           class="px-4 py-3 rounded-xl bg-blue-700 text-white font-bold text-center hover:bg-blue-800">
                            Nueva publicación
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 text-left">Vehículo</th>
                                    <th class="px-6 py-4 text-left">Precio</th>
                                    <th class="px-6 py-4 text-left">Avance</th>
                                    <th class="px-6 py-4 text-left">Estado</th>
                                    <th class="px-6 py-4 text-left">Visitas</th>
                                    <th class="px-6 py-4 text-left">Consultas</th>
                                    <th class="px-6 py-4 text-right">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @foreach ($vehicles as $vehicle)
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-3xl">
                                                    {{ $vehicle['emoji'] }}
                                                </div>

                                                <div>
                                                    <p class="font-bold text-slate-900">
                                                        {{ $vehicle['titulo'] }}
                                                    </p>
                                                    <p class="text-xs text-slate-500">
                                                        {{ $vehicle['anio'] }} · {{ $vehicle['km'] }} km
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 font-bold">
                                            {{ $vehicle['precio'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="w-40">
                                                <div class="flex justify-between text-xs mb-1">
                                                    <span class="text-slate-500">Carga</span>
                                                    <span class="font-bold">{{ $vehicle['avance'] }}%</span>
                                                </div>

                                                <div class="h-2 rounded-full bg-slate-200 overflow-hidden">
                                                    <div class="h-full rounded-full bg-blue-600"
                                                         style="width: {{ $vehicle['avance'] }}%">
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($vehicle['estado_color'] == 'green')
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                    {{ $vehicle['estado'] }}
                                                </span>
                                            @elseif ($vehicle['estado_color'] == 'amber')
                                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                                    {{ $vehicle['estado'] }}
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                                    {{ $vehicle['estado'] }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $vehicle['visitas'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $vehicle['consultas'] }}
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('vehicles.show', 1) }}"
                                                   class="px-3 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">
                                                    Ver
                                                </a>

                                                <button class="px-3 py-2 rounded-xl bg-blue-100 text-blue-700 font-bold hover:bg-blue-200">
                                                    Editar
                                                </button>

                                                <button class="px-3 py-2 rounded-xl bg-red-100 text-red-700 font-bold hover:bg-red-200">
                                                    Pausar
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>
        </main>
    </div>

</body>
</html>

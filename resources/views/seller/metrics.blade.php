<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Métricas | Rodar X</title>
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
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">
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
                   class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-blue-600">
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

            <header class="bg-white border-b border-slate-200">
                <div class="px-4 md:px-8 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-slate-500">Rendimiento de publicaciones</p>
                        <h2 class="text-2xl md:text-3xl font-extrabold">
                            Métricas
                        </h2>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('seller.dashboard') }}"
                           class="px-4 py-3 rounded-xl bg-slate-100 text-slate-700 font-bold text-center hover:bg-slate-200">
                            Volver al panel
                        </a>

                        <a href="{{ route('seller.vehicles.create') }}"
                           class="px-4 py-3 rounded-xl bg-blue-700 text-white font-bold text-center hover:bg-blue-800 shadow">
                            + Cargar vehículo
                        </a>
                    </div>
                </div>
            </header>

            <div class="p-4 md:p-8">

                {{-- Resumen --}}
                <section class="mb-8">
                    <div class="bg-gradient-to-br from-blue-700 to-slate-950 rounded-3xl p-6 md:p-8 text-white shadow-xl">
                        <div class="grid lg:grid-cols-2 gap-8 items-center">
                            <div>
                                <span class="inline-flex px-3 py-1 rounded-full bg-white/10 text-blue-100 text-xs font-bold mb-3">
                                    Últimos 30 días
                                </span>

                                <h3 class="text-3xl md:text-4xl font-extrabold">
                                    Rendimiento de tus publicaciones
                                </h3>

                                <p class="text-blue-100 mt-3">
                                    Esta pantalla permite ver qué vehículos generan más visitas, consultas y favoritos.
                                </p>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-3 text-center">
                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-3xl font-extrabold">{{ $stats['visitas_totales'] }}</p>
                                    <p class="text-xs text-blue-100">Visitas totales</p>
                                </div>

                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-3xl font-extrabold">{{ $stats['consultas_totales'] }}</p>
                                    <p class="text-xs text-blue-100">Consultas</p>
                                </div>

                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-3xl font-extrabold">{{ $stats['publicaciones_activas'] }}</p>
                                    <p class="text-xs text-blue-100">Publicaciones</p>
                                </div>

                                <div class="bg-white/10 rounded-2xl p-4">
                                    <p class="text-3xl font-extrabold">{{ $stats['tasa_contacto'] }}</p>
                                    <p class="text-xs text-blue-100">Tasa de contacto</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Cards --}}
                <section class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Visitas</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['visitas_totales'] }}</p>
                        <p class="text-xs text-green-600 mt-2 font-bold">+18% respecto a la semana anterior</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Consultas</p>
                        <p class="text-3xl font-extrabold mt-2">{{ $stats['consultas_totales'] }}</p>
                        <p class="text-xs text-slate-500 mt-2">WhatsApp y formularios</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Publicación más vista</p>
                        <p class="text-xl font-extrabold mt-2">Toyota Corolla</p>
                        <p class="text-xs text-blue-600 mt-2 font-bold">620 visitas</p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                        <p class="text-sm text-slate-500">Mejor oportunidad</p>
                        <p class="text-xl font-extrabold mt-2">Ford Ranger</p>
                        <p class="text-xs text-amber-600 mt-2 font-bold">Pendiente de aprobación</p>
                    </div>
                </section>

                {{-- Gráfico simple --}}
                <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 mb-8">
                    <div class="mb-6">
                        <h3 class="text-2xl font-extrabold">Visitas por día</h3>
                        <p class="text-sm text-slate-500">
                            Ejemplo visual para mostrar el rendimiento semanal.
                        </p>
                    </div>

                    <div class="h-72 flex items-end gap-4 border-b border-slate-200 pb-4">
                        @foreach ($semanal as $dia)
                            <div class="flex-1 flex flex-col items-center justify-end h-full">
                                <div class="w-full bg-blue-600 rounded-t-2xl"
                                     style="height: {{ $dia['visitas'] }}px; max-height: 240px;">
                                </div>

                                <p class="text-xs text-slate-500 mt-3">{{ $dia['dia'] }}</p>
                                <p class="text-xs font-bold">{{ $dia['visitas'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Tabla por vehículo --}}
                <section class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-8">
                    <div class="p-6 border-b border-slate-200">
                        <h3 class="text-2xl font-extrabold">Rendimiento por vehículo</h3>
                        <p class="text-sm text-slate-500">
                            Métricas individuales de cada publicación.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-6 py-4 text-left">Vehículo</th>
                                    <th class="px-6 py-4 text-left">Estado</th>
                                    <th class="px-6 py-4 text-left">Visitas</th>
                                    <th class="px-6 py-4 text-left">Consultas</th>
                                    <th class="px-6 py-4 text-left">Favoritos</th>
                                    <th class="px-6 py-4 text-left">Conversión</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-200">
                                @foreach ($vehiculos as $vehiculo)
                                    @php
                                        $conversion = $vehiculo['visitas'] > 0
                                            ? round(($vehiculo['consultas'] / $vehiculo['visitas']) * 100, 1)
                                            : 0;
                                    @endphp

                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-3xl">
                                                    {{ $vehiculo['emoji'] }}
                                                </div>

                                                <div>
                                                    <p class="font-bold text-slate-900">
                                                        {{ $vehiculo['titulo'] }}
                                                    </p>
                                                    <p class="text-xs text-slate-500">
                                                        Publicación demo
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($vehiculo['estado'] == 'Aceptada')
                                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                                    Aceptada
                                                </span>
                                            @elseif ($vehiculo['estado'] == 'Pendiente')
                                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                                    Pendiente
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                                    Rechazada
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 font-bold">
                                            {{ $vehiculo['visitas'] }}
                                        </td>

                                        <td class="px-6 py-4 font-bold">
                                            {{ $vehiculo['consultas'] }}
                                        </td>

                                        <td class="px-6 py-4 font-bold">
                                            {{ $vehiculo['favoritos'] }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                                {{ $conversion }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Recomendaciones --}}
                <section class="grid lg:grid-cols-3 gap-6">
                    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                        <div class="text-3xl mb-3">📸</div>
                        <h4 class="text-xl font-extrabold">Mejorá las fotos</h4>
                        <p class="text-sm text-slate-500 mt-2">
                            Las publicaciones con más fotos suelen recibir más consultas.
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                        <div class="text-3xl mb-3">💬</div>
                        <h4 class="text-xl font-extrabold">Respondé rápido</h4>
                        <p class="text-sm text-slate-500 mt-2">
                            Una respuesta rápida aumenta las posibilidades de concretar una venta.
                        </p>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                        <div class="text-3xl mb-3">⭐</div>
                        <h4 class="text-xl font-extrabold">Destacá publicaciones</h4>
                        <p class="text-sm text-slate-500 mt-2">
                            Los planes premium podrían mejorar la visibilidad de los vehículos.
                        </p>
                    </div>
                </section>

            </div>
        </main>
    </div>

</body>
</html>

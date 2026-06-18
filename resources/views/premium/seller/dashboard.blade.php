<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard vendedor premium | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-950">
    <x-rodarx-premium-header active="vendedor" />

    <main class="mx-auto max-w-7xl px-4 py-10">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Panel vendedor</p>
                <h1 class="mt-2 text-4xl font-black md:text-5xl">Tus publicaciones, con proxima accion clara.</h1>
            </div>
            <a href="{{ route('premium.seller.create') }}" class="w-fit rounded-md bg-[#0066ff] px-5 py-3 text-sm font-black text-white transition hover:bg-blue-500">
                Cargar vehiculo
            </a>
        </div>

        <section class="mt-8 grid gap-4 md:grid-cols-4">
            @foreach ([
                ['label' => 'Visualizaciones', 'value' => '1.374', 'hint' => '+18% vs semana pasada'],
                ['label' => 'Detalle', 'value' => '432', 'hint' => '31% avanza a ficha'],
                ['label' => 'WhatsApp', 'value' => '37', 'hint' => '5 esta semana'],
                ['label' => 'Reservas', 'value' => '4', 'hint' => '2 por coordinar'],
            ] as $stat)
                <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">{{ $stat['label'] }}</p>
                    <p class="mt-3 text-4xl font-black text-slate-950">{{ $stat['value'] }}</p>
                    <p class="mt-2 text-sm font-bold text-emerald-600">{{ $stat['hint'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="mt-8 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Embudo comercial</p>
                    <h2 class="mt-2 text-3xl font-black">De la visita al contacto.</h2>
                </div>
                <p class="text-sm font-semibold text-slate-500">Demo visual con datos mock.</p>
            </div>
            <div class="mt-6 grid gap-3 md:grid-cols-4">
                @foreach ([
                    ['label' => 'Visualizaciones', 'value' => 1374],
                    ['label' => 'Detalle', 'value' => 432],
                    ['label' => 'WhatsApp', 'value' => 37],
                    ['label' => 'Reserva', 'value' => 4],
                ] as $step)
                    <div class="rounded-lg bg-[#0d1120] p-5 text-white">
                        <p class="text-xs font-black uppercase tracking-[0.18em] text-blue-200">{{ $step['label'] }}</p>
                        <p class="mt-3 text-4xl font-black">{{ $step['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mt-8 grid gap-6 lg:grid-cols-3">
            @foreach ($vehicles as $vehicle)
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="aspect-video bg-slate-100">
                        <img src="{{ asset($vehicle['image']) }}" alt="{{ $vehicle['titulo'] }}" class="h-full w-full object-cover">
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-xl font-black">{{ $vehicle['titulo'] }}</h2>
                                <p class="mt-1 text-sm font-bold text-slate-500">{{ $vehicle['precio'] }}</p>
                            </div>
                            <span class="rounded-md {{ $vehicle['estado'] === 'Activa' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} px-2.5 py-1 text-xs font-black">
                                {{ $vehicle['estado'] }}
                            </span>
                        </div>

                        <div class="mt-5 h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-[#0066ff]" style="width: {{ $vehicle['avance'] }}%"></div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-2 text-sm">
                            <div class="rounded-md bg-slate-50 p-3">
                                <p class="text-slate-500">Visitas</p>
                                <p class="font-black">{{ $vehicle['visitas'] }}</p>
                            </div>
                            <div class="rounded-md bg-slate-50 p-3">
                                <p class="text-slate-500">Consultas</p>
                                <p class="font-black">{{ $vehicle['consultas'] }}</p>
                            </div>
                        </div>

                        <p class="mt-4 rounded-md bg-blue-50 px-3 py-2 text-sm font-black text-[#0066ff]">{{ $vehicle['ranking'] }}</p>
                        <p class="mt-3 text-sm font-bold leading-relaxed text-slate-600">{{ $vehicle['insight'] }}</p>
                    </div>
                </article>
            @endforeach
        </section>
    </main>
</body>
</html>

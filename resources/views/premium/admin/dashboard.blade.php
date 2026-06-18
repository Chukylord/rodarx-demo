<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin premium | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-950">
    <x-rodarx-premium-header active="admin" />

    <main class="mx-auto max-w-7xl px-4 py-10">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Administracion visual</p>
            <h1 class="mt-2 text-4xl font-black md:text-5xl">Lectura rapida para operar el marketplace.</h1>
            <p class="mt-4 max-w-2xl text-lg font-semibold text-slate-600">
                Vista demo para mostrar estados, prioridades y acciones rapidas sin cambiar procesos internos.
            </p>
        </div>

        <section class="mt-8 grid gap-4 md:grid-cols-4">
            @foreach ($stats as $stat)
                <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-400">{{ $stat['label'] }}</p>
                    <p class="mt-3 text-4xl font-black text-slate-950">{{ $stat['value'] }}</p>
                    <p class="mt-2 text-sm font-bold text-[#0066ff]">{{ $stat['trend'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="mt-8 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Publicaciones</p>
                <h2 class="mt-2 text-3xl font-black">Estados y acciones</h2>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach ($publicaciones as $item)
                    <article class="grid gap-4 p-5 md:grid-cols-[1fr_160px_130px_250px] md:items-center">
                        <div>
                            <h3 class="text-lg font-black">{{ $item['vehiculo'] }}</h3>
                            <p class="mt-1 text-sm font-semibold text-slate-500">{{ $item['vendedor'] }} · {{ $item['precio'] }}</p>
                        </div>

                        <span class="inline-flex w-fit items-center rounded-md px-3 py-2 text-sm font-black {{ $item['color'] === 'green' ? 'bg-emerald-50 text-emerald-700' : ($item['color'] === 'amber' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                            {{ $item['estado'] }}
                        </span>

                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-slate-400">Confianza</p>
                            <p class="mt-1 text-xl font-black">{{ $item['score'] }}/100</p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button class="rounded-md border border-slate-200 px-3 py-2 text-sm font-black text-slate-700 transition hover:border-[#0066ff] hover:text-[#0066ff]">Editar</button>
                            <button class="rounded-md border border-slate-200 px-3 py-2 text-sm font-black text-slate-700 transition hover:border-[#0066ff] hover:text-[#0066ff]">Destacar</button>
                            <button class="rounded-md border border-slate-200 px-3 py-2 text-sm font-black text-slate-700 transition hover:border-red-500 hover:text-red-600">Suspender</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>

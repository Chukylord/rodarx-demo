<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi plan | Rodar X</title>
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
                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">Mi panel</a>
                <a href="{{ route('seller.vehicles.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">Cargar vehículo</a>
                <a href="{{ route('seller.plan') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-blue-600">Mi plan</a>
                <a href="{{ route('seller.metrics') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">Métricas</a>
                <a href="{{ route('vehicles.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl hover:bg-white/10">Ver portal</a>
            </nav>

            <div class="mt-auto p-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-3 rounded-2xl hover:bg-white/10 text-sm font-semibold">Cerrar sesión</button>
                </form>
            </div>
        </aside>

        <main class="flex-1">
            <header class="bg-white border-b border-slate-200">
                <div class="px-4 md:px-8 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#0066ff]">Planes comerciales</p>
                        <h2 class="text-2xl md:text-3xl font-extrabold">Planes reales del Excel</h2>
                    </div>

                    <a href="{{ route('seller.vehicles.create') }}"
                       class="px-4 py-3 rounded-xl bg-blue-700 text-white font-bold text-center hover:bg-blue-800 shadow">
                        Cargar vehículo
                    </a>
                </div>
            </header>

            <div class="p-4 md:p-8">
                <section class="mb-8 rounded-3xl bg-[#0d1120] p-6 md:p-8 text-white shadow-xl">
                    <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-center">
                        <div>
                            <span class="inline-flex px-3 py-1 rounded-full bg-white/10 text-blue-100 text-xs font-bold mb-3">
                                Contratación manual
                            </span>
                            <h3 class="text-2xl md:text-4xl font-extrabold">Consultas y activación por WhatsApp</h3>
                            <p class="text-slate-300 mt-3 max-w-3xl">
                                Esta demo mantiene contratación manual por WhatsApp. Los valores están sujetos a confirmación final por Rodar X.
                            </p>
                        </div>
                        <a href="https://wa.me/5493515550000?text=Hola,%20quiero%20consultar%20por%20planes%20de%20Rodar%20X"
                           target="_blank"
                           class="rounded-xl bg-[#0066ff] px-5 py-4 text-center font-bold text-white hover:bg-blue-500">
                            Consultar por WhatsApp
                        </a>
                    </div>
                </section>

                <x-rodarx-plans compact />
            </div>
        </main>
    </div>

</body>
</html>

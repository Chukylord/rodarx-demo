<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Planes premium | Rodar X</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-rodarx-favicon />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7fb] font-sans text-slate-950">
    <x-rodarx-premium-header active="planes" />

    <main>
        <section class="bg-[#0d1120] text-white">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 md:grid-cols-[1fr_360px] md:items-end">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-200">Planes y publicidad</p>
                    <h1 class="mt-3 text-4xl font-black leading-tight md:text-6xl">Opciones claras para vender mas visible.</h1>
                    <p class="mt-4 max-w-2xl text-lg font-semibold text-slate-300">
                        Misma grilla comercial del Excel, presentada con foco en conversion y valor percibido.
                    </p>
                </div>
                <section class="rounded-lg border border-white/10 bg-white p-5 text-slate-950 shadow-2xl shadow-slate-950/20">
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-[#0066ff]">Recomendado</p>
                    <h2 class="mt-2 text-2xl font-black">Agencia Pro + banner</h2>
                    <p class="mt-4 text-4xl font-black">$250.000</p>
                    <p class="mt-2 text-sm font-semibold text-slate-600">100 publicaciones, 15 destacados y banner mensual.</p>
                    <a href="https://wa.me/5493515550000?text=Hola,%20quiero%20consultar%20por%20Agencia%20Pro%20%2B%20banner"
                       target="_blank"
                       class="mt-5 inline-flex w-full justify-center rounded-md bg-[#0066ff] px-4 py-3 text-sm font-black text-white transition hover:bg-blue-500">
                        Consultar por WhatsApp
                    </a>
                </section>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10">
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-5 text-sm font-black text-amber-900">
                Contratacion y activacion manual por WhatsApp, con confirmacion directa del equipo Rodar X.
            </div>

            <x-rodarx-premium-plans class="mt-8" />
        </section>
    </main>
</body>
</html>

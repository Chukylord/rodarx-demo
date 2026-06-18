@props(['compact' => false])

@php
    $groups = [
        'Particular' => [
            ['name' => 'Particular gratis', 'value' => 'Gratis', 'detail' => '1 publicacion · 30 dias · sin tope', 'badge' => 'Inicio simple'],
            ['name' => 'Particular destacado 15 dias', 'value' => '$7.000', 'detail' => '1 publicacion · 1 destacado · 15 dias', 'badge' => 'Mas visibilidad'],
            ['name' => 'Particular mensual hasta USD 15.000', 'value' => '$10.000', 'detail' => '1 publicacion · mensual · hasta USD 15.000', 'badge' => 'Mensual'],
            ['name' => 'Particular mensual hasta USD 20.000', 'value' => '$15.000', 'detail' => '1 publicacion · mensual · hasta USD 20.000', 'badge' => 'Mensual'],
            ['name' => 'Particular mensual sin tope', 'value' => '$20.000', 'detail' => '1 publicacion · mensual · sin tope', 'badge' => 'Recomendado'],
        ],
        'Agencia Basico' => [
            ['name' => 'Agencia Basico', 'value' => '$45.000', 'detail' => '20 publicaciones · mensual · sin tope', 'badge' => 'Ideal agencias'],
            ['name' => 'Agencia Basico + destacados', 'value' => '$65.000', 'detail' => '20 publicaciones · 5 destacados · mensual', 'badge' => 'Mas elegido'],
        ],
        'Agencia Pro' => [
            ['name' => 'Agencia Pro', 'value' => '$150.000', 'detail' => '100 publicaciones · 15 destacados · mensual', 'badge' => 'Alto volumen'],
            ['name' => 'Agencia Pro + banner', 'value' => '$250.000', 'detail' => '100 publicaciones + banner · 15 destacados', 'badge' => 'Mejor visibilidad'],
        ],
        'Agencia Premium' => [
            ['name' => 'Agencia Premium', 'value' => '$250.000', 'detail' => 'Publicaciones sin tope · 20 destacados', 'badge' => 'Sin tope'],
            ['name' => 'Agencia Premium + banner', 'value' => '$350.000', 'detail' => 'Sin tope + banner · 20 destacados', 'badge' => 'Maxima exposicion'],
        ],
        'Banners publicitarios' => [
            ['name' => 'Banner principal', 'value' => '$100.000', 'detail' => '1 banner principal · mensual', 'badge' => 'Portada'],
            ['name' => 'Banner final de pagina', 'value' => '$50.000', 'detail' => '1 banner final · mensual', 'badge' => 'Recordacion'],
        ],
        'Calcomania ID/QR' => [
            ['name' => 'Calcomania ID/QR', 'value' => 'A confirmar', 'detail' => 'ID visible y QR de publicacion', 'badge' => 'Diferencial'],
        ],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'space-y-10']) }}>
    @foreach ($groups as $group => $plans)
        <section>
            <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-black uppercase tracking-[0.22em] text-[#0066ff]">Planes Rodar X</p>
                    <h3 class="mt-1 text-2xl font-black text-slate-950 md:text-3xl">{{ $group }}</h3>
                </div>
                <p class="max-w-md text-sm font-semibold text-slate-500">Contratacion y activacion manual por WhatsApp.</p>
            </div>

            <div class="grid gap-4 {{ $compact ? 'lg:grid-cols-2' : 'md:grid-cols-2 xl:grid-cols-3' }}">
                @foreach ($plans as $plan)
                    @php $featured = in_array($plan['name'], ['Particular mensual sin tope', 'Agencia Pro + banner']); @endphp
                    <article class="relative flex h-full flex-col rounded-lg border {{ $featured ? 'border-[#0066ff] bg-slate-950 text-white shadow-xl shadow-blue-950/20' : 'border-slate-200 bg-white text-slate-950 shadow-sm' }} p-5 transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="flex items-start justify-between gap-3">
                            <h4 class="text-xl font-black leading-tight">{{ $plan['name'] }}</h4>
                            <span class="rounded-md {{ $featured ? 'bg-[#0066ff] text-white' : 'bg-blue-50 text-[#0066ff]' }} px-2.5 py-1 text-[11px] font-black uppercase tracking-[0.12em]">
                                {{ $plan['badge'] }}
                            </span>
                        </div>
                        <p class="mt-5 text-4xl font-black {{ $featured ? 'text-white' : 'text-slate-950' }}">{{ $plan['value'] }}</p>
                        <p class="mt-3 text-sm font-semibold {{ $featured ? 'text-slate-300' : 'text-slate-500' }}">{{ $plan['detail'] }}</p>
                        <a href="https://wa.me/5493515550000?text={{ urlencode('Hola, quiero consultar por ' . $plan['name'] . ' en Rodar X.') }}"
                           target="_blank"
                           class="mt-6 inline-flex items-center justify-center rounded-md {{ $featured ? 'bg-[#0066ff] text-white hover:bg-blue-500' : 'bg-[#0d1120] text-white hover:bg-slate-800' }} px-4 py-3 text-sm font-bold transition">
                            Consultar por WhatsApp
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>

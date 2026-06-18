@props(['compact' => false])

@php
    $groups = [
        'Particular' => [
            ['name' => 'Particular gratis', 'quantity' => '1 publicación', 'value' => 'Gratis', 'featured' => 'No', 'duration' => '30 días', 'category' => 'Sin tope'],
            ['name' => 'Particular destacado 15 días', 'quantity' => '1 publicación', 'value' => '$7.000', 'featured' => '1', 'duration' => '15 días', 'category' => 'Sin tope'],
            ['name' => 'Particular mensual hasta USD 15.000', 'quantity' => '1 publicación', 'value' => '$10.000', 'featured' => '1', 'duration' => 'Mensual', 'category' => 'Hasta USD 15.000'],
            ['name' => 'Particular mensual hasta USD 20.000', 'quantity' => '1 publicación', 'value' => '$15.000', 'featured' => '1', 'duration' => 'Mensual', 'category' => 'Hasta USD 20.000'],
            ['name' => 'Particular mensual sin tope', 'quantity' => '1 publicación', 'value' => '$20.000', 'featured' => '1', 'duration' => 'Mensual', 'category' => 'Sin tope'],
        ],
        'Agencia básico' => [
            ['name' => 'Agencia básico', 'quantity' => '20 publicaciones', 'value' => '$45.000', 'featured' => 'No', 'duration' => 'Mensual', 'category' => 'Sin tope'],
            ['name' => 'Agencia básico + destacados', 'quantity' => '20 publicaciones', 'value' => '$65.000', 'featured' => '5', 'duration' => 'Mensual', 'category' => 'Sin tope'],
        ],
        'Agencia pro' => [
            ['name' => 'Agencia Pro', 'quantity' => '100 publicaciones', 'value' => '$150.000', 'featured' => '15', 'duration' => 'Mensual', 'category' => 'Sin tope'],
            ['name' => 'Agencia Pro + banner', 'quantity' => '100 publicaciones + banner', 'value' => '$250.000', 'featured' => '15', 'duration' => 'Mensual', 'category' => 'Sin tope'],
        ],
        'Agencia premium' => [
            ['name' => 'Agencia Premium', 'quantity' => 'Sin tope', 'value' => '$250.000', 'featured' => '20', 'duration' => 'Mensual', 'category' => 'Sin tope'],
            ['name' => 'Agencia Premium + banner', 'quantity' => 'Sin tope + banner', 'value' => '$350.000', 'featured' => '20', 'duration' => 'Mensual', 'category' => 'Sin tope'],
        ],
        'Promocionar agencia' => [
            ['name' => 'Banner principal', 'quantity' => 'Ubicación: banner principal', 'value' => '$100.000', 'featured' => '1', 'duration' => 'Mensual', 'category' => 'Publicidad'],
            ['name' => 'Banner final de página', 'quantity' => 'Ubicación: banner final de página', 'value' => '$50.000', 'featured' => '1', 'duration' => 'Mensual', 'category' => 'Publicidad'],
        ],
        'Para vehículo' => [
            ['name' => 'Calcomanía ID/QR', 'quantity' => 'Producto/servicio adicional', 'value' => 'A confirmar', 'featured' => 'No', 'duration' => 'A definir', 'category' => 'ID/QR'],
        ],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'space-y-8']) }}>
    @foreach ($groups as $group => $plans)
        <section>
            <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-2xl font-bold text-slate-950">{{ $group }}</h3>
                <span class="w-fit rounded-md bg-blue-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-[#0066ff]">
                    Excel clienta
                </span>
            </div>

            <div class="grid gap-4 {{ $compact ? 'lg:grid-cols-2' : 'md:grid-cols-2 xl:grid-cols-3' }}">
                @foreach ($plans as $plan)
                    <article class="flex h-full flex-col rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-xl font-bold leading-tight text-slate-950">{{ $plan['name'] }}</h4>
                                <p class="mt-1 text-sm text-slate-500">{{ $plan['quantity'] }}</p>
                            </div>
                            @if ($plan['featured'] !== 'No')
                                <span class="rounded-md bg-[#0066ff] px-2.5 py-1 text-xs font-bold text-white">
                                    {{ $plan['featured'] }} destacado{{ $plan['featured'] === '1' ? '' : 's' }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-5 text-3xl font-bold text-[#0066ff]">{{ $plan['value'] }}</p>

                        <dl class="mt-5 grid grid-cols-2 gap-2 text-sm">
                            <div class="rounded-md bg-slate-50 p-3">
                                <dt class="text-slate-500">Duración</dt>
                                <dd class="font-bold text-slate-900">{{ $plan['duration'] }}</dd>
                            </div>
                            <div class="rounded-md bg-slate-50 p-3">
                                <dt class="text-slate-500">Categoría</dt>
                                <dd class="font-bold text-slate-900">{{ $plan['category'] }}</dd>
                            </div>
                        </dl>

                        <a href="https://wa.me/5493515550000?text={{ urlencode('Hola, quiero consultar por ' . $plan['name'] . ' en Rodar X.') }}"
                           target="_blank"
                           class="mt-5 block rounded-md bg-[#0d1120] px-4 py-3 text-center font-bold text-white transition hover:bg-slate-800">
                            Consultar por WhatsApp
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach

    <p class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-900">
        Valores sujetos a confirmación final por Rodar X. La contratación se realiza por WhatsApp y la activación es manual.
    </p>
</div>

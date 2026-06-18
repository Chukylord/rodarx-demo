@props(['vehicle'])

<article {{ $attributes->merge(['class' => 'group overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-slate-900/10']) }}>
    <a href="{{ route('premium.vehicles.show', $vehicle['id']) }}" class="block">
        <div class="relative aspect-video overflow-hidden bg-slate-100">
            <img src="{{ asset($vehicle['imagen']) }}"
                 alt="{{ $vehicle['titulo'] }}"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            <div class="absolute left-3 top-3 flex flex-wrap gap-2">
                @foreach ($vehicle['badges_premium'] as $badge)
                    <span class="rounded-md bg-white/90 px-2.5 py-1 text-[11px] font-black uppercase tracking-[0.14em] text-slate-950 shadow">
                        {{ $badge }}
                    </span>
                @endforeach
            </div>
            <span class="absolute bottom-3 right-3 rounded-md bg-[#0d1120]/90 px-3 py-1.5 text-xs font-bold text-white">
                Confianza {{ $vehicle['score_confianza'] }}/100
            </span>
        </div>
    </a>

    <div class="space-y-4 p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <a href="{{ route('premium.vehicles.show', $vehicle['id']) }}" class="text-xl font-bold leading-tight text-slate-950 hover:text-[#0066ff]">
                    {{ $vehicle['titulo'] }}
                </a>
                <p class="mt-1 text-sm font-semibold text-slate-500">
                    {{ $vehicle['version'] }}
                </p>
            </div>
            <label class="inline-flex cursor-pointer items-center gap-2 rounded-md border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-[#0066ff] hover:text-[#0066ff]">
                <input type="checkbox" class="rounded border-slate-300 text-[#0066ff] focus:ring-[#0066ff]">
                Comparar
            </label>
        </div>

        <div class="grid grid-cols-2 gap-2 text-sm font-semibold text-slate-600">
            <span>{{ $vehicle['anio'] }} · {{ $vehicle['km'] }} km</span>
            <span>{{ $vehicle['transmision'] }} · {{ $vehicle['ciudad'] }}</span>
        </div>

        <div class="flex items-end justify-between gap-4 border-t border-slate-100 pt-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Precio</p>
                <p class="mt-1 text-3xl font-black text-slate-950">{{ $vehicle['precio'] }}</p>
            </div>
            <p class="text-right text-sm font-bold text-amber-600">5/5 · {{ $vehicle['consultas'] }} consultas</p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('premium.vehicles.show', $vehicle['id']) }}"
               class="inline-flex flex-1 items-center justify-center rounded-md bg-[#0d1120] px-4 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
                Ver detalle
            </a>
            <a href="https://wa.me/54{{ $vehicle['telefono'] }}?text={{ urlencode('Hola, quiero consultar por ' . $vehicle['titulo'] . ' publicado en Rodar X.') }}"
               target="_blank"
               class="inline-flex flex-1 items-center justify-center rounded-md border border-[#0066ff] px-4 py-3 text-sm font-bold text-[#0066ff] transition hover:bg-blue-50">
                WhatsApp
            </a>
        </div>
    </div>
</article>

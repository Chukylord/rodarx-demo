@props([
    'eyebrow' => 'Espacio destacado',
    'title' => 'Tu agencia en Rodar X',
    'subtitle' => 'Banner mensual para agencias con mayor visibilidad.',
    'compact' => false,
])

<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-lg border border-white/10 bg-[#0d1120] text-white shadow-xl shadow-slate-950/10']) }}>
    <div class="grid gap-5 p-5 {{ $compact ? '' : 'md:grid-cols-[1fr_auto] md:items-center md:p-7' }}">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-blue-200">{{ $eyebrow }}</p>
            <h3 class="mt-2 text-2xl font-bold leading-tight md:text-3xl">{{ $title }}</h3>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-300">{{ $subtitle }}</p>
        </div>
        <a href="https://wa.me/5493515550000?text=Hola,%20quiero%20consultar%20por%20un%20banner%20en%20Rodar%20X"
           target="_blank"
           class="inline-flex w-fit items-center justify-center rounded-md bg-[#0066ff] px-5 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-blue-500">
            Consultar espacio
        </a>
    </div>
</section>

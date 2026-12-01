@extends('layouts.app')

@php
    $wa = fn (string $text) => 'https://wa.me/5350994365?text=' . rawurlencode($text);

    $pieces = [
        ['name' => 'Tazas', 'body' => 'Para regalar o para la oficina de tu negocio.', 'swatch' => 'bg-te-cyan'],
        ['name' => 'Termos y vasos térmicos', 'body' => 'Tu diseño en el vaso de todos los días.', 'swatch' => 'bg-te-magenta'],
        ['name' => 'Pomos de aluminio', 'body' => 'Para eventos, equipos deportivos y promociones.', 'swatch' => 'bg-te-yellow'],
        ['name' => 'Artículos para tu negocio', 'body' => 'Piezas promocionales con tu logo para clientes y trabajadores.', 'swatch' => 'bg-te-ink'],
    ];

    $steps = [
        ['title' => 'Nos mandas tu diseño', 'body' => 'Una foto, un logo o un texto, por WhatsApp.', 'swatch' => 'bg-te-cyan'],
        ['title' => 'Lo imprimimos', 'body' => 'Con tintas de sublimación sobre papel transfer.', 'swatch' => 'bg-te-magenta'],
        ['title' => 'Lo fijamos con calor', 'body' => 'La plancha pasa la tinta a la pieza y el diseño queda integrado.', 'swatch' => 'bg-te-yellow'],
    ];

    $tips = [
        'Manda la imagen original, no una captura de pantalla: mientras más calidad, mejor queda.',
        'Dinos cuántas piezas necesitas y de qué tipo.',
        'Si es para una fecha especial, avísanos con tiempo.',
    ];
@endphp

@section('content')
<div class="bg-te-ground">
    {{-- Hero --}}
    <section class="bg-te-dark text-te-ground pt-header" aria-labelledby="sublimacion-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-14 pb-24">
            <nav aria-label="Ruta de navegación" class="mb-10 text-sm">
                <ol class="flex flex-wrap items-center gap-2 text-te-dark-muted">
                    <li><a href="{{ url('/') }}" class="font-semibold text-te-green-soft underline-offset-4 hover:underline">Inicio</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-te-ground">Sublimación</li>
                </ol>
            </nav>
            <div class="flex flex-wrap items-center gap-16">
                <div class="flex-[1_1_440px] min-w-0">
                    <h1 id="sublimacion-title" class="font-wide font-extrabold text-[clamp(2.25rem,5.2vw,4.5rem)] leading-[1] tracking-[-0.025em]">Tu logo o tu foto, en tazas, termos y más.</h1>
                    <p class="mt-6 max-w-[32em] text-lg leading-relaxed text-[#B9C0B3]">Personalizamos regalos y artículos promocionales con tu diseño. Para tu negocio, un cumpleaños o una fecha especial.</p>
                    <div class="mt-10 flex flex-wrap gap-3">
                        <a href="{{ $wa('Hola, quiero cotizar una sublimación personalizada.') }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go">
                            <x-icon name="message-circle" class="w-5 h-5" />
                            Cotizar por WhatsApp
                        </a>
                        <a href="#proceso" class="te-btn te-btn-dark">Cómo funciona</a>
                    </div>
                </div>
                <x-print-proof class="flex-[1.3_1_520px] min-w-0" :eager="true"
                               src="/sublimacion-y-personalizados.webp"
                               mobile-src="/sublimacion-y-personalizados-mobile.webp"
                               alt="Taza, vaso térmico, pomo y caja con el logo de Tecnoelectronica" />
            </div>
        </div>
    </section>

    {{-- What we personalise --}}
    <section class="py-[120px]" aria-labelledby="piezas-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12">
            <div class="flex flex-wrap items-end justify-between gap-x-16 gap-y-6 mb-14">
                <h2 id="piezas-title" class="max-w-[12em] font-wide font-extrabold text-[clamp(2rem,4.2vw,3.5rem)] leading-[1.02] tracking-[-0.02em]">Piezas que puedes personalizar.</h2>
                <p class="max-w-[30em] text-lg leading-relaxed text-te-muted">Estas son las que más nos piden. Si tienes otra pieza en mente, pregúntanos.</p>
            </div>
            <ul class="border-t-2 border-te-ink">
                @foreach ($pieces as $piece)
                    <li class="grid grid-cols-[20px_minmax(0,1fr)] md:grid-cols-[20px_minmax(0,1.1fr)_minmax(0,1fr)_auto] items-center gap-x-6 gap-y-2 py-7 border-b border-te-rule">
                        <span class="w-5 h-5 {{ $piece['swatch'] }}" aria-hidden="true"></span>
                        <h3 class="font-wide font-extrabold text-[clamp(1.375rem,2.4vw,1.875rem)] leading-tight">{{ $piece['name'] }}</h3>
                        <p class="col-start-2 md:col-start-auto text-base leading-relaxed text-te-muted">{{ $piece['body'] }}</p>
                        <a href="{{ $wa('Hola, quiero cotizar ' . mb_strtolower($piece['name']) . ' sublimados.') }}" target="_blank" rel="noopener noreferrer"
                           class="col-start-2 md:col-start-auto justify-self-start inline-flex items-center gap-1.5 min-h-[44px] text-base font-semibold text-te-green-ink underline-offset-4 hover:underline">
                            Cotizar
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Process --}}
    <section id="proceso" class="bg-white py-[120px]" aria-labelledby="proceso-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12">
            <h2 id="proceso-title" class="mb-14 font-wide font-extrabold text-[clamp(2rem,4.2vw,3.5rem)] leading-[1.02] tracking-[-0.02em]">Así se hace.</h2>
            <ol class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-12">
                @foreach ($steps as $step)
                    <li class="pt-7 border-t-2 border-te-ink">
                        <div class="flex items-center gap-3">
                            <span class="w-4 h-4 {{ $step['swatch'] }}" aria-hidden="true"></span>
                            <span class="tabular font-wide text-sm font-extrabold text-te-muted">{{ $loop->iteration }} de {{ $loop->count }}</span>
                        </div>
                        <h3 class="mt-4 font-wide text-2xl font-extrabold leading-tight">{{ $step['title'] }}</h3>
                        <p class="mt-2.5 text-base leading-relaxed text-te-muted">{{ $step['body'] }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-20 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.4fr)] gap-10 p-8 md:p-12 bg-te-ground border border-te-line rounded-md">
                <h3 class="font-wide text-[clamp(1.5rem,2.6vw,2rem)] font-extrabold leading-tight">Para que quede bien</h3>
                <ul class="flex flex-col gap-4">
                    @foreach ($tips as $tip)
                        <li class="flex gap-3 text-base leading-relaxed">
                            <x-icon name="check" class="w-5 h-5 mt-0.5 shrink-0 text-te-green-ink" />
                            <span>{{ $tip }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Closing call to action --}}
    <section class="bg-te-dark text-te-ground" aria-labelledby="sublimacion-cta">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 py-20 flex flex-wrap items-center justify-between gap-10">
            <div class="max-w-[640px]">
                <h2 id="sublimacion-cta" class="font-wide font-extrabold text-[clamp(1.75rem,3.4vw,2.75rem)] leading-tight">¿Tienes una idea? Cuéntanosla.</h2>
                <p class="mt-4 text-base leading-relaxed text-te-dark-muted">Escríbenos por WhatsApp o pásate por el taller en Calle Cuba No. 367, Santa Clara.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ $wa('Hola, quiero cotizar una sublimación personalizada.') }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go">
                    <x-icon name="message-circle" class="w-5 h-5" />
                    Cotizar por WhatsApp
                </a>
                <a href="{{ url('/') }}#visitanos" class="te-btn te-btn-dark">Cómo llegar</a>
            </div>
        </div>
    </section>
</div>
@endsection

@extends('layouts.app')

@php
    $wa = fn (string $text) => 'https://wa.me/5350994365?text=' . rawurlencode($text);

    // Repair ticket options. Symptom labels are the customer's words; `text` completes the WhatsApp sentence.
    $devices = [
        ['id' => 'phone', 'label' => 'Teléfono', 'phrase' => 'mi teléfono', 'symptoms' => [
            ['label' => 'Pantalla rota', 'text' => 'tiene la pantalla rota'],
            ['label' => 'No carga', 'text' => 'no carga'],
            ['label' => 'La batería dura poco', 'text' => 'la batería le dura poco'],
            ['label' => 'Se mojó', 'text' => 'se mojó'],
            ['label' => 'No enciende', 'text' => 'no enciende'],
        ]],
        ['id' => 'laptop', 'label' => 'Laptop o PC', 'phrase' => 'mi laptop o PC', 'symptoms' => [
            ['label' => 'No enciende', 'text' => 'no enciende'],
            ['label' => 'Se calienta mucho', 'text' => 'se calienta mucho'],
            ['label' => 'Está muy lenta', 'text' => 'está muy lenta'],
            ['label' => 'Falla el teclado', 'text' => 'le falla el teclado'],
            ['label' => 'Pantalla dañada', 'text' => 'tiene la pantalla dañada'],
        ]],
        ['id' => 'tv', 'label' => 'Televisor', 'phrase' => 'mi televisor', 'symptoms' => [
            ['label' => 'No enciende', 'text' => 'no enciende'],
            ['label' => 'Enciende sin imagen', 'text' => 'enciende pero no da imagen'],
            ['label' => 'No tiene sonido', 'text' => 'no tiene sonido'],
            ['label' => 'Líneas en la pantalla', 'text' => 'tiene líneas en la pantalla'],
        ]],
        ['id' => 'other', 'label' => 'Otro equipo', 'phrase' => 'un equipo', 'symptoms' => [
            ['label' => 'No enciende', 'text' => 'no enciende'],
            ['label' => 'Falla a ratos', 'text' => 'falla a ratos'],
            ['label' => 'Hace un ruido extraño', 'text' => 'hace un ruido extraño'],
            ['label' => 'Otra falla', 'text' => 'tiene otra falla que les explico'],
        ]],
    ];
    $defaultMessage = 'Hola, quiero reparar ' . $devices[0]['phrase'] . ': ' . $devices[0]['symptoms'][0]['text'] . '.';

    $steps = [
        ['Lo traes', 'Vienes al taller con tu equipo y anotamos la falla que nos cuentas.'],
        ['Lo revisamos', 'Hacemos el diagnóstico para encontrar qué tiene de verdad.'],
        ['Te damos el precio', 'Te explicamos la falla y el costo. Sin tu visto bueno, no reparamos.'],
        ['Lo reparamos', 'Hacemos la reparación y probamos que todo funcione bien.'],
        ['Te lo llevas', 'Recoges tu equipo con la garantía de la reparación.'],
    ];

    $arrow = '<svg class="te-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path d="M4 12h15M13 5l7 7-7 7"/></svg>';
@endphp

@section('content')
<div class="te-has-intro bg-te-ground" data-te-home>
    {{-- The logo reveal plays when someone arrives from outside the site or reloads the page.
         Coming back from another page of the site (a link or the back button) skips it.
         Runs before the overlay paints; prefers-reduced-motion skips it in CSS. --}}
    <script>
        try {
            var teNav = performance.getEntriesByType('navigation')[0];
            var teType = teNav ? teNav.type : 'navigate';
            var teInternal = document.referrer !== '' && new URL(document.referrer).origin === location.origin;
            if (teType === 'back_forward' || (teType === 'navigate' && teInternal)) {
                document.documentElement.classList.add('te-intro-skip');
            }
        } catch (e) {}
    </script>

    <div aria-hidden="true">
        <div class="te-intro-edge"></div>
        <div class="te-intro">
            <x-logo-mark variant="flat" class="te-mark--hero w-[200px] h-auto" />
            <div class="flex flex-col items-center gap-3">
                <span class="te-intro-word font-wide text-[clamp(16px,4.6vw,24px)] font-extrabold tracking-[0.18em] text-te-ground whitespace-nowrap">TECNOELECTRONICA</span>
                <span class="te-intro-sub text-xs font-semibold tracking-[0.32em] text-te-green-soft">SURL · SANTA CLARA</span>
            </div>
        </div>
    </div>

    {{-- Hero --}}
    <section class="te-mat pt-header" aria-labelledby="hero-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12">
            <div class="flex flex-wrap items-center gap-14 pt-12 pb-[88px]">
                <div class="flex-[1_1_540px] min-w-0">
                    <h1 id="hero-title" class="te-rise te-rise-1 font-wide font-extrabold text-[clamp(2.5rem,6.4vw,5.5rem)] leading-[0.98] tracking-[-0.025em]">
                        <a href="#reparaciones" class="te-verb">Reparamos.{!! $arrow !!}</a>
                        <a href="{{ route('store.index') }}" class="te-verb">Vendemos.{!! $arrow !!}</a>
                        <a href="{{ route('sublimation') }}" class="te-verb">Sublimamos.{!! $arrow !!}</a>
                    </h1>
                    <p class="te-rise te-rise-2 mt-[30px] max-w-[34em] text-[19px] leading-relaxed text-te-muted">Taller de reparación de equipos electrónicos, tienda de electrodomésticos y energía solar, y sublimación personalizada. Estamos en Santa Clara y llevamos tu pedido a domicilio.</p>
                    <div class="te-rise te-rise-3 mt-9 flex flex-wrap gap-3">
                        <a href="#orden" class="te-btn te-btn-go">Solicitar reparación</a>
                        <a href="{{ route('store.index') }}" class="te-btn te-btn-line">Ver la tienda</a>
                    </div>
                    <ul class="te-rise te-rise-4 mt-10 flex flex-wrap gap-x-7 gap-y-3 text-[15px] font-medium">
                        <li class="flex items-center gap-2"><x-icon name="shield-check" class="w-5 h-5 text-te-green-ink" />Reparación con garantía</li>
                        <li class="flex items-center gap-2"><x-icon name="truck" class="w-5 h-5 text-te-green-ink" />Entrega a domicilio</li>
                        <li class="flex items-center gap-2"><x-icon name="map-pin" class="w-5 h-5 text-te-green-ink" />Calle Cuba 367, Santa Clara</li>
                    </ul>
                </div>

                {{-- Repair ticket: pick the device and the symptom, WhatsApp opens with the sentence ready. --}}
                <div id="orden" class="te-drop flex-[1_1_380px] min-w-0 lg:max-w-[480px]" x-data="repairTicket(@js($devices))">
                    <div class="relative -rotate-1 bg-white border border-te-line rounded-md shadow-[0_34px_60px_-34px_rgba(20,22,19,0.45),0_2px_6px_rgba(20,22,19,0.08)]">
                        <div class="px-6 pt-[22px] pb-6">
                            <div class="flex items-center justify-between gap-3 pb-4 border-b border-dashed border-te-rule">
                                <div class="flex items-center gap-2.5">
                                    <x-logo-mark :size="21" variant="flat" />
                                    <h2 class="font-wide text-[13px] font-extrabold tracking-[0.08em] uppercase">Orden de servicio</h2>
                                </div>
                                <span class="hidden sm:inline text-[13px] text-te-muted">Taller · Santa Clara</span>
                            </div>

                            <fieldset class="mt-5 min-w-0">
                                <legend class="mb-2.5 text-sm font-bold">¿Qué equipo es?</legend>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($devices as $device)
                                        <button type="button" class="te-chip"
                                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                                :aria-pressed="(deviceId === '{{ $device['id'] }}').toString()"
                                                @click="pickDevice('{{ $device['id'] }}')">{{ $device['label'] }}</button>
                                    @endforeach
                                </div>
                            </fieldset>

                            <fieldset class="mt-[22px] min-w-0">
                                <legend class="mb-2.5 text-sm font-bold">¿Qué le pasa?</legend>
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="(symptom, index) in symptoms" :key="deviceId + '-' + index">
                                        <button type="button" class="te-chip te-chip-soft"
                                                :aria-pressed="(index === symptomIndex).toString()"
                                                @click="symptomIndex = index"
                                                x-text="symptom.label"></button>
                                    </template>
                                </div>
                            </fieldset>

                            <div class="mt-[22px]">
                                <p class="mb-2 text-sm font-bold">Tu mensaje</p>
                                <p aria-live="polite" x-text="message" class="px-4 py-3.5 bg-te-ground border border-[#E1E4DB] rounded text-base leading-normal">{{ $defaultMessage }}</p>
                            </div>
                        </div>

                        <div aria-hidden="true" class="relative h-0 mx-[18px] border-t-2 border-dashed border-te-rule">
                            <span class="absolute -left-[30px] -top-3 w-[22px] h-[22px] rounded-full bg-te-ground border border-te-line"></span>
                            <span class="absolute -right-[30px] -top-3 w-[22px] h-[22px] rounded-full bg-te-ground border border-te-line"></span>
                        </div>

                        <div class="px-6 pt-5 pb-6">
                            <a href="{{ $wa($defaultMessage) }}" :href="url" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go w-full">
                                <x-icon name="message-circle" class="w-5 h-5" />
                                Enviar por WhatsApp
                            </a>
                            <p class="mt-3 text-[13px] leading-snug text-te-muted text-center">Se abre WhatsApp con tu mensaje listo para enviar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="te-ruler" aria-hidden="true"></div>
    </section>

    {{-- Repairs --}}
    <section id="reparaciones" class="bg-white py-[120px]" aria-labelledby="reparaciones-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12">
            <div class="flex flex-wrap items-end justify-between gap-x-16 gap-y-6 mb-[72px]">
                <h2 id="reparaciones-title" class="max-w-[12em] font-wide font-extrabold text-[clamp(2rem,4.2vw,3.5rem)] leading-[1.02] tracking-[-0.02em]">Tu equipo, de vuelta funcionando.</h2>
                <p class="max-w-[30em] text-lg leading-relaxed text-te-muted">Reparamos teléfonos, laptops, televisores y otros equipos electrónicos. Antes de tocar nada, te decimos qué tiene y cuánto cuesta.</p>
            </div>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-x-7 gap-y-11">
                @foreach ($steps as [$title, $body])
                    <li class="relative pt-[26px] border-t-2 border-te-ink">
                        <span class="te-glyph absolute -top-[7px] left-0 bg-te-green" aria-hidden="true"></span>
                        <h3 class="font-wide text-[22px] font-extrabold leading-tight"><span class="tabular text-te-green-ink mr-[.35em]">{{ $loop->iteration }}</span>{{ $title }}</h3>
                        <p class="mt-2.5 text-base leading-relaxed text-te-muted">{{ $body }}</p>
                    </li>
                @endforeach
            </ol>
            <div class="mt-16 flex flex-wrap gap-3">
                <a href="#orden" class="te-btn te-btn-go">Pedir diagnóstico</a>
                <a href="#visitanos" class="te-btn te-btn-line">Cómo llegar al taller</a>
            </div>
        </div>
    </section>

    {{-- Store doorway: the catalog itself lives on /tienda --}}
    <section class="py-[120px]" aria-labelledby="tienda-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12">
            <div class="flex flex-wrap items-end justify-between gap-x-16 gap-y-6 mb-12">
                <div class="max-w-[640px]">
                    <h2 id="tienda-title" class="font-wide font-extrabold text-[clamp(2rem,4.2vw,3.5rem)] leading-[1.02] tracking-[-0.02em]">Equipos nuevos, con entrega a domicilio.</h2>
                    <p class="mt-5 max-w-[34em] text-lg leading-relaxed text-te-muted">Electrodomésticos, línea blanca y energía solar. Mira precios en la tienda en línea o pregúntanos por WhatsApp.</p>
                </div>
                <a href="{{ route('store.index') }}" class="te-btn te-btn-line">
                    Entrar a la tienda
                    <x-icon name="arrow-right" class="w-[18px] h-[18px]" />
                </a>
            </div>

            <div class="flex flex-wrap gap-5">
                <article class="relative flex-[1.7_1_560px] min-w-0 flex flex-col-reverse sm:block sm:min-h-[580px] rounded-md overflow-hidden bg-[#1A2131]">
                    <div class="relative z-10 p-7 sm:p-11 max-w-[440px]">
                        <h3 class="font-wide font-extrabold text-[clamp(1.75rem,2.6vw,2.25rem)] leading-[1.05] tracking-[-0.015em] text-white">Electrodomésticos y línea blanca</h3>
                        <p class="mt-3.5 mb-7 text-[17px] leading-relaxed text-[#C9D0DD]">Para la cocina, la lavandería y todo el hogar. Pregunta por modelos y precios.</p>
                        <a href="{{ route('store.index') }}" class="te-btn te-btn-go">Ver productos</a>
                    </div>
                    <picture>
                        <source media="(max-width: 640px)" srcset="/linea-blanca-y-electrodomesticos-mobile.webp">
                        <img src="/linea-blanca-y-electrodomesticos.webp" alt="Refrigerador, lavadora, horno, microondas y aspiradora" loading="lazy" class="sm:absolute sm:inset-0 w-full h-60 sm:h-full object-cover object-[72%_60%]">
                    </picture>
                </article>
                <div class="flex-[1_1_340px] min-w-0 flex flex-col gap-5">
                    <a href="{{ route('store.index') }}" class="group flex flex-col flex-1 bg-white border border-te-line rounded-md overflow-hidden no-underline text-te-ink hover:border-te-ink transition-colors">
                        <img src="/energia-solar-y-renovable-mobile.webp" alt="Paneles solares" loading="lazy" class="w-full h-[196px] object-cover">
                        <div class="px-6 pt-[22px] pb-[26px]">
                            <h3 class="font-wide text-[22px] font-extrabold leading-tight">Energía solar</h3>
                            <p class="mt-2 text-base leading-relaxed text-te-muted">Paneles solares, inversores y baterías para reducir tus costos eléctricos.</p>
                        </div>
                    </a>
                    <a href="{{ url('/servicio-domicilio') }}" class="group flex flex-col flex-1 bg-white border border-te-line rounded-md overflow-hidden no-underline text-te-ink hover:border-te-ink transition-colors">
                        <img src="/domicilio.webp" alt="Entrega de un pedido a domicilio" loading="lazy" class="w-full h-[196px] object-cover">
                        <div class="px-6 pt-[22px] pb-[26px]">
                            <h3 class="font-wide text-[22px] font-extrabold leading-tight">Entrega a domicilio</h3>
                            <p class="mt-2 text-base leading-relaxed text-te-muted">Compras en la tienda y te lo llevamos a casa en Santa Clara.</p>
                        </div>
                    </a>
                </div>
            </div>

            @if ($featuredProducts->isNotEmpty())
                <div class="mt-20">
                    <div class="flex flex-wrap items-baseline justify-between gap-4 mb-6">
                        <h3 class="font-wide text-2xl font-extrabold">Lo más pedido</h3>
                        <a href="{{ route('store.index') }}" class="text-base font-semibold text-te-green-ink underline underline-offset-4">Ver todos los productos</a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($featuredProducts as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Sublimation doorway: the full page lives on /sublimacion --}}
    <section class="bg-te-dark text-te-ground py-[120px]" aria-labelledby="sublimacion-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12">
            <div class="flex flex-wrap items-center gap-16">
                <div class="flex-[1_1_420px] min-w-0">
                    <h2 id="sublimacion-title" class="font-wide font-extrabold text-[clamp(2rem,4.2vw,3.5rem)] leading-[1.02] tracking-[-0.02em]">Tu logo o tu foto, en tazas, termos y más.</h2>
                    <p class="mt-5 max-w-[32em] text-lg leading-relaxed text-[#B9C0B3]">Personalizamos regalos y artículos promocionales con tu diseño. Para tu negocio, un cumpleaños o una fecha especial.</p>
                    <div class="mt-10 flex flex-wrap gap-3">
                        <a href="{{ route('sublimation') }}" class="te-btn te-btn-go">Ver sublimación</a>
                        <a href="{{ $wa('Hola, quiero cotizar una sublimación personalizada.') }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-dark">
                            <x-icon name="message-circle" class="w-5 h-5" />
                            Cotizar por WhatsApp
                        </a>
                    </div>
                </div>
                <x-print-proof class="flex-[1.3_1_520px] min-w-0"
                               src="/sublimacion-y-personalizados.webp"
                               mobile-src="/sublimacion-y-personalizados-mobile.webp"
                               alt="Taza, vaso térmico, pomo y caja con el logo de Tecnoelectronica" />
            </div>
        </div>
    </section>

    {{-- Visit --}}
    <section id="visitanos" class="py-[120px]" aria-labelledby="visitanos-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12">
            <div class="flex flex-wrap items-stretch gap-14">
                <div class="flex-[1_1_420px] min-w-0">
                    <h2 id="visitanos-title" class="font-wide font-extrabold text-[clamp(2rem,4.2vw,3.5rem)] leading-[1.02] tracking-[-0.02em]">Pásate por el taller.</h2>
                    <p class="mt-5 mb-10 max-w-[32em] text-lg leading-relaxed text-te-muted">Trae tu equipo, mira la tienda o encarga tu sublimación. También te atendemos por WhatsApp.</p>
                    <dl class="grid grid-cols-[7.5rem_minmax(0,1fr)] border-t border-te-rule mb-10">
                        <dt class="py-[18px] border-b border-te-rule text-sm font-bold">Dirección</dt>
                        <dd class="py-[18px] border-b border-te-rule text-base leading-normal">Calle Cuba No. 367, Sur, entre Carretera Central y Serafín Sánchez. Santa Clara, Villa Clara.</dd>
                        <dt class="py-[18px] border-b border-te-rule text-sm font-bold">WhatsApp</dt>
                        <dd class="py-[18px] border-b border-te-rule text-base flex flex-wrap gap-x-5 gap-y-1 tabular">
                            <a href="https://wa.me/5350994365" target="_blank" rel="noopener noreferrer" class="font-semibold text-te-green-ink underline-offset-4 hover:underline">+53 5099 4365</a>
                            <a href="https://wa.me/5350927120" target="_blank" rel="noopener noreferrer" class="font-semibold text-te-green-ink underline-offset-4 hover:underline">+53 5092 7120</a>
                        </dd>
                    </dl>
                    <a href="{{ $wa('Hola, Tecnoelectronica. Tengo una consulta.') }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go">
                        <x-icon name="message-circle" class="w-5 h-5" />
                        Escribir por WhatsApp
                    </a>
                </div>

                {{-- Cuban addresses read "between X and Y": draw exactly that. Orientation is unknown, so it says it is not to scale. --}}
                <div class="relative flex-[1_1_460px] min-w-0 min-h-[460px] bg-white border border-te-line rounded-md overflow-hidden" role="img" aria-label="Esquema de ubicación: el taller está en Calle Cuba, entre Carretera Central y Serafín Sánchez">
                    <div class="absolute inset-x-0 top-[76px] h-16 bg-[#E6E9E1]"></div>
                    <div class="absolute inset-x-0 bottom-[84px] h-14 bg-[#E6E9E1]"></div>
                    <div class="absolute inset-y-0 left-1/2 w-16 -ml-8 bg-[#E6E9E1]"></div>
                    <span class="absolute right-4 top-[100px] text-[11px] sm:text-xs font-bold tracking-[0.08em] sm:tracking-[0.12em] text-te-muted">CARRETERA CENTRAL</span>
                    <span class="absolute right-4 bottom-[104px] text-[11px] sm:text-xs font-bold tracking-[0.08em] sm:tracking-[0.12em] text-te-muted">SERAFÍN SÁNCHEZ</span>
                    <span class="absolute left-1/2 top-[18px] -ml-[7px] [writing-mode:vertical-rl] text-xs font-bold tracking-[0.14em] text-te-muted">CALLE CUBA</span>
                    <div class="absolute left-1/2 top-[206px] -ml-6 w-12 h-12 grid place-items-center rounded bg-te-dark shadow-[0_10px_24px_-10px_rgba(20,22,19,0.6)]">
                        <x-logo-mark :size="26" variant="flat" />
                    </div>
                    <div class="absolute left-[calc(50%+36px)] top-[204px] max-w-[calc(50%-52px)] px-3.5 py-2.5 bg-white border border-te-rule rounded">
                        <p class="sm:font-wide text-[13px] sm:text-sm font-extrabold leading-tight [overflow-wrap:anywhere]">Tecnoelectronica</p>
                        <p class="mt-1 text-[13px] text-te-muted tabular">Calle Cuba No. 367</p>
                    </div>
                    <span class="absolute left-5 bottom-5 text-xs text-te-muted">Esquema de ubicación, no a escala</span>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function repairTicket(devices) {
        return {
            devices: devices,
            deviceId: devices[0].id,
            symptomIndex: 0,
            get device() {
                return this.devices.find((d) => d.id === this.deviceId) || this.devices[0];
            },
            get symptoms() {
                return this.device.symptoms;
            },
            get message() {
                const symptom = this.symptoms[this.symptomIndex] || this.symptoms[0];
                return 'Hola, quiero reparar ' + this.device.phrase + ': ' + symptom.text + '.';
            },
            get url() {
                return 'https://wa.me/5350994365?text=' + encodeURIComponent(this.message);
            },
            pickDevice(id) {
                this.deviceId = id;
                this.symptomIndex = 0;
            },
        };
    }

    // "Solicitar reparación" / "Pedir diagnóstico": on desktop the ticket is already on screen, so a plain #orden jump
    // looks like nothing happened. Bring it into view, move focus to its first choice and pulse its outline.
    function focusRepairTicket(event) {
        const link = event.target.closest('a[href="#orden"]');
        const ticket = document.getElementById('orden');
        if (!link || !ticket) return;
        event.preventDefault();

        // Focus and URL first: doing either after a smooth scroll has started cancels the scroll in Chrome.
        const firstChoice = ticket.querySelector('button[aria-pressed="true"]') || ticket.querySelector('button');
        if (firstChoice) firstChoice.focus({ preventScroll: true });
        history.replaceState(null, '', '#orden');

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const rect = ticket.getBoundingClientRect();
        const headerHeight = document.querySelector('header')?.offsetHeight || 0;
        const fullyVisible = rect.top >= headerHeight && rect.bottom <= window.innerHeight;
        if (!fullyVisible) {
            // block 'start' honours html's scroll-padding-top, so the ticket lands below the fixed header.
            ticket.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            // Some embedded browsers ignore smooth scrolling; if the ticket is still off screen, jump.
            setTimeout(() => {
                const top = ticket.getBoundingClientRect().top;
                if (top < 0 || top > window.innerHeight) ticket.scrollIntoView({ block: 'start' });
            }, 1200);
        }

        const card = ticket.firstElementChild;
        if (!reduceMotion && card && card.animate) {
            const base = '0 34px 60px -34px rgba(20,22,19,0.45), 0 2px 6px rgba(20,22,19,0.08)';
            card.animate([
                { boxShadow: '0 0 0 0 rgba(70,160,64,0.6), ' + base },
                { boxShadow: '0 0 0 16px rgba(70,160,64,0), ' + base },
            ], { duration: 900, easing: 'cubic-bezier(.16,1,.3,1)', iterations: 2 });
        }
    }
    document.addEventListener('click', focusRepairTicket);
</script>
@endpush

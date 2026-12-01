@props([
    'title' => 'Electrodomésticos, energía solar y reparación de equipos',
    'subtitle' => 'Compra en nuestra tienda o trae tu equipo al taller. Estamos en Santa Clara y llevamos tu pedido a domicilio.',
    'storeText' => 'Ver la tienda',
    'storeUrl' => null,
    'repairText' => 'Reparar por WhatsApp',
    'whatsappUrl' => 'https://wa.me/5350994365?text=Hola%2C%20quiero%20solicitar%20una%20reparaci%C3%B3n',
])

@php
    $storeUrl = $storeUrl ?: route('store.index');
    $benefits = [
        ['shopping-bag', 'Compra en línea'],
        ['wrench', 'Reparación con garantía'],
        ['truck', 'Entrega a domicilio'],
        ['printer', 'Sublimación personalizada'],
    ];
@endphp

{{-- The logo reveal plays once per browser session; later visits show the mark at rest. --}}
<script>
    (function () {
        var root = document.documentElement;

        try {
            if (window.sessionStorage.getItem('te-reveal-seen')) {
                root.classList.add('te-reveal-done');
                return;
            }
            window.sessionStorage.setItem('te-reveal-seen', '1');
        } catch (error) {
            // Storage unavailable: the reveal plays on every visit.
        }

        // Once it has played, switch it off so crossing the 960px breakpoint
        // (rotating a tablet, resizing a window) does not start it on the other mark.
        function finish(event) {
            if (event.animationName === 'te-mark-spark' || event.animationName === 'te-mark-fade') {
                root.classList.add('te-reveal-done');
                document.removeEventListener('animationend', finish);
            }
        }

        document.addEventListener('animationend', finish);
    })();
</script>

<style>
    .tecno-hero {
        --hero-ink: #0D1117;
        --hero-green: #46A040; /* logo green; ink text on it is 5.7:1 */
        --hero-green-hover: #5DBB55;
        --hero-ease: cubic-bezier(0.16, 1, 0.3, 1);
        --hero-cut: 60px; /* action bar height; its 45-degree seam runs this far horizontally */
        --hero-cut-gap: calc(var(--hero-cut) * 0.375); /* seam width in the logo's proportion (36 of 96 units) */
        position: relative;
        overflow: hidden;
        color: #ffffff;
        background: var(--hero-ink);
        padding-top: clamp(120px, 11vw, 152px);
        padding-bottom: clamp(40px, 5vw, 64px);
    }

    .tecno-hero ::selection {
        background: var(--hero-green);
        color: var(--hero-ink);
    }

    /* Same grid as the header and the rest of the page: 1600px max, 16px / 32px gutters. */
    .tecno-hero__inner {
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 16px;
        display: flex;
        flex-direction: column;
        gap: clamp(40px, 5vw, 56px);
    }

    @media (min-width: 768px) {
        .tecno-hero__inner {
            padding: 0 32px;
        }
    }

    .tecno-hero__top {
        display: grid;
        gap: 40px;
    }

    .tecno-hero__visual {
        display: none;
    }

    .tecno-hero__title {
        max-width: 12em; /* keeps "energía solar" on one line: three phrase-shaped lines on desktop */
        margin: 0 0 20px;
        font-family: 'Space Grotesk', 'Figtree', system-ui, sans-serif;
        font-size: clamp(2rem, 1.2rem + 3.6vw, 3.75rem);
        font-weight: 700;
        line-height: 1.04;
        letter-spacing: -0.035em;
        text-wrap: balance;
        overflow-wrap: break-word;
    }

    .tecno-hero__subtitle {
        margin: 0 0 36px;
        max-width: 46ch;
        color: rgba(255, 255, 255, 0.78);
        font-size: clamp(1.05rem, 1rem + 0.3vw, 1.2rem);
        line-height: 1.6;
        text-wrap: pretty;
    }

    .tecno-hero__actions {
        display: grid;
        gap: 10px;
        max-width: 600px;
    }

    .tecno-hero__cta {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 56px;
        padding: 14px 20px;
        border-radius: 3px;
        background: var(--hero-green);
        color: var(--hero-ink);
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
        text-decoration: none;
        transition: background-color 180ms var(--hero-ease);
    }

    .tecno-hero__cta:hover {
        background: var(--hero-green-hover);
    }

    .tecno-hero__cta:focus-visible {
        background: #ffffff;
        outline: 3px solid var(--hero-ink);
        outline-offset: -6px;
        text-decoration: underline;
        text-decoration-thickness: 2px;
        text-underline-offset: 4px;
    }

    .tecno-hero__cta-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .tecno-hero__benefits {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 24px;
        margin: 0;
        padding: 24px 0 0;
        list-style: none;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    .tecno-hero__benefit {
        display: flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, 0.86);
        font-size: 0.95rem;
        font-weight: 500;
    }

    .tecno-hero__benefit-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        color: var(--hero-green);
    }

    @media (max-width: 480px) {
        .tecno-hero__benefits {
            grid-template-columns: 1fr;
        }
    }

    /* From 600px the two actions read like the logo's top stroke: one bar split by its 45-degree cut. */
    @media (min-width: 600px) {
        .tecno-hero__actions {
            display: flex;
            gap: 0;
        }

        .tecno-hero__cta {
            flex: 1 1 0;
            min-width: 0;
            height: var(--hero-cut);
            min-height: 0;
            padding-top: 0;
            padding-bottom: 0;
            border-radius: 0;
            white-space: nowrap;
        }

        .tecno-hero__cta--store {
            padding-right: calc(var(--hero-cut) / 2 + 16px);
            clip-path: polygon(0 0, 100% 0, calc(100% - var(--hero-cut)) 100%, 0 100%);
        }

        .tecno-hero__cta--repair {
            margin-left: calc(var(--hero-cut-gap) - var(--hero-cut));
            padding-left: calc(var(--hero-cut) / 2 + 16px);
            clip-path: polygon(var(--hero-cut) 0, 100% 0, 100% 100%, 0 100%);
        }
    }

    @media (min-width: 960px) {
        /* The mark fills its column (3/8 of the row) up to 440px. The action bar takes the height of
           the mark's strokes (96 of 576 units) and the columns align to the bottom, so the bar runs
           on the same line as the E's bottom arm. */
        .tecno-hero {
            --hero-mark-width: min(440px, calc((min(100vw, 1600px) - 128px) * 0.375));
            --hero-cut: calc(var(--hero-mark-width) / 6);
        }

        .tecno-hero__top {
            grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.75fr);
            align-items: end;
            gap: 64px;
        }

        .tecno-hero__visual {
            display: flex;
            justify-content: flex-end;
        }

        .te-mark--hero {
            width: var(--hero-mark-width);
            height: auto;
            overflow: visible;
        }

        .tecno-hero__benefits {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    /* Logo reveal: the T and the E slide along the cut in opposite directions and lock,
       then a light runs down the cut. Desktop animates the hero mark; smaller screens hide
       that mark, so the header mark carries the same moment there. */
    .te-mark__spark {
        fill: none;
        stroke: #DDF7D9;
        stroke-linecap: round;
        stroke-dasharray: 1;
        stroke-dashoffset: 1;
        opacity: 0;
    }

    .te-mark--hero .te-mark__spark {
        stroke-width: 4;
    }

    /* Opacity arrives fast and on its own curve, so most of the slide happens in plain sight. */
    @keyframes te-mark-appear {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes te-mark-t {
        from {
            transform: translate(150px, -150px);
        }

        to {
            transform: none;
        }
    }

    @keyframes te-mark-e {
        from {
            transform: translate(-150px, 150px);
        }

        to {
            transform: none;
        }
    }

    @keyframes te-mark-spark {
        0% {
            opacity: 1;
            stroke-dashoffset: 1;
        }

        55% {
            opacity: 1;
            stroke-dashoffset: 0;
        }

        100% {
            opacity: 0;
            stroke-dashoffset: 0;
        }
    }

    @keyframes te-mark-fade {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        html:not(.te-reveal-done) .te-mark--hero .te-mark__t {
            animation: te-mark-appear 180ms ease-out both, te-mark-t 700ms cubic-bezier(0.25, 1, 0.5, 1) both;
        }

        html:not(.te-reveal-done) .te-mark--hero .te-mark__e {
            animation: te-mark-appear 180ms ease-out 60ms both, te-mark-e 700ms cubic-bezier(0.25, 1, 0.5, 1) 60ms both;
        }

        html:not(.te-reveal-done) .te-mark--hero .te-mark__spark {
            animation: te-mark-spark 640ms cubic-bezier(0.33, 1, 0.68, 1) 420ms both;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        html:not(.te-reveal-done) .te-mark--hero {
            animation: te-mark-fade 400ms ease-out both;
        }
    }

    @media (max-width: 959px) and (prefers-reduced-motion: no-preference) {
        .te-mark--header {
            overflow: visible;
        }

        html:not(.te-reveal-done) .te-mark--header .te-mark__t {
            animation: te-mark-appear 180ms ease-out both, te-mark-t 700ms cubic-bezier(0.25, 1, 0.5, 1) both;
        }

        html:not(.te-reveal-done) .te-mark--header .te-mark__e {
            animation: te-mark-appear 180ms ease-out 60ms both, te-mark-e 700ms cubic-bezier(0.25, 1, 0.5, 1) 60ms both;
        }

        html:not(.te-reveal-done) .te-mark--header .te-mark__spark {
            stroke-width: 18;
            animation: te-mark-spark 640ms cubic-bezier(0.33, 1, 0.68, 1) 420ms both;
        }
    }

    @media (max-width: 959px) and (prefers-reduced-motion: reduce) {
        html:not(.te-reveal-done) .te-mark--header {
            animation: te-mark-fade 400ms ease-out both;
        }
    }
</style>

<section class="tecno-hero" aria-labelledby="tecno-hero-title">
    <div class="tecno-hero__inner">
        <div class="tecno-hero__top">
            <div class="tecno-hero__content">
                <h1 id="tecno-hero-title" class="tecno-hero__title">{{ $title }}</h1>

                <p class="tecno-hero__subtitle">{{ $subtitle }}</p>

                <div class="tecno-hero__actions">
                    <a class="tecno-hero__cta tecno-hero__cta--store" href="{{ $storeUrl }}">
                        <x-icon name="shopping-bag" class="tecno-hero__cta-icon" />
                        {{ $storeText }}
                    </a>
                    <a class="tecno-hero__cta tecno-hero__cta--repair" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                        <x-icon name="message-circle" class="tecno-hero__cta-icon" />
                        {{ $repairText }}
                    </a>
                </div>
            </div>

            <div class="tecno-hero__visual" aria-hidden="true">
                <x-logo-mark variant="flat" class="te-mark--hero" />
            </div>
        </div>

        <ul class="tecno-hero__benefits">
            @foreach ($benefits as [$icon, $label])
                <li class="tecno-hero__benefit">
                    <x-icon :name="$icon" class="tecno-hero__benefit-icon" />
                    <span>{{ $label }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

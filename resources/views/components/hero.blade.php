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
                <svg class="tecno-hero__illustration" viewBox="0 0 520 420" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="40" y="60" width="440" height="300" rx="18" fill="rgba(13,17,23,0.6)" stroke="rgba(110,201,104,0.35)" stroke-width="1.5" />
                    <rect x="70" y="90" width="380" height="240" rx="10" fill="rgba(110,201,104,0.04)" stroke="rgba(255,255,255,0.12)" stroke-width="1" />

                    <path d="M90 120 H200 V180 H320" stroke="#6EC968" stroke-width="2" stroke-linecap="round" />
                    <path d="M90 200 H160 V260 H260 V300" stroke="#F2C14E" stroke-width="2" stroke-linecap="round" />
                    <path d="M340 120 V180 H420" stroke="#6EC968" stroke-width="2" stroke-linecap="round" />
                    <path d="M300 240 H420 V300" stroke="#F2C14E" stroke-width="2" stroke-linecap="round" />

                    <circle cx="200" cy="180" r="5" fill="#6EC968" />
                    <circle cx="320" cy="180" r="5" fill="#6EC968" />
                    <circle cx="160" cy="260" r="5" fill="#F2C14E" />
                    <circle cx="260" cy="300" r="5" fill="#F2C14E" />
                    <circle cx="420" cy="180" r="5" fill="#6EC968" />
                    <circle cx="300" cy="240" r="5" fill="#F2C14E" />

                    <rect x="210" y="150" width="100" height="70" rx="6" fill="rgba(110,201,104,0.12)" stroke="#6EC968" stroke-width="1.5" />
                    <text x="260" y="190" text-anchor="middle" fill="#ffffff" font-size="12" font-family="Space Grotesk, Figtree, system-ui" font-weight="600">TE</text>

                    <rect x="150" y="270" width="220" height="12" rx="6" fill="rgba(255,255,255,0.15)" />
                    <rect x="180" y="230" width="160" height="40" rx="4" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.2)" />
                    <circle cx="260" cy="250" r="6" fill="#6EC968" opacity="0.8" />
                </svg>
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

<style>
    .tecno-hero {
        --hero-ink: #0D1117;
        --hero-brand: #357A30;
        --hero-brand-hover: #2B6527;
        --hero-accent: #6EC968;
        position: relative;
        overflow: hidden;
        color: #ffffff;
        background: var(--hero-ink);
        padding-top: clamp(112px, 12vw, 136px);
        padding-bottom: clamp(40px, 6vw, 64px);
    }

    .tecno-hero__inner {
        max-width: 1280px;
        margin: 0 auto;
        padding-left: 24px;
        padding-right: 24px;
        display: flex;
        flex-direction: column;
        gap: 48px;
    }

    .tecno-hero__top {
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    .tecno-hero__content {
        max-width: 660px;
    }

    .tecno-hero__visual {
        display: none;
        align-items: center;
        justify-content: center;
    }

    .tecno-hero__title {
        margin: 0 0 20px;
        font-family: 'Space Grotesk', 'Figtree', system-ui, sans-serif;
        font-size: clamp(2.2rem, 5vw, 3.75rem);
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: -0.03em;
        text-wrap: balance;
    }

    .tecno-hero__subtitle {
        margin: 0 0 36px;
        color: rgba(255, 255, 255, 0.78);
        font-size: clamp(1.05rem, 1.3vw, 1.2rem);
        line-height: 1.6;
        max-width: 48ch;
    }

    .tecno-hero__actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        max-width: 560px;
    }

    .tecno-hero__cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 4px 10px;
        min-height: 56px;
        padding: 14px 20px;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
        text-decoration: none;
        transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), color 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .tecno-hero__cta-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .tecno-hero__cta--store {
        background: var(--hero-brand);
        color: #ffffff;
    }

    .tecno-hero__cta--store:hover {
        background: var(--hero-brand-hover);
        transform: translateY(-1px);
    }

    .tecno-hero__cta--repair {
        background: #ffffff;
        color: var(--hero-ink);
    }

    .tecno-hero__cta--repair:hover {
        background: #ECF8EF;
        transform: translateY(-1px);
    }

    .tecno-hero__cta:focus-visible {
        outline: 2px solid var(--hero-accent);
        outline-offset: 3px;
    }

    .tecno-hero__illustration {
        width: 100%;
        max-width: 480px;
        height: auto;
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
        color: var(--hero-accent);
    }

    @media (min-width: 960px) {
        .tecno-hero__top {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
        }

        .tecno-hero__content {
            flex: 1.2;
        }

        .tecno-hero__visual {
            display: flex;
            flex: 1;
            min-width: 0;
        }

        .tecno-hero__benefits {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .tecno-hero__actions,
        .tecno-hero__benefits {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .tecno-hero__cta {
            transition: none;
        }

        .tecno-hero__cta:hover {
            transform: none;
        }
    }
</style>

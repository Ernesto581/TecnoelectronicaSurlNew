@props([
    'title' => 'Tecnología que funciona. Creatividad que destaca.',
    'subtitle' => 'Reparación profesional de equipos electrónicos, venta de componentes y sublimación de alta calidad. Todo a tu alcance.',
    'primaryText' => 'Solicitar reparación',
    'primaryUrl' => null,
    'secondaryText' => 'Ver productos',
    'secondaryUrl' => null,
    'whatsappUrl' => 'https://wa.me/5350994365?text=Hola%2C%20quiero%20solicitar%20una%20reparaci%C3%B3n',
])

@php
    $primaryUrl = $primaryUrl ?: $whatsappUrl;
    $secondaryUrl = $secondaryUrl ?: route('store.index');
    $benefits = [
        ['⚡', 'Reparación rápida'],
        ['🛡️', 'Garantía real'],
        ['🎨', 'Sublimación personalizada'],
    ];
@endphp

<section class="tecno-hero" aria-label="Hero">
    <div class="tecno-hero__bg" aria-hidden="true"></div>
    <div class="tecno-hero__circuit" aria-hidden="true"></div>

    <div class="tecno-hero__inner">
        <div class="tecno-hero__top">
        <div class="tecno-hero__content">
            <h1 class="tecno-hero__title">{{ $title }}</h1>

            <p class="tecno-hero__subtitle">{{ $subtitle }}</p>

            <div class="tecno-hero__actions">
                <a class="tecno-hero__cta tecno-hero__cta--primary" href="{{ $primaryUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $primaryText }} por WhatsApp">
                    {{ $primaryText }}
                </a>
                <a class="tecno-hero__cta tecno-hero__cta--secondary" href="{{ $secondaryUrl }}">
                    {{ $secondaryText }}
                </a>
            </div>
        </div>

        <div class="tecno-hero__visual" aria-hidden="true">
            <div class="tecno-hero__glow"></div>
            <svg class="tecno-hero__illustration" viewBox="0 0 520 420" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- circuit board -->
                <rect x="40" y="60" width="440" height="300" rx="18" fill="rgba(13,17,23,0.6)" stroke="rgba(0,200,83,0.35)" stroke-width="1.5" />
                <rect x="70" y="90" width="380" height="240" rx="10" fill="rgba(0,200,83,0.04)" stroke="rgba(0,200,255,0.2)" stroke-width="1" />

                <!-- traces -->
                <path d="M90 120 H200 V180 H320" stroke="#00C853" stroke-width="2" stroke-linecap="round" />
                <path d="M90 200 H160 V260 H260 V300" stroke="#00BCD4" stroke-width="2" stroke-linecap="round" />
                <path d="M340 120 V180 H420" stroke="#00C853" stroke-width="2" stroke-linecap="round" />
                <path d="M300 240 H420 V300" stroke="#00BCD4" stroke-width="2" stroke-linecap="round" />

                <!-- nodes -->
                <circle cx="200" cy="180" r="5" fill="#00C853" />
                <circle cx="320" cy="180" r="5" fill="#00C853" />
                <circle cx="160" cy="260" r="5" fill="#00BCD4" />
                <circle cx="260" cy="300" r="5" fill="#00BCD4" />
                <circle cx="420" cy="180" r="5" fill="#00C853" />
                <circle cx="300" cy="240" r="5" fill="#00BCD4" />

                <!-- chip -->
                <rect x="210" y="150" width="100" height="70" rx="6" fill="rgba(0,200,83,0.12)" stroke="#00C853" stroke-width="1.5" />
                <text x="260" y="190" text-anchor="middle" fill="#ffffff" font-size="12" font-family="Inter, system-ui" font-weight="600">TE</text>

                <!-- laptop silhouette -->
                <rect x="150" y="270" width="220" height="12" rx="6" fill="rgba(255,255,255,0.15)" />
                <rect x="180" y="230" width="160" height="40" rx="4" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.2)" />
                <circle cx="260" cy="250" r="6" fill="#00C853" opacity="0.8" />

                <!-- glow dots -->
                <circle cx="100" cy="80" r="3" fill="#00BCD4" opacity="0.6" />
                <circle cx="430" cy="340" r="3" fill="#00C853" opacity="0.6" />
            </svg>
        </div>
        </div>

        <ul class="tecno-hero__benefits">
            @foreach ($benefits as [$icon, $label])
                <li class="tecno-hero__benefit">
                    <span class="tecno-hero__benefit-icon" aria-hidden="true">{{ $icon }}</span>
                    <span>{{ $label }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<style>
    .tecno-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        color: #ffffff;
        background: #0D1117;
        font-family: 'Inter', 'Figtree', system-ui, -apple-system, sans-serif;
        padding-top: clamp(96px, 12vw, 120px);
        padding-bottom: clamp(40px, 6vw, 64px);
    }

    .tecno-hero__bg {
        position: absolute;
        inset: 0;
        z-index: -2;
        background:
            radial-gradient(900px 600px at 80% 20%, rgba(0, 200, 83, 0.12), transparent 60%),
            radial-gradient(700px 500px at 10% 80%, rgba(0, 188, 212, 0.08), transparent 60%);
    }

    .tecno-hero__circuit {
        position: absolute;
        inset: 0;
        z-index: -1;
        opacity: 0.35;
        background-image:
            linear-gradient(rgba(0, 200, 83, 0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 200, 83, 0.08) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(ellipse at center, black 40%, transparent 85%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 85%);
    }

    .tecno-hero__inner {
        position: relative;
        z-index: 1;
        max-width: 1280px;
        margin: 0 auto;
        padding-left: 24px;
        padding-right: 24px;
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    .tecno-hero__top {
        display: flex;
        flex-direction: column;
        gap: 40px;
        align-items: center;
    }

    .tecno-hero__content {
        max-width: 640px;
    }

    .tecno-hero__visual {
        position: relative;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .tecno-hero__title {
        margin: 0 0 20px;
        font-size: clamp(2.1rem, 5vw, 3.6rem);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.02em;
        color: #ffffff;
        text-wrap: balance;
    }

    .tecno-hero__subtitle {
        margin: 0 0 32px;
        color: rgba(255, 255, 255, 0.68);
        font-size: clamp(1rem, 1.2vw, 1.15rem);
        line-height: 1.7;
        max-width: 52ch;
    }

    .tecno-hero__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .tecno-hero__cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 14px 28px;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        cursor: pointer;
    }

    .tecno-hero__cta--primary {
        background: #00C853;
        color: #ffffff;
        box-shadow: 0 12px 30px -12px rgba(0, 200, 83, 0.8);
    }

    .tecno-hero__cta--primary:hover {
        background: #00B248;
        transform: translateY(-1px);
        box-shadow: 0 16px 36px -12px rgba(0, 200, 83, 1);
    }

    .tecno-hero__cta--secondary {
        background: transparent;
        color: #ffffff;
        border: 1px solid #00C853;
    }

    .tecno-hero__cta--secondary:hover {
        background: rgba(0, 200, 83, 0.1);
        transform: translateY(-1px);
    }

    .tecno-hero__cta:focus-visible {
        outline: 2px solid #00C853;
        outline-offset: 3px;
    }

    @media (prefers-reduced-motion: reduce) {
        .tecno-hero__cta,
        .tecno-hero__cta--primary,
        .tecno-hero__cta--secondary {
            transition: none;
        }
        .tecno-hero__cta--primary:hover,
        .tecno-hero__cta--secondary:hover {
            transform: none;
        }
    }

    .tecno-hero__glow {
        position: absolute;
        inset: 10% 5%;
        background: radial-gradient(circle at center, rgba(0, 200, 83, 0.25), transparent 65%);
        filter: blur(40px);
        z-index: 0;
    }

    .tecno-hero__illustration {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 520px;
        height: auto;
        filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.6));
    }

    .tecno-hero__benefits {
        display: flex;
        flex-wrap: wrap;
        gap: 14px 28px;
        margin: 0;
        padding: 20px 0 0;
        list-style: none;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .tecno-hero__benefit {
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.95rem;
        font-weight: 500;
    }

    .tecno-hero__benefit-icon {
        font-size: 1.1rem;
        line-height: 1;
    }

    @media (min-width: 960px) {
        .tecno-hero__top {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
        }

        .tecno-hero__content {
            flex: 1;
        }

        .tecno-hero__visual {
            display: flex;
            flex: 1;
            min-width: 0;
        }
    }

    @media (max-width: 640px) {
        .tecno-hero__actions {
            flex-direction: column;
            align-items: stretch;
        }

        .tecno-hero__cta {
            width: 100%;
        }
    }
</style>
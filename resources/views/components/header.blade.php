@php
    // Count items in the user's active cart
    $cartCount = 0;
    if (config('app.store_enabled') && auth()->check()) {
        $cart = auth()->user()->cart();
        $cartCount = $cart ? $cart->items()->count() : 0;
    }

    $storeEnabled = config('app.store_enabled');

    $links = [
        ['label' => 'Reparaciones', 'href' => url('/') . '#reparaciones', 'active' => false],
        ['label' => 'Paneles solares', 'href' => url('/') . '#solar', 'active' => false],
        ['label' => 'Contacto', 'href' => url('/contacto'), 'active' => request()->is('contacto')],
    ];

    if ($storeEnabled) {
        array_splice($links, 1, 0, [['label' => 'Tienda', 'href' => route('store.index'), 'active' => request()->is('tienda*')]]);
    }

    $whatsapp = 'https://wa.me/5350901787?text=' . rawurlencode('Hola, Tecnoelectronica. Tengo una consulta.');
@endphp

{{-- Sits on the same workbench grid as the page heroes; the bottom border only appears once the page scrolls. --}}
<header
    x-data="{ mobileOpen: false, scrolled: false, cartCount: {{ $cartCount }} }"
    x-init="scrolled = window.scrollY > 8; window.addEventListener('scroll', () => { scrolled = window.scrollY > 8 }, { passive: true })"
    @keydown.escape.window="mobileOpen = false"
    :class="scrolled || mobileOpen ? 'border-te-line' : 'border-transparent'"
    class="te-mat fixed inset-x-0 top-0 z-50 h-header border-b border-transparent transition-colors duration-200"
>
    <div class="h-full max-w-page mx-auto px-4 sm:px-5 md:px-8 lg:px-12 flex lg:grid lg:grid-cols-[1fr_auto_1fr] items-center justify-between gap-4">
        <a href="{{ url('/') }}" class="justify-self-start flex items-center gap-2.5 sm:gap-3 min-h-[44px] min-w-0 text-te-ink no-underline" aria-label="Tecnoelectronica SURL, inicio">
            <x-logo-mark :size="30" variant="flat" class="te-mark--header shrink-0" />
            <span class="flex flex-col leading-none min-w-0">
                <span class="font-wide text-[13px] sm:text-[15px] font-extrabold tracking-[0.04em] sm:tracking-[0.06em]">TECNOELECTRONICA</span>
                <span class="mt-[5px] text-[11px] font-bold tracking-[0.24em] text-te-green-ink">SURL</span>
            </span>
        </a>

        <nav aria-label="Principal" class="hidden lg:flex items-center gap-7">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}"
                   @if ($link['active']) aria-current="page" @endif
                   class="py-3 text-[15px] font-medium no-underline transition-colors {{ $link['active'] ? 'text-te-green-ink underline decoration-2 underline-offset-[6px]' : 'text-te-ink hover:text-te-green-ink' }}">{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="justify-self-end flex items-center gap-1.5 shrink-0">
            @if ($storeEnabled)
            <a href="{{ route('cart.index') }}" aria-label="Carrito" @click="mobileOpen = false" class="relative grid place-items-center w-11 h-11 rounded-full text-te-ink hover:bg-white transition-colors">
                <x-icon name="shopping-cart" class="w-5 h-5" />
                <template x-if="cartCount > 0">
                    <span class="absolute top-0.5 right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-te-green text-te-ink text-[11px] font-bold tabular grid place-items-center" x-text="cartCount > 99 ? '99+' : cartCount"></span>
                </template>
            </a>
            @endif

            <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-line te-btn-sm ml-2 hidden lg:inline-flex">
                <x-icon name="message-circle" class="w-[18px] h-[18px]" />
                WhatsApp
            </a>

            <button type="button" :aria-label="mobileOpen ? 'Cerrar menú' : 'Abrir menú'" aria-label="Abrir menú" :aria-expanded="mobileOpen.toString()" aria-expanded="false" aria-controls="te-mobile-menu" @click="mobileOpen = !mobileOpen" class="lg:hidden grid place-items-center w-11 h-11 rounded border border-te-rule bg-white text-te-ink">
                <template x-if="mobileOpen">
                    <x-icon name="x" class="w-5 h-5" />
                </template>
                <template x-if="!mobileOpen">
                    <x-icon name="menu" class="w-5 h-5" />
                </template>
            </button>
        </div>
    </div>

    <div id="te-mobile-menu" x-show="mobileOpen" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden absolute top-full inset-x-0 max-h-[calc(100dvh-72px)] overflow-y-auto bg-white border-b border-te-line shadow-[0_24px_40px_-24px_rgba(20,22,19,0.35)]" style="display: none;">
        <nav aria-label="Principal (móvil)" class="flex flex-col py-2">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" @click="mobileOpen = false" @if ($link['active']) aria-current="page" @endif
                   class="px-5 py-4 text-base font-medium no-underline border-b border-te-line {{ $link['active'] ? 'text-te-green-ink' : 'text-te-ink' }}">{{ $link['label'] }}</a>
            @endforeach
            @if ($storeEnabled)
            <a href="{{ route('cart.index') }}" @click="mobileOpen = false" class="px-5 py-4 text-base font-medium text-te-ink no-underline border-b border-te-line">Carrito</a>
            @endif
            @auth
                <a href="{{ route('profile.edit') }}" @click="mobileOpen = false" class="px-5 py-4 text-base font-medium text-te-ink no-underline border-b border-te-line">Mi cuenta</a>
            @else
                <a href="{{ route('login') }}" @click="mobileOpen = false" class="px-5 py-4 text-base font-medium text-te-ink no-underline border-b border-te-line">Iniciar sesión</a>
            @endauth
        </nav>
        <div class="p-5 flex flex-col gap-3">
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go w-full">
                <x-icon name="message-circle" class="w-5 h-5" />
                Escribir por WhatsApp
            </a>
            <a href="{{ url('/contacto') }}" @click="mobileOpen = false" class="te-btn te-btn-line w-full">Contáctenos</a>
        </div>
    </div>
</header>

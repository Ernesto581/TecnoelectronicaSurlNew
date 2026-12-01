@php
    // Count items in the user's active cart
    $cartCount = 0;
    if (auth()->check()) {
        $cart = auth()->user()->cart();
        $cartCount = $cart ? $cart->items()->count() : 0;
    }

    $links = [
        ['label' => 'Reparaciones', 'href' => url('/') . '#reparaciones', 'active' => false],
        ['label' => 'Tienda', 'href' => route('store.index'), 'active' => request()->is('tienda*')],
        ['label' => 'Sublimación', 'href' => route('sublimation'), 'active' => request()->is('sublimacion')],
        ['label' => 'A domicilio', 'href' => url('/servicio-domicilio'), 'active' => request()->is('servicio-domicilio')],
        ['label' => 'Contacto', 'href' => url('/contacto'), 'active' => request()->is('contacto')],
    ];

    // The store page has its own search field, so the header one would be a duplicate there.
    $showSearch = ! request()->is('tienda');
    $whatsapp = 'https://wa.me/5350994365?text=' . rawurlencode('Hola, Tecnoelectronica. Tengo una consulta.');
@endphp

<header
    x-data="{ mobileOpen: false, cartCount: {{ $cartCount }}, searchOpen: false, searchQuery: '' }"
    @keydown.escape.window="mobileOpen = false; searchOpen = false"
    class="fixed inset-x-0 top-0 z-50 h-header bg-te-ground border-b border-te-line"
>
    <div class="h-full max-w-page mx-auto px-4 sm:px-5 md:px-8 lg:px-12 flex items-center justify-between gap-3 sm:gap-6">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 min-h-[44px] min-w-0 text-te-ink no-underline" aria-label="Tecnoelectronica SURL, inicio">
            <x-logo-mark :size="28" variant="flat" class="te-mark--header shrink-0" />
            <span class="flex flex-col leading-none min-w-0">
                <span class="font-wide text-[13px] sm:text-[15px] font-extrabold tracking-[0.04em] sm:tracking-[0.06em]">TECNOELECTRONICA</span>
                <span class="mt-[5px] text-[11px] font-bold tracking-[0.24em] text-te-green-ink">SURL</span>
            </span>
        </a>

        <nav aria-label="Principal" class="hidden xl:flex items-center gap-7">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}"
                   @if ($link['active']) aria-current="page" @endif
                   class="py-3 text-[15px] font-medium no-underline transition-colors {{ $link['active'] ? 'text-te-green-ink underline decoration-2 underline-offset-[6px]' : 'text-te-ink hover:text-te-green-ink' }}">{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden md:flex items-center gap-1">
            @if ($showSearch)
                <div class="relative">
                    <template x-if="!searchOpen">
                        <button type="button" aria-label="Buscar productos" @click="searchOpen = true; $nextTick(() => $refs.searchInput.focus())" class="grid place-items-center w-11 h-11 rounded-full text-te-ink hover:bg-white transition-colors">
                            <x-icon name="search" class="w-5 h-5" />
                        </button>
                    </template>
                    <template x-if="searchOpen">
                        <form action="{{ route('store.index') }}" method="GET" role="search" class="flex items-center gap-1">
                            <input aria-label="Buscar productos" x-ref="searchInput" x-model="searchQuery" type="search" name="q" placeholder="Buscar productos" class="w-56 h-11 px-4 rounded-full border border-te-rule bg-white text-sm text-te-ink placeholder:text-te-muted focus:border-te-ink focus:ring-0" />
                            <button aria-label="Buscar" type="submit" class="grid place-items-center w-11 h-11 rounded-full text-te-ink hover:bg-white transition-colors">
                                <x-icon name="search" class="w-5 h-5" />
                            </button>
                            <button aria-label="Cerrar búsqueda" type="button" @click="searchOpen = false; searchQuery = ''" class="grid place-items-center w-11 h-11 rounded-full text-te-muted hover:bg-white transition-colors">
                                <x-icon name="x" class="w-4 h-4" />
                            </button>
                        </form>
                    </template>
                </div>
            @endif

            <a href="{{ route('cart.index') }}" aria-label="Carrito" class="relative grid place-items-center w-11 h-11 rounded-full text-te-ink hover:bg-white transition-colors">
                <x-icon name="shopping-cart" class="w-5 h-5" />
                <template x-if="cartCount > 0">
                    <span class="absolute top-0.5 right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-te-green text-te-ink text-[11px] font-bold tabular grid place-items-center" x-text="cartCount > 99 ? '99+' : cartCount"></span>
                </template>
            </a>

            @auth
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 h-11 px-3 rounded-full text-sm font-semibold text-te-ink no-underline hover:bg-white transition-colors">
                    <x-icon name="user" class="w-4 h-4" />
                    Cuenta
                </a>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-2 h-11 px-3 rounded-full text-sm font-semibold text-te-ink no-underline hover:bg-white transition-colors">
                    <x-icon name="log-in" class="w-4 h-4" />
                    Cuenta
                </a>
            @endauth

            <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-line te-btn-sm ml-2 hidden lg:inline-flex">
                <x-icon name="message-circle" class="w-[18px] h-[18px]" />
                WhatsApp
            </a>
        </div>

        <div class="flex xl:hidden items-center gap-1 shrink-0">
            <a href="{{ route('cart.index') }}" aria-label="Carrito" @click="mobileOpen = false" class="md:hidden relative grid place-items-center w-11 h-11 rounded-full text-te-ink">
                <x-icon name="shopping-cart" class="w-5 h-5" />
                <template x-if="cartCount > 0">
                    <span class="absolute top-0.5 right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-te-green text-te-ink text-[11px] font-bold tabular grid place-items-center" x-text="cartCount > 99 ? '99+' : cartCount"></span>
                </template>
            </a>
            <button type="button" :aria-label="mobileOpen ? 'Cerrar menú' : 'Abrir menú'" aria-label="Abrir menú" :aria-expanded="mobileOpen.toString()" aria-expanded="false" aria-controls="te-mobile-menu" @click="mobileOpen = !mobileOpen" class="grid place-items-center w-11 h-11 rounded border border-te-rule bg-white text-te-ink">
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
         class="xl:hidden absolute top-full inset-x-0 max-h-[calc(100dvh-72px)] overflow-y-auto bg-white border-b border-te-line shadow-[0_24px_40px_-24px_rgba(20,22,19,0.35)]" style="display: none;">
        @if ($showSearch)
            <form action="{{ route('store.index') }}" method="GET" role="search" class="flex items-center gap-2 px-5 py-3 border-b border-te-line bg-te-ground">
                <x-icon name="search" class="w-5 h-5 text-te-muted shrink-0" />
                <input aria-label="Buscar productos" type="search" name="q" placeholder="Buscar productos" class="w-full h-11 bg-transparent border-0 px-0 text-base text-te-ink placeholder:text-te-muted focus:ring-0" />
            </form>
        @endif
        <nav aria-label="Principal (móvil)" class="flex flex-col py-2">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" @click="mobileOpen = false" @if ($link['active']) aria-current="page" @endif
                   class="px-5 py-4 text-base font-medium no-underline border-b border-te-line {{ $link['active'] ? 'text-te-green-ink' : 'text-te-ink' }}">{{ $link['label'] }}</a>
            @endforeach
            <a href="{{ route('cart.index') }}" @click="mobileOpen = false" class="px-5 py-4 text-base font-medium text-te-ink no-underline border-b border-te-line">Carrito</a>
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

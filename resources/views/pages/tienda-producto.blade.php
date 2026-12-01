@extends('layouts.app')

@php
    $image = $product->image_url
        ? (Str::startsWith($product->image_url, 'http') ? $product->image_url : Storage::url($product->image_url))
        : null;
    $badge = $product->badge instanceof \BackedEnum ? $product->badge->value : $product->badge;
    $askUrl = 'https://wa.me/5350994365?text=' . rawurlencode('Hola, quiero preguntar por este producto: ' . $product->name);
    $inStock = $product->stock > 0;
@endphp

@section('content')
<div class="min-h-screen bg-te-ground">
    <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-[calc(72px+40px)] pb-24">
        <nav aria-label="Ruta de navegación" class="mb-8 text-sm">
            <ol class="flex flex-wrap items-center gap-2 text-te-muted">
                <li><a href="{{ route('store.index') }}" class="font-semibold text-te-green-ink underline-offset-4 hover:underline">Tienda</a></li>
                @if ($product->category)
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('store.category.show', $product->category) }}" class="font-semibold text-te-green-ink underline-offset-4 hover:underline">{{ $product->category->name }}</a></li>
                @endif
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="text-te-ink line-clamp-1 max-w-[28ch]">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)] gap-10 lg:gap-14 items-start">
            {{-- Photo --}}
            <div class="relative aspect-square bg-white border border-te-line rounded-md overflow-hidden">
                @if ($image)
                    <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                @else
                    <div class="absolute inset-0 grid place-items-center text-te-muted" aria-hidden="true">
                        <x-icon name="package" class="w-16 h-16" />
                    </div>
                @endif
                @if ($badge)
                    <span class="absolute top-4 left-4 px-3 py-1.5 rounded-full bg-te-ink text-white text-sm font-bold">{{ $badge }}</span>
                @endif
            </div>

            {{-- Buying panel --}}
            <div class="flex flex-col">
                <h1 class="font-wide font-extrabold text-[clamp(1.875rem,3.6vw,2.75rem)] leading-[1.05] tracking-[-0.02em]">{{ $product->name }}</h1>

                <p class="mt-4 flex items-center gap-2 text-sm">
                    <x-icon name="star" class="w-4 h-4 fill-[#E8A600] text-[#E8A600]" />
                    <span class="font-bold tabular">{{ number_format($product->rating, 1) }}</span>
                    <span class="text-te-muted tabular">({{ $product->reviews_count }} {{ $product->reviews_count === 1 ? 'reseña' : 'reseñas' }})</span>
                </p>

                <div class="mt-7 bg-white border border-te-line rounded-md">
                    <div class="p-6">
                        <div class="flex flex-wrap items-baseline gap-x-3 gap-y-2 tabular">
                            <span class="text-[clamp(2rem,3.6vw,2.5rem)] font-extrabold leading-none">${{ number_format($product->price, 2) }}</span>
                            @if ($product->original_price)
                                <span class="text-lg text-te-muted line-through">${{ number_format($product->original_price, 2) }}</span>
                                @if ($discount > 0)
                                    <span class="px-2.5 py-1 rounded-full bg-te-green-tint text-[#1D4A17] text-sm font-bold">-{{ $discount }}%</span>
                                @endif
                            @endif
                        </div>
                        <p class="mt-4 flex items-center gap-2 text-sm {{ $inStock ? 'text-te-ink' : 'text-[#9A3412]' }}">
                            <x-icon name="{{ $inStock ? 'check-circle' : 'alert-triangle' }}" class="w-4 h-4 {{ $inStock ? 'text-te-green-ink' : '' }}" />
                            <span class="tabular">{{ $inStock ? $product->stock . ' ' . ($product->stock === 1 ? 'unidad disponible' : 'unidades disponibles') : 'Agotado por ahora' }}</span>
                        </p>
                    </div>

                    <div class="px-6 pb-6">
                        @if (session('cart_error'))
                            <p role="alert" class="mb-4 px-4 py-3 rounded border border-[#F1C4B5] bg-[#FDF1EC] text-sm text-[#9A3412]">{{ session('cart_error') }}</p>
                        @endif
                        @if (session('cart_success'))
                            <div role="status" class="mb-4 px-4 py-3 rounded border border-te-green-ink/40 bg-te-green-tint text-sm text-[#1D4A17] flex flex-wrap items-center justify-between gap-2">
                                <span>{{ session('cart_success') }}</span>
                                <span class="flex items-center gap-3 font-semibold">
                                    <a href="{{ route('store.index') }}" class="underline underline-offset-4">Seguir comprando</a>
                                    <a href="{{ route('cart.index') }}" class="underline underline-offset-4">Ver carrito</a>
                                </span>
                            </div>
                        @endif

                        @auth
                            @if (!config('app.cart_enabled', true))
                                <p class="px-4 py-3 rounded border border-te-rule bg-te-ground text-sm text-center font-medium">Próximamente estaremos 100% operativos. ¡Gracias por tu paciencia!</p>
                            @elseif ($inStock)
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="flex flex-wrap items-end gap-3">
                                    @csrf
                                    <div>
                                        <label for="cantidad" class="block mb-1.5 text-sm font-semibold">Cantidad</label>
                                        <input id="cantidad" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" inputmode="numeric"
                                               class="w-24 h-[50px] px-3 bg-white border border-te-rule rounded text-base font-semibold text-center tabular focus:border-te-ink focus:ring-0" />
                                    </div>
                                    <button type="submit" class="te-btn te-btn-go flex-1 min-w-[200px]">
                                        <x-icon name="shopping-cart" class="w-5 h-5" />
                                        Agregar al carrito
                                    </button>
                                </form>
                            @else
                                <button type="button" disabled class="te-btn w-full bg-[#E6E9E1] text-te-muted border border-te-rule cursor-not-allowed">
                                    Agotado
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="te-btn te-btn-go w-full">
                                <x-icon name="log-in" class="w-5 h-5" />
                                Inicia sesión para comprar
                            </a>
                        @endauth

                        <a href="{{ $askUrl }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-line w-full mt-3">
                            <x-icon name="message-circle" class="w-5 h-5" />
                            Preguntar por WhatsApp
                        </a>
                    </div>

                    <ul class="border-t border-te-line px-6 py-5 flex flex-col gap-3 text-sm">
                        <li class="flex items-center gap-2.5"><x-icon name="truck" class="w-5 h-5 text-te-green-ink shrink-0" />Entrega a domicilio en Santa Clara. <a href="{{ url('/servicio-domicilio') }}" class="font-semibold text-te-green-ink underline underline-offset-4">Cómo funciona</a></li>
                        <li class="flex items-center gap-2.5"><x-icon name="map-pin" class="w-5 h-5 text-te-green-ink shrink-0" />También puedes verlo en la tienda: Calle Cuba No. 367.</li>
                    </ul>
                </div>

                @if ($product->description)
                    <section class="mt-10" aria-labelledby="descripcion-title">
                        <h2 id="descripcion-title" class="font-wide text-xl font-extrabold">Descripción</h2>
                        <p class="mt-3 max-w-[65ch] text-base leading-relaxed text-te-muted whitespace-pre-line">{{ $product->description }}</p>
                    </section>
                @endif
            </div>
        </div>

        {{-- Reviews --}}
        @if (session('review_success') || config('app.reviews_enabled', true))
            <section class="mt-20 pt-12 border-t-2 border-te-ink" aria-labelledby="resenas-title">
                <h2 id="resenas-title" class="font-wide font-extrabold text-[clamp(1.5rem,2.8vw,2.25rem)] leading-tight">Reseñas</h2>

                @if (session('review_success'))
                    <p role="status" class="mt-6 px-4 py-3 rounded border border-te-green-ink/40 bg-te-green-tint text-sm text-[#1D4A17]">{{ session('review_success') }}</p>
                @endif

                @if (config('app.reviews_enabled', true))
                    <div class="mt-8 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.4fr)] gap-10">
                        <div class="p-6 bg-white border border-te-line rounded-md self-start">
                            @auth
                                <x-star-rating :product="$product" :userReview="$product->reviews()->where('user_id', auth()->id())->first()" />
                            @else
                                <p class="text-base">¿Compraste este producto? <a href="{{ route('login') }}" class="font-semibold text-te-green-ink underline underline-offset-4">Inicia sesión</a> para dejar tu reseña.</p>
                            @endauth
                        </div>

                        @if ($product->reviews->isNotEmpty())
                            <ul class="flex flex-col">
                                @foreach ($product->reviews as $review)
                                    <li class="py-5 border-b border-te-rule first:pt-0">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex items-center gap-3">
                                                <span class="text-base font-semibold">{{ $review->user->name }}</span>
                                                <span class="flex items-center gap-0.5" role="img" aria-label="{{ $review->rating }} de 5 estrellas">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <x-icon name="star" class="w-4 h-4 {{ $i <= $review->rating ? 'fill-[#E8A600] text-[#E8A600]' : 'text-te-rule' }}" />
                                                    @endfor
                                                </span>
                                            </div>
                                            <span class="text-sm text-te-muted">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                        @if ($review->comment)
                                            <p class="mt-2 max-w-[65ch] text-base leading-relaxed text-te-muted">{{ $review->comment }}</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-base text-te-muted">Todavía nadie ha dejado una reseña de este producto.</p>
                        @endif
                    </div>
                @endif
            </section>
        @endif

        @if ($related->isNotEmpty())
            <section class="mt-20" aria-labelledby="relacionados-title">
                <div class="flex flex-wrap items-baseline justify-between gap-4 mb-6">
                    <h2 id="relacionados-title" class="font-wide font-extrabold text-[clamp(1.5rem,2.8vw,2.25rem)] leading-tight">También te puede interesar</h2>
                    @if ($product->category)
                        <a href="{{ route('store.category.show', $product->category) }}" class="text-base font-semibold text-te-green-ink underline underline-offset-4">Ver más de {{ $product->category->name }}</a>
                    @endif
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($related as $rel)
                        <x-product-card :product="$rel" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-te-ground">
    <section class="te-mat pt-header" aria-labelledby="categoria-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-10 pb-12">
            <nav aria-label="Ruta de navegación" class="mb-6 text-sm">
                <ol class="flex flex-wrap items-center gap-2 text-te-muted">
                    <li><a href="{{ route('store.index') }}" class="font-semibold text-te-green-ink underline-offset-4 hover:underline">Tienda</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-te-ink">{{ $category->name }}</li>
                </ol>
            </nav>
            <h1 id="categoria-title" class="font-wide font-extrabold text-[clamp(2.25rem,5vw,4rem)] leading-[1] tracking-[-0.025em]">{{ $category->name }}</h1>
            @if ($category->description)
                <p class="mt-5 max-w-[40em] text-lg leading-relaxed text-te-muted">{{ $category->description }}</p>
            @endif
        </div>
        <div class="te-ruler" aria-hidden="true"></div>
    </section>

    <section class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-8 pb-24" aria-label="Productos de {{ $category->name }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse ($products as $product)
                <x-product-card
                    :product="(object) array_merge($product, ['category' => $category])"
                    :image="$product['image_url']"
                    :link="route('store.product.show', $product['slug'])" />
            @empty
                <div class="col-span-full py-20 px-6 bg-white border border-te-line rounded-md text-center">
                    <x-icon name="package" class="w-10 h-10 mx-auto text-te-muted" />
                    <h2 class="mt-4 font-wide text-2xl font-extrabold">Todavía no hay productos aquí</h2>
                    <p class="mt-2 text-base text-te-muted">Estamos agregando productos a esta categoría. Mientras, mira el resto de la tienda.</p>
                    <a href="{{ route('store.index') }}" class="mt-7 te-btn te-btn-go">Ver toda la tienda</a>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

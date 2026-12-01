@props(['product' => null, 'link' => '', 'image' => null])

@php
$product = $product ?? (object)[
    'id' => 0,
    'name' => 'Producto',
    'slug' => 'producto',
    'description' => 'Descripción del producto.',
    'price' => 0,
    'original_price' => null,
    'image_url' => null,
    'badge' => null,
    'rating' => 0,
    'reviews_count' => 0,
    'category' => (object)['name' => 'General'],
];
$link = $link ?: route('store.product.show', $product->slug);
// Callers that already resolved the URL (the category page does) pass it as `image`.
$image = $image ?? ($product->image_url
    ? (\Illuminate\Support\Str::startsWith($product->image_url, 'http') ? $product->image_url : \Illuminate\Support\Facades\Storage::url($product->image_url))
    : null);
$badge = $product->badge instanceof \BackedEnum ? $product->badge->value : $product->badge;
@endphp

<a href="{{ $link }}" class="group flex flex-col h-full bg-white border border-te-line rounded-md overflow-hidden no-underline text-te-ink transition-[border-color,box-shadow] duration-300 hover:border-te-ink hover:shadow-[0_18px_40px_-24px_rgba(20,22,19,0.45)]">
    <div class="relative aspect-[4/3] bg-te-ground overflow-hidden">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.04]" />
        @else
            <div class="absolute inset-0 grid place-items-center text-te-muted" aria-hidden="true">
                <x-icon name="package" class="w-10 h-10" />
            </div>
        @endif
        @if ($badge)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-te-ink text-white text-xs font-bold">{{ $badge }}</span>
        @endif
    </div>
    <div class="flex flex-col flex-1 p-5">
        <h3 class="text-base font-semibold leading-snug line-clamp-2">{{ $product->name }}</h3>
        <p class="mt-1 text-sm text-te-muted">{{ $product->category->name ?? 'General' }}</p>
        <div class="mt-auto pt-5 flex flex-wrap items-end justify-between gap-x-3 gap-y-2">
            <div class="flex items-baseline gap-2 tabular">
                <span class="text-xl font-extrabold">${{ number_format($product->price, 2) }}</span>
                @if ($product->original_price)
                    <span class="text-sm text-te-muted line-through">${{ number_format($product->original_price, 2) }}</span>
                @endif
            </div>
            <span class="inline-flex items-center gap-1 text-sm font-semibold text-te-green-ink group-hover:underline">
                Ver
                <x-icon name="arrow-right" class="w-4 h-4" />
            </span>
        </div>
    </div>
</a>

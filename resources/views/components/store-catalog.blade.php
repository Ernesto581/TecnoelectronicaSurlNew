@props(['productsJson' => '[]', 'categories' => null, 'searchQuery' => ''])

{{-- @json escapes quotes and apostrophes as "/', so request input cannot close the attribute or the JS string. --}}
<div x-data='catalog(@json($productsJson), @json($categories), @json((string) $searchQuery))'>
    <section class="te-mat pt-header" aria-labelledby="tienda-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-12 pb-14">
            <div class="flex flex-wrap items-end justify-between gap-x-16 gap-y-8">
                <div class="max-w-[680px]">
                    <h1 id="tienda-title" class="font-wide font-extrabold text-[clamp(2.25rem,5vw,4rem)] leading-[1] tracking-[-0.025em]">Equipos nuevos para tu casa.</h1>
                    <p class="mt-5 max-w-[34em] text-lg leading-relaxed text-te-muted">Electrodomésticos, línea blanca, energía solar y más. Compras en línea y te lo llevamos a casa en Santa Clara.</p>
                </div>
                <div class="w-full max-w-[460px]">
                    <label for="tienda-buscar" class="block mb-2 text-sm font-bold">Buscar en la tienda</label>
                    <div class="relative">
                        <x-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-te-muted pointer-events-none" />
                        <input id="tienda-buscar" type="search" x-model="searchQuery" placeholder="Ej.: lavadora, panel solar"
                               class="w-full h-14 pl-12 pr-4 bg-white border border-te-rule rounded text-base text-te-ink placeholder:text-te-muted focus:border-te-ink focus:ring-0" />
                    </div>
                </div>
            </div>
        </div>
        <div class="te-ruler" aria-hidden="true"></div>
    </section>

    <div class="lg:sticky lg:top-header z-30 bg-te-ground border-b border-te-line">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 py-3">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 -mx-1 px-1" role="group" aria-label="Filtrar por categoría">
                <template x-for="cat in ['Todos', ...categories.map(c => c.name)]" :key="cat">
                    <button type="button" class="te-chip te-chip-soft shrink-0" :aria-pressed="(activeCategory === cat).toString()" @click="activeCategory = cat" x-text="cat"></button>
                </template>
            </div>

            <div class="mt-2 flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                    <p class="text-sm text-te-muted tabular" aria-live="polite"><span class="font-bold text-te-ink" x-text="filteredProducts.length"></span> <span x-text="filteredProducts.length === 1 ? 'producto' : 'productos'"></span></p>
                    <div class="flex items-center gap-2 text-sm">
                        <label for="precio-min" class="font-semibold">Desde $</label>
                        <input id="precio-min" type="number" min="0" inputmode="decimal" x-model.number="minPrice" placeholder="0"
                               class="w-20 h-11 px-3 bg-white border border-te-rule rounded text-sm tabular focus:border-te-ink focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />
                        <label for="precio-max" class="font-semibold">hasta $</label>
                        <input id="precio-max" type="number" min="0" inputmode="decimal" x-model.number="maxPrice" placeholder="—"
                               class="w-20 h-11 px-3 bg-white border border-te-rule rounded text-sm tabular focus:border-te-ink focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />
                        <button type="button" x-show="minPrice !== null && minPrice !== '' || maxPrice !== null && maxPrice !== ''" x-cloak @click="minPrice = null; maxPrice = null"
                                class="h-11 px-3 text-sm font-semibold text-te-green-ink underline underline-offset-4">Quitar precio</button>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <label for="ordenar" class="font-semibold">Ordenar por</label>
                    <select id="ordenar" x-model="sortBy" class="h-11 pl-3 pr-9 bg-white border border-te-rule rounded text-sm focus:border-te-ink focus:ring-0">
                        <option value="relevance">Más recientes</option>
                        <option value="price-asc">Precio: menor a mayor</option>
                        <option value="price-desc">Precio: mayor a menor</option>
                        <option value="name">Nombre (A–Z)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <section class="bg-te-ground pb-24" aria-label="Productos">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-8" x-cloak>
            <template x-if="filteredProducts.length === 0">
                <div class="py-20 px-6 bg-white border border-te-line rounded-md text-center">
                    <x-icon name="package" class="w-10 h-10 mx-auto text-te-muted" />
                    <h2 class="mt-4 font-wide text-2xl font-extrabold">No encontramos productos</h2>
                    <p class="mt-2 text-base text-te-muted">Prueba con otra palabra, otra categoría o sin filtro de precio.</p>
                    <div class="mt-7 flex flex-wrap justify-center gap-3">
                        <button type="button" @click="activeCategory = 'Todos'; searchQuery = ''; minPrice = null; maxPrice = null" class="te-btn te-btn-line">Quitar filtros</button>
                        <a href="https://wa.me/5350994365?text={{ rawurlencode('Hola, busco un producto que no encuentro en la tienda.') }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go">
                            <x-icon name="message-circle" class="w-5 h-5" />
                            Preguntar por WhatsApp
                        </a>
                    </div>
                </div>
            </template>

            <template x-if="filteredProducts.length > 0">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    <template x-for="product in sortedProducts" :key="product.id">
                        <a :href="'/tienda/producto/' + product.slug" class="group flex flex-col h-full bg-white border border-te-line rounded-md overflow-hidden no-underline text-te-ink transition-[border-color,box-shadow] duration-300 hover:border-te-ink hover:shadow-[0_18px_40px_-24px_rgba(20,22,19,0.45)]">
                            <div class="relative aspect-[4/3] bg-te-ground overflow-hidden">
                                <template x-if="product.image_url">
                                    <img :src="product.image_url" :alt="product.name" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.04]" />
                                </template>
                                <template x-if="!product.image_url">
                                    <div class="absolute inset-0 grid place-items-center text-te-muted" aria-hidden="true">
                                        <x-icon name="package" class="w-10 h-10" />
                                    </div>
                                </template>
                                <template x-if="product.badge">
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-te-ink text-white text-xs font-bold" x-text="product.badge"></span>
                                </template>
                            </div>
                            <div class="flex flex-col flex-1 p-5">
                                <h2 class="text-base font-semibold leading-snug line-clamp-2" x-text="product.name"></h2>
                                <p class="mt-1 text-sm text-te-muted" x-text="product.categoryName"></p>
                                <div class="mt-auto pt-5 flex flex-wrap items-end justify-between gap-x-3 gap-y-2">
                                    <div class="flex items-baseline gap-2 tabular">
                                        <span class="text-xl font-extrabold" x-text="'$' + Number(product.price).toFixed(2)"></span>
                                        <template x-if="product.original_price != null">
                                            <span class="text-sm text-te-muted line-through" x-text="'$' + Number(product.original_price).toFixed(2)"></span>
                                        </template>
                                    </div>
                                    <span class="inline-flex items-center gap-1 text-sm font-semibold text-te-green-ink group-hover:underline">
                                        Ver
                                        <x-icon name="arrow-right" class="w-4 h-4" />
                                    </span>
                                </div>
                            </div>
                        </a>
                    </template>
                </div>
            </template>
        </div>
    </section>

    <section class="bg-te-dark text-te-ground" aria-labelledby="tienda-ayuda">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 py-16 flex flex-wrap items-center justify-between gap-8">
            <div class="max-w-[620px]">
                <h2 id="tienda-ayuda" class="font-wide font-extrabold text-[clamp(1.5rem,3vw,2.25rem)] leading-tight">¿Buscas algo que no está aquí?</h2>
                <p class="mt-3 text-base leading-relaxed text-te-dark-muted">Escríbenos y te decimos si lo tenemos o si lo podemos conseguir. Llevamos tu pedido a domicilio en Santa Clara.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/5350994365?text={{ rawurlencode('Hola, quiero consultar precios y disponibilidad de un producto.') }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go">
                    <x-icon name="message-circle" class="w-5 h-5" />
                    Escribir por WhatsApp
                </a>
                <a href="{{ url('/servicio-domicilio') }}" class="te-btn te-btn-dark">Servicio a domicilio</a>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    function catalog(products, categories, initialSearch) {
        return {
            products: products,
            categories: categories,
            activeCategory: 'Todos',
            searchQuery: initialSearch || '',
            minPrice: null,
            maxPrice: null,
            sortBy: 'relevance',

            get filteredProducts() {
                const query = this.searchQuery.toLowerCase();
                return this.products.filter(p => {
                    const price = Number(p.price);
                    const matchCategory = this.activeCategory === 'Todos' || p.categoryName === this.activeCategory;
                    const matchSearch = p.name.toLowerCase().includes(query) ||
                        (p.description && p.description.toLowerCase().includes(query));
                    const matchMin = this.minPrice === null || this.minPrice === '' || price >= this.minPrice;
                    const matchMax = this.maxPrice === null || this.maxPrice === '' || price <= this.maxPrice;

                    return matchCategory && matchSearch && matchMin && matchMax;
                });
            },

            get sortedProducts() {
                const filtered = [...this.filteredProducts];
                switch (this.sortBy) {
                    case 'price-asc': return filtered.sort((a, b) => Number(a.price) - Number(b.price));
                    case 'price-desc': return filtered.sort((a, b) => Number(b.price) - Number(a.price));
                    case 'name': return filtered.sort((a, b) => a.name.localeCompare(b.name));
                    default: return filtered;
                }
            }
        }
    }
</script>
@endpush

@props(['productsJson' => '[]', 'categories' => null, 'searchQuery' => ''])

@php
    $priceRanges = [
        ['label' => 'Hasta $100', 'min' => null, 'max' => 100],
        ['label' => '$100–500', 'min' => 100, 'max' => 500],
        ['label' => '$500–1000', 'min' => 500, 'max' => 1000],
        ['label' => 'Más de $1000', 'min' => 1000, 'max' => null],
    ];
@endphp

{{-- @json escapes quotes and apostrophes as "/', so request input cannot close the attribute or the JS string. --}}
<div x-data='catalog(@json($productsJson), @json($categories), @json((string) $searchQuery), @json($priceRanges))'
     @keydown.escape.window="drawer = false">
    <section class="te-mat pt-header" aria-labelledby="tienda-title">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-10 pb-9">
            <h1 id="tienda-title" class="font-wide font-extrabold text-[clamp(2.25rem,5vw,3.75rem)] leading-[1] tracking-[-0.025em]">Equipos nuevos para tu casa.</h1>
            <p class="mt-4 max-w-[36em] text-lg leading-relaxed text-te-muted">Electrodomésticos, línea blanca, energía solar y más. Compras en línea y te lo llevamos a casa en Santa Clara.</p>
        </div>
        <div class="te-ruler" aria-hidden="true"></div>
    </section>

    <div class="bg-te-ground">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-8 pb-24">
            {{-- Phone and tablet: the panel opens as a full-screen sheet. --}}
            <div class="lg:hidden flex items-center justify-between gap-3 mb-5">
                <button type="button" class="te-btn te-btn-line" @click="drawer = true" aria-controls="tienda-filtros" :aria-expanded="drawer.toString()">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                    Filtros
                    <span x-show="activeFilters.length > 0" x-cloak class="tabular min-w-[22px] h-[22px] px-1.5 rounded-full bg-te-green text-te-ink text-xs font-bold grid place-items-center" x-text="activeFilters.length"></span>
                </button>
                <span class="text-sm text-te-muted tabular" x-text="resultLabel"></span>
            </div>

            <div class="flex flex-wrap items-start gap-8">
                <aside id="tienda-filtros" aria-label="Búsqueda y filtros"
                       :class="drawer ? '!block fixed inset-0 z-[60] overflow-y-auto bg-te-ground p-5' : ''"
                       class="hidden lg:block lg:sticky lg:top-[96px] lg:flex-[0_0_288px] w-full lg:w-[288px]">
                    <div class="bg-white border border-te-line rounded-md">
                        <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-te-line">
                            <h2 class="font-wide text-base font-extrabold tracking-[0.02em]">Filtrar</h2>
                            <div class="flex items-center gap-1">
                                <button type="button" x-show="activeFilters.length > 0" x-cloak @click="clearAll()" class="min-h-[40px] px-2 text-sm font-semibold text-te-green-ink underline underline-offset-4">Limpiar todo</button>
                                <button type="button" x-show="drawer" x-cloak @click="drawer = false" aria-label="Cerrar filtros" class="grid place-items-center w-10 h-10 rounded border border-te-rule bg-white">
                                    <x-icon name="x" class="w-[18px] h-[18px]" />
                                </button>
                            </div>
                        </div>

                        <div class="p-5 border-b border-te-line">
                            <label for="tienda-buscar" class="block mb-2 text-sm font-bold">Buscar</label>
                            <div class="relative">
                                <x-icon name="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-te-muted pointer-events-none" />
                                <input id="tienda-buscar" type="search" x-model="searchQuery" placeholder="Ej.: lavadora, panel solar"
                                       class="w-full h-12 pl-11 pr-3 bg-white border border-te-rule rounded text-[15px] text-te-ink placeholder:text-te-muted focus:border-te-ink focus:ring-0" />
                            </div>
                        </div>

                        <div class="px-3 py-5 border-b border-te-line">
                            <h3 class="mx-2 mb-2.5 text-sm font-bold">Categoría</h3>
                            <div role="group" aria-label="Categoría" class="flex flex-col gap-0.5">
                                <template x-for="cat in categoryList" :key="cat.name">
                                    <button type="button" @click="activeCategory = cat.name" :aria-pressed="(activeCategory === cat.name).toString()"
                                            :class="activeCategory === cat.name ? 'bg-te-ink text-white font-semibold' : 'hover:bg-[#E9EBE5]'"
                                            class="w-full flex items-center justify-between gap-3 min-h-[44px] px-3 rounded text-[15px] text-left">
                                        <span x-text="cat.name"></span>
                                        <span class="text-[13px] tabular" :class="activeCategory === cat.name ? 'text-[#C9CDC3]' : 'text-te-muted'" x-text="cat.count"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="p-5 border-b border-te-line">
                            <h3 class="mb-3 text-sm font-bold">Precio</h3>
                            <div class="flex flex-wrap gap-2 mb-3.5">
                                <template x-for="range in priceRanges" :key="range.label">
                                    <button type="button" @click="toggleRange(range)" :aria-pressed="isRange(range).toString()"
                                            :class="isRange(range) ? 'bg-te-green-tint border-te-green-ink text-[#1D4A17] font-semibold' : 'bg-white border-te-rule hover:border-te-ink'"
                                            class="min-h-[40px] px-3 rounded-full border text-sm tabular" x-text="range.label"></button>
                                </template>
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label for="precio-min" class="block mb-1.5 text-[13px] text-te-muted">Desde $</label>
                                    <input id="precio-min" type="number" min="0" inputmode="decimal" x-model.number="minPrice" placeholder="0"
                                           class="w-full h-12 px-3 bg-white border border-te-rule rounded text-[15px] tabular focus:border-te-ink focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />
                                </div>
                                <div>
                                    <label for="precio-max" class="block mb-1.5 text-[13px] text-te-muted">Hasta $</label>
                                    <input id="precio-max" type="number" min="0" inputmode="decimal" x-model.number="maxPrice" placeholder="Sin límite"
                                           class="w-full h-12 px-3 bg-white border border-te-rule rounded text-[15px] tabular focus:border-te-ink focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />
                                </div>
                            </div>
                        </div>

                        <div class="px-5 pt-3 pb-4">
                            <h3 class="mt-2 mb-1 text-sm font-bold">Mostrar solo</h3>
                            <label class="flex items-center gap-3 min-h-[44px] text-[15px] cursor-pointer">
                                <input type="checkbox" x-model="inStockOnly" class="w-5 h-5 rounded-sm border-te-rule text-te-green-ink focus:ring-te-green">
                                Disponibles ahora
                            </label>
                            <label class="flex items-center gap-3 min-h-[44px] text-[15px] cursor-pointer">
                                <input type="checkbox" x-model="onSaleOnly" class="w-5 h-5 rounded-sm border-te-rule text-te-green-ink focus:ring-te-green">
                                En oferta
                            </label>
                        </div>

                        <div x-show="drawer" x-cloak class="px-5 py-4 border-t border-te-line">
                            <button type="button" @click="drawer = false" class="te-btn te-btn-go w-full" x-text="'Ver ' + resultLabel"></button>
                        </div>
                    </div>

                    <div class="mt-4 px-5 py-4 border border-dashed border-te-rule rounded-md">
                        <p class="text-[15px]">¿No encuentras lo que buscas?</p>
                        <a href="https://wa.me/5350901787?text={{ rawurlencode('Hola, busco un producto que no encuentro en la tienda.') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 min-h-[44px] text-[15px] font-semibold text-te-green-ink underline-offset-4 hover:underline">
                            Pregúntanos por WhatsApp
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </aside>

                <section class="flex-[999_1_560px] min-w-0" aria-label="Productos">
                    <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 pb-4 border-b-2 border-te-ink">
                        <p class="text-[15px] tabular" aria-live="polite"><strong class="font-extrabold" x-text="sortedProducts.length"></strong> <span x-text="sortedProducts.length === 1 ? 'producto' : 'productos'"></span></p>
                        <div class="flex items-center gap-2.5 text-sm">
                            <label for="ordenar" class="font-semibold">Ordenar por</label>
                            <select id="ordenar" x-model="sortBy" class="h-11 pl-3 pr-9 bg-white border border-te-rule rounded text-sm focus:border-te-ink focus:ring-0">
                                <option value="relevance">Más recientes</option>
                                <option value="price-asc">Precio: menor a mayor</option>
                                <option value="price-desc">Precio: mayor a menor</option>
                                <option value="name">Nombre (A–Z)</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="activeFilters.length > 0" x-cloak class="flex flex-wrap items-center gap-2 pt-3.5">
                        <template x-for="filter in activeFilters" :key="filter.key">
                            <button type="button" @click="filter.remove()" :aria-label="'Quitar filtro ' + filter.label"
                                    class="inline-flex items-center gap-2 min-h-[36px] pl-3 pr-2 rounded-full bg-te-ink text-white text-sm">
                                <span x-text="filter.label"></span>
                                <x-icon name="x" class="w-4 h-4" />
                            </button>
                        </template>
                    </div>

                    <div class="pt-5" x-cloak>
                        <template x-if="sortedProducts.length === 0">
                            <div class="py-16 px-6 bg-white border border-te-line rounded-md text-center">
                                <x-icon name="package" class="w-10 h-10 mx-auto text-te-muted" />
                                <h2 class="mt-4 font-wide text-2xl font-extrabold">No encontramos productos</h2>
                                <p class="mt-2 text-base text-te-muted">Prueba con otra palabra, otra categoría o quita algún filtro.</p>
                                <button type="button" @click="clearAll()" class="mt-7 te-btn te-btn-line">Quitar filtros</button>
                            </div>
                        </template>

                        <template x-if="sortedProducts.length > 0">
                            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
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
                                            <template x-if="Number(product.stock) <= 0">
                                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white border border-te-rule text-te-muted text-xs font-semibold">Agotado</span>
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
            </div>
        </div>
    </div>

    <section class="bg-te-dark text-te-ground" aria-labelledby="tienda-ayuda">
        <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 py-16 flex flex-wrap items-center justify-between gap-8">
            <div class="max-w-[620px]">
                <h2 id="tienda-ayuda" class="font-wide font-extrabold text-[clamp(1.5rem,3vw,2.25rem)] leading-tight">¿Buscas algo que no está aquí?</h2>
                <p class="mt-3 text-base leading-relaxed text-te-dark-muted">Escríbenos y te decimos si lo tenemos o si lo podemos conseguir. Llevamos tu pedido a domicilio en Santa Clara.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="https://wa.me/5350901787?text={{ rawurlencode('Hola, quiero consultar precios y disponibilidad de un producto.') }}" target="_blank" rel="noopener noreferrer" class="te-btn te-btn-go">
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
    function catalog(products, categories, initialSearch, priceRanges) {
        const ALL = 'Todas';
        const money = (n) => '$' + Number(n).toLocaleString('en-US');
        const blank = (v) => v === null || v === '' || Number.isNaN(Number(v));

        return {
            products: products,
            categories: categories,
            priceRanges: priceRanges,
            activeCategory: ALL,
            searchQuery: initialSearch || '',
            minPrice: null,
            maxPrice: null,
            inStockOnly: false,
            onSaleOnly: false,
            sortBy: 'relevance',
            drawer: false,

            init() {
                // Lock the page behind the full-screen filter sheet on phones.
                this.$watch('drawer', (open) => { document.body.style.overflow = open ? 'hidden' : ''; });
            },

            // Every filter except the category, so category counts show what each choice would return.
            matchesOtherFilters(p) {
                const query = this.searchQuery.trim().toLowerCase();
                const price = Number(p.price);
                if (query && !(p.name.toLowerCase().includes(query) || (p.description && p.description.toLowerCase().includes(query)))) return false;
                if (!blank(this.minPrice) && price < Number(this.minPrice)) return false;
                if (!blank(this.maxPrice) && price > Number(this.maxPrice)) return false;
                if (this.inStockOnly && Number(p.stock) <= 0) return false;
                if (this.onSaleOnly && p.original_price == null) return false;
                return true;
            },

            get baseProducts() {
                return this.products.filter((p) => this.matchesOtherFilters(p));
            },

            get filteredProducts() {
                return this.baseProducts.filter((p) => this.activeCategory === ALL || p.categoryName === this.activeCategory);
            },

            get categoryList() {
                const base = this.baseProducts;
                const names = [ALL, ...this.categories.map((c) => c.name)];
                return names.map((name) => ({
                    name: name,
                    count: name === ALL ? base.length : base.filter((p) => p.categoryName === name).length,
                }));
            },

            get sortedProducts() {
                const filtered = [...this.filteredProducts];
                switch (this.sortBy) {
                    case 'price-asc': return filtered.sort((a, b) => Number(a.price) - Number(b.price));
                    case 'price-desc': return filtered.sort((a, b) => Number(b.price) - Number(a.price));
                    case 'name': return filtered.sort((a, b) => a.name.localeCompare(b.name));
                    default: return filtered;
                }
            },

            get resultLabel() {
                const n = this.sortedProducts.length;
                return n + (n === 1 ? ' producto' : ' productos');
            },

            isRange(range) {
                const min = blank(this.minPrice) ? null : Number(this.minPrice);
                const max = blank(this.maxPrice) ? null : Number(this.maxPrice);
                return min === range.min && max === range.max;
            },

            toggleRange(range) {
                if (this.isRange(range)) {
                    this.minPrice = null;
                    this.maxPrice = null;
                } else {
                    this.minPrice = range.min;
                    this.maxPrice = range.max;
                }
            },

            get activeFilters() {
                const filters = [];
                if (this.searchQuery.trim()) filters.push({ key: 'q', label: '“' + this.searchQuery.trim() + '”', remove: () => { this.searchQuery = ''; } });
                if (this.activeCategory !== ALL) filters.push({ key: 'cat', label: this.activeCategory, remove: () => { this.activeCategory = ALL; } });
                if (!blank(this.minPrice) || !blank(this.maxPrice)) {
                    const from = blank(this.minPrice) ? '$0' : money(this.minPrice);
                    const to = blank(this.maxPrice) ? 'sin límite' : money(this.maxPrice);
                    filters.push({ key: 'price', label: from + ' – ' + to, remove: () => { this.minPrice = null; this.maxPrice = null; } });
                }
                if (this.inStockOnly) filters.push({ key: 'stock', label: 'Disponibles', remove: () => { this.inStockOnly = false; } });
                if (this.onSaleOnly) filters.push({ key: 'sale', label: 'En oferta', remove: () => { this.onSaleOnly = false; } });
                return filters;
            },

            clearAll() {
                this.searchQuery = '';
                this.activeCategory = ALL;
                this.minPrice = null;
                this.maxPrice = null;
                this.inStockOnly = false;
                this.onSaleOnly = false;
            },
        };
    }
</script>
@endpush

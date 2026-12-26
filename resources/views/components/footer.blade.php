<footer class="bg-te-dark text-[#C9CDC3] border-t border-te-dark-line">
    <div class="max-w-page mx-auto px-5 md:px-8 lg:px-12 pt-[72px] pb-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)_minmax(0,1.4fr)] gap-12 lg:gap-10">
            <div class="max-w-[400px]">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 min-h-[44px] no-underline" aria-label="Tecnoelectronica SURL, inicio">
                    <x-logo-mark :size="36" variant="flat" class="shrink-0" />
                    <span class="flex flex-col leading-none">
                        <span class="font-wide text-base font-extrabold tracking-[0.06em] text-te-ground">TECNOELECTRONICA</span>
                        <span class="mt-[5px] text-[11px] font-bold tracking-[0.24em] text-te-green-soft">SURL</span>
                    </span>
                </a>
                <p class="mt-5 text-[15px] leading-relaxed text-te-dark-muted">Reparación de PC e impresoras Epson EcoTank, y paneles solares llave en mano en Santa Clara, Villa Clara, Cuba.</p>
                <p class="mt-4 text-[15px] leading-relaxed text-te-dark-muted">Calle Cuba No. 367, Sur, entre Carretera Central y Serafín Sánchez.</p>
            </div>

            <nav aria-label="Secciones">
                <h2 class="text-sm font-bold text-te-green-soft mb-3">Explorar</h2>
                <ul class="flex flex-col">
                    <li><a href="{{ url('/') }}#reparaciones" class="inline-block py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline">Reparaciones</a></li>
                    <li><a href="{{ url('/') }}#solar" class="inline-block py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline">Paneles solares</a></li>
                    <li><a href="{{ url('/quienes-somos') }}" class="inline-block py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline">Quiénes somos</a></li>
                </ul>
            </nav>

            <nav aria-label="Información legal">
                <h2 class="text-sm font-bold text-te-green-soft mb-3">Información legal</h2>
                <ul class="flex flex-col">
                    <li><a href="{{ url('/terminos-y-condiciones') }}" class="inline-block py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline">Términos y condiciones</a></li>
                    <li><a href="{{ url('/condiciones-de-venta') }}" class="inline-block py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline">Condiciones de venta</a></li>
                    <li><a href="{{ url('/politica-de-devoluciones') }}" class="inline-block py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline">Política de devoluciones</a></li>
                </ul>
            </nav>

            <div>
                <h2 class="text-sm font-bold text-te-green-soft mb-3">Contacto</h2>
                <ul class="flex flex-col tabular">
                    <li><a href="https://wa.me/5350901787" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline"><x-icon name="message-circle" class="w-4 h-4 text-te-green-soft" />+53 5090 1787</a></li>
                    <li><a href="mailto:tecnoelectronicasurl@gmail.com" class="inline-flex items-center gap-2 py-1.5 text-[15px] text-[#E4E7DF] no-underline hover:underline [overflow-wrap:anywhere]"><x-icon name="mail" class="w-4 h-4 text-te-green-soft shrink-0" />tecnoelectronicasurl@gmail.com</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-14 pt-6 border-t border-te-dark-line flex flex-wrap items-center justify-between gap-4">
            <p class="text-[13px] text-te-dark-muted">&copy; {{ date('Y') }} Tecnoelectronica SURL. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

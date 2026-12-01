@props([
    'src',
    'mobileSrc' => null,
    'alt',
    'caption' => 'Piezas reales del taller',
    // Pass true when the proof sits in the first viewport.
    'eager' => false,
])

{{-- A photo framed as a print proof: crop marks, registration targets and a CMYK control strip. Meant for dark backgrounds. --}}
<figure {{ $attributes->merge(['class' => 'm-0 p-[30px]']) }}>
    <div class="relative">
        <span class="te-crop top-0 -left-[30px] w-5 h-px" aria-hidden="true"></span>
        <span class="te-crop -top-[30px] left-0 w-px h-5" aria-hidden="true"></span>
        <span class="te-crop top-0 -right-[30px] w-5 h-px" aria-hidden="true"></span>
        <span class="te-crop -top-[30px] right-0 w-px h-5" aria-hidden="true"></span>
        <span class="te-crop bottom-0 -left-[30px] w-5 h-px" aria-hidden="true"></span>
        <span class="te-crop -bottom-[30px] left-0 w-px h-5" aria-hidden="true"></span>
        <span class="te-crop bottom-0 -right-[30px] w-5 h-px" aria-hidden="true"></span>
        <span class="te-crop -bottom-[30px] right-0 w-px h-5" aria-hidden="true"></span>
        @foreach (['-top-7 left-1/2 -ml-[9px]', 'top-1/2 -left-7 -mt-[9px]', 'top-1/2 -right-7 -mt-[9px]'] as $position)
            <svg viewBox="0 0 20 20" width="18" height="18" aria-hidden="true" class="absolute {{ $position }}" fill="none" stroke="#8E968A" stroke-width="1"><circle cx="10" cy="10" r="5.5"/><path d="M10 0v20M0 10h20"/></svg>
        @endforeach
        <picture>
            @if ($mobileSrc)
                <source media="(max-width: 640px)" srcset="{{ $mobileSrc }}">
            @endif
            <img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" class="block w-full aspect-[16/9] object-cover">
        </picture>
    </div>
    <figcaption class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 mt-[18px] mx-2 sm:mx-10">
        <span class="flex gap-0.5" aria-hidden="true">
            @foreach (['#00A3D9', '#E0218A', '#FFD400', '#F2F3EF', '#7FD1EC', '#EF90C4', '#FFE97F', '#2E3192', '#ED1C24', '#00A651'] as $swatch)
                <span class="block w-3.5 h-3.5" style="background: {{ $swatch }}"></span>
            @endforeach
        </span>
        <span class="text-xs font-semibold tracking-[0.14em] uppercase text-[#8E968A]">{{ $caption }}</span>
    </figcaption>
</figure>

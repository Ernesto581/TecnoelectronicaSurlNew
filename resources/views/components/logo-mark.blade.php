@props([
    // Rendered height in px; the width follows the mark's 8:7 aspect ratio.
    // Leave it null to size the mark with CSS.
    'size' => null,
    // 'outlined' reproduces the brand asset (green fill with its dark outline).
    // 'flat' is the one-colour version for large sizes on dark surfaces.
    'variant' => 'outlined',
])

@php
    $green = '#46A040';
    $outline = '#2F3133';
    $flat = $variant === 'flat';

    // Each shape is [outer boundary, green fill inset 14 units for the outline].
    // The T sits above the 45-degree cut (x + y = 404); the E and the shared stem sit below it (x + y = 440).
    $pieces = [
        't' => [
            ['0,0 404,0 186,218 186,96 0,96', '14,14 370.2,14 200,184.2 200,82 14,82'],
        ],
        'e' => [
            ['440,0 576,0 576,96 344,96', '445.8,14 562,14 562,82 377.8,82'],
            ['186,254 290,150 290,504 186,504', '200,259.8 276,183.8 276,490 200,490'],
            ['306,204 576,204 576,300 306,300', '320,218 562,218 562,286 320,286'],
            ['306,408 576,408 576,504 306,504', '320,422 562,422 562,490 320,490'],
        ],
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'te-mark']) }} viewBox="0 0 576 504" @if ($size) width="{{ round($size * 8 / 7, 1) }}" height="{{ $size }}" @endif aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    @foreach ($pieces as $name => $shapes)
        <g class="te-mark__{{ $name }}">
            @foreach ($shapes as [$outer, $inner])
                {{-- pathLength lets the home intro trace each outline with a 0..1 dash. --}}
                <polygon points="{{ $outer }}" fill="{{ $flat ? $green : $outline }}" pathLength="1" />
                @unless ($flat)
                    <polygon points="{{ $inner }}" fill="{{ $green }}" />
                @endunless
            @endforeach
        </g>
    @endforeach
    {{-- Runs along the centre of the cut, edge to edge. Invisible unless a page animates it (see the home hero). --}}
    <line class="te-mark__spark" x1="422" y1="0" x2="186" y2="236" pathLength="1" />
</svg>

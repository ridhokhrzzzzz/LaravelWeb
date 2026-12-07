@props(['intensity' => 'normal'])

<canvas
    data-particle-constellation
    data-intensity="{{ $intensity }}"
    class="pointer-events-none fixed inset-0 z-0 h-full w-full"
    aria-hidden="true"
></canvas>

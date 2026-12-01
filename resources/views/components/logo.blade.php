@props(['light' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg class="size-10 shrink-0" viewBox="0 0 32 32" aria-hidden="true">
        <rect width="32" height="32" rx="8" fill="{{ $light ? '#122a52' : '#0b1e3d' }}"/>
        <polygon points="6.5,17 26,7.5 19,25.5 15,18.5" fill="#c9a227"/>
        <polyline points="15,18.5 26,7.5" stroke="{{ $light ? '#122a52' : '#0b1e3d' }}" stroke-width="1.4" fill="none" stroke-linecap="round"/>
    </svg>
    <span class="leading-none">
        <span class="block font-display text-[0.95rem] font-extrabold tracking-wide {{ $light ? 'text-white' : 'text-navy-900' }}">SAMEER TOURS</span>
        <span class="mt-1 block font-mono text-[0.62rem] font-medium tracking-[0.24em] {{ $light ? 'text-gold-400' : 'text-gold-600' }}">&amp; TRAVELS</span>
    </span>
</span>

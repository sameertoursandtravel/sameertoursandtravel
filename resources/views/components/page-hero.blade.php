@props(['eyebrow' => null, 'title', 'lead' => null, 'image' => null])

<section {{ $attributes->merge(['class' => 'on-dark relative isolate overflow-hidden bg-navy-950']) }}>
    @if ($image)
        <img src="{{ asset($image) }}" alt="" class="absolute inset-0 -z-10 size-full object-cover opacity-30" loading="eager" fetchpriority="high">
        <div class="absolute inset-0 -z-10 bg-linear-to-r from-navy-950 via-navy-950/85 to-navy-950/40"></div>
    @else
        <div class="absolute inset-0 -z-10 opacity-[0.07]" style="background-image:radial-gradient(circle at 1px 1px,#fff 1px,transparent 0);background-size:28px 28px"></div>
    @endif
    <div class="wrap py-16 sm:py-20 lg:py-24">
        <div class="max-w-3xl">
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            <h1 class="mt-3 font-display text-[2.1rem] font-extrabold leading-[1.1] text-white sm:text-[2.9rem]">{{ $title }}</h1>
            @if ($lead)
                <p class="mt-5 max-w-2xl text-[1.02rem] leading-relaxed text-white/70">{{ $lead }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</section>

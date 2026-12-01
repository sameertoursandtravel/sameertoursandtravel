@php $site = config('site'); @endphp
<x-layouts.app title="Success Stories" description="Candidate journeys, departures and testimonials from Sameer Tours & Travels, Trivandrum.">
    <x-page-hero eyebrow="Success Stories" title="Journeys that begin in Kerala" lead="Every placement starts with a conversation. Here is where our candidates are heading." image="images/scene-kerala.svg" />

    @if (count($site['stories']))
        <section class="section bg-white">
            <div class="wrap">
                <div class="max-w-2xl"><p class="eyebrow">In their words</p><h2 class="h-section mt-3">Candidate stories</h2></div>
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($site['stories'] as $s)
                        <figure class="card overflow-hidden">
                            @if (! empty($s['image']))<img src="{{ asset($s['image']) }}" alt="{{ $s['caption'] ?? '' }}" loading="lazy" class="aspect-[4/3] w-full object-cover">@endif
                            <figcaption class="p-6">
                                <p class="font-display text-[1.02rem] font-bold text-navy-900">{{ $s['name'] ?? '' }}</p>
                                <p class="mt-1 text-[0.85rem] text-ink-600">{{ $s['caption'] ?? '' }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (count($site['testimonials']))
        <section class="section bg-grey-100">
            <div class="wrap grid gap-6 md:grid-cols-3">
                @foreach ($site['testimonials'] as $t)
                    <figure class="card p-7">
                        <blockquote class="text-[0.95rem] leading-relaxed text-ink-700">&ldquo;{{ $t['quote'] }}&rdquo;</blockquote>
                        <figcaption class="mt-5 border-t border-dashed border-grey-300 pt-4"><span class="block font-display text-[0.95rem] font-bold">{{ $t['name'] }}</span><span class="text-[0.8rem] text-ink-500">{{ $t['role'] }}</span></figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section bg-white">
        <div class="wrap">
            <div class="max-w-2xl"><p class="eyebrow">Where we place candidates</p><h2 class="h-section mt-3">Our destinations</h2></div>
            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                @foreach ($site['countries'] as $c)
                    <article class="card overflow-hidden">
                        <img src="{{ asset($c['image']) }}" width="800" height="600" alt="Illustration representing {{ $c['name'] }}" loading="lazy" class="aspect-[16/9] w-full object-cover">
                        <div class="p-7"><h3 class="font-display text-[1.25rem] font-bold">{{ $c['flag'] }} {{ $c['name'] }}</h3><p class="mt-2 text-[0.92rem] leading-relaxed text-ink-600">{{ $c['text'] }}</p>
                            <a href="{{ route('vacancies', ['country' => $c['name']]) }}" class="mt-5 inline-flex items-center gap-2 text-[0.9rem] font-semibold text-navy-900 hover:text-gold-600">See {{ $c['name'] }} openings <x-icon name="arrow-right" class="size-4" /></a></div>
                    </article>
                @endforeach
            </div>
            @unless (count($site['stories']))
                <div class="mt-12 rounded-2xl border border-gold-500/30 bg-gold-50 p-8 text-center">
                    <h2 class="font-display text-[1.3rem] font-bold text-navy-900">See departures as they happen</h2>
                    <p class="mx-auto mt-2 max-w-xl text-[0.93rem] text-ink-700">We share candidate departures, visa approvals and job updates, with each candidate's permission, on our WhatsApp Channel.</p>
                    <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn btn-wa mt-5"><x-icon name="whatsapp" class="size-5" /> Join WhatsApp Channel</a>
                </div>
            @endunless
        </div>
    </section>

    <x-cta-band title="Write your own story" text="Start with a free conversation about the roles that suit you.">
        <a href="{{ route('contact') }}" class="btn btn-gold">Contact Us</a>
    </x-cta-band>
</x-layouts.app>

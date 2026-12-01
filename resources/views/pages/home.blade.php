@php
    $site = config('site');
    $serviceCount = count($site['services']['recruitment']) + count($site['services']['documentation']);
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($site['faqs'])->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ])->all(),
    ];
    $highlights = [
        $site['services']['recruitment'][0],
        $site['services']['recruitment'][3],
        $site['services']['recruitment'][6],
        $site['services']['documentation'][1],
        $site['services']['documentation'][2],
        $site['services']['documentation'][4],
    ];
@endphp

<x-layouts.app>
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    </x-slot:head>

    {{-- ============ HERO ============ --}}
    <section class="on-dark relative isolate overflow-hidden bg-navy-950">
        <div class="absolute inset-0 -z-10 opacity-[0.07]" style="background-image:radial-gradient(circle at 1px 1px,#fff 1px,transparent 0);background-size:28px 28px"></div>
        <div class="absolute -right-40 -top-40 -z-10 size-[34rem] rounded-full bg-navy-700/40 blur-3xl"></div>

        <div class="wrap grid items-center gap-14 py-16 sm:py-20 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10 lg:py-28">
            <div>
                <p class="eyebrow">RA Licence No. {{ $site['ra_licence'] }}</p>
                <h1 class="mt-4 font-display text-[2.4rem] font-extrabold leading-[1.06] text-white sm:text-[3.1rem] lg:text-[3.5rem]">
                    Your Trusted Overseas Recruitment <span class="text-gold-400">Partner</span>
                </h1>
                <p class="mt-6 max-w-lg text-[1.05rem] leading-relaxed text-white/70">
                    Connecting Skilled Professionals with Global Career Opportunities. From registration and documentation to visa guidance and departure, our team is with you at every step.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="{{ route('vacancies') }}" class="btn btn-gold">Current Vacancies <x-icon name="arrow-right" class="size-4" /></a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light">Contact Us</a>
                    <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn text-white/85 hover:text-white">
                        <x-icon name="whatsapp" class="size-5 text-wa" /> Join WhatsApp Channel
                    </a>
                </div>

                <ul class="mt-12 grid max-w-lg grid-cols-2 gap-x-6 gap-y-3 text-[0.85rem] text-white/70">
                    @foreach (['Licensed Recruitment Agency', 'Israel & Armenia placements', 'Complete documentation support', 'Interview preparation'] as $point)
                        <li class="flex items-center gap-2.5"><x-icon name="check" class="size-4 shrink-0 text-gold-400" stroke="2.2" />{{ $point }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="relative mx-auto w-full max-w-xl">
                <div class="overflow-hidden rounded-3xl border border-white/10 shadow-lift">
                    <img src="{{ asset('images/scene-airport.svg') }}" width="800" height="600" alt="Illustration of an aircraft departing above an airport terminal at night" class="aspect-[4/3] size-full object-cover" fetchpriority="high">
                </div>

                {{-- Boarding pass overlay --}}
                <div class="absolute -bottom-8 -left-2 w-[17.5rem] rounded-2xl bg-white p-5 text-navy-900 shadow-lift sm:-left-8 sm:w-72">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-[0.62rem] font-medium uppercase tracking-[0.2em] text-gold-600">Boarding pass</span>
                        <x-icon name="plane" class="size-4 text-navy-900" />
                    </div>
                    <div class="mt-3 flex items-end justify-between">
                        <div><p class="font-display text-2xl font-extrabold leading-none">TRV</p><p class="mt-1 text-[0.68rem] text-ink-500">Trivandrum</p></div>
                        <svg viewBox="0 0 90 20" class="mb-3 w-16" aria-hidden="true"><path d="M2 14 Q45 -8 88 14" fill="none" stroke="#c9a227" stroke-width="1.6" class="route-dash"/></svg>
                        <div class="text-right"><p class="font-display text-2xl font-extrabold leading-none">TLV<span class="text-ink-400">/</span>EVN</p><p class="mt-1 text-[0.68rem] text-ink-500">Israel / Armenia</p></div>
                    </div>
                    <div class="boarding-stub mt-4 pt-3 text-[0.68rem] text-ink-500">Registration &rarr; Verification &rarr; Interview &rarr; Visa &rarr; Departure</div>
                </div>

                <div class="absolute -right-2 top-6 hidden rounded-xl bg-navy-900/95 px-4 py-3 shadow-lift backdrop-blur sm:block">
                    <p class="font-mono text-[0.6rem] uppercase tracking-[0.18em] text-gold-400">Open positions</p>
                    <p class="mt-1 font-display text-2xl font-extrabold text-white">{{ $openCount }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ NUMBERS ============ --}}
    <section class="border-b border-grey-200 bg-white pt-20">
        <div class="wrap grid grid-cols-2 gap-8 pb-14 lg:grid-cols-4">
            @foreach ([
                [$openCount, 'Positions open now'],
                [count($site['countries']), 'Destination countries'],
                [$serviceCount, 'Support services'],
                [count($site['process']), 'Clear steps to departure'],
            ] as [$number, $label])
                <div class="reveal">
                    <p class="font-display text-[2.4rem] font-extrabold leading-none text-navy-900 sm:text-[2.9rem]"><span data-counter="{{ $number }}">{{ $number }}</span></p>
                    <p class="mt-2 text-[0.85rem] text-ink-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============ WHY CHOOSE ============ --}}
    <section class="section bg-white">
        <div class="wrap">
            <div class="max-w-2xl">
                <p class="eyebrow">Why Choose Sameer</p>
                <h2 class="h-section mt-3">A recruitment process built on transparency</h2>
                <p class="mt-4 text-[1rem] leading-relaxed text-ink-600">Moving abroad for work is a big decision. We keep every step clear, documented and professionally managed so you can focus on your future.</p>
            </div>

            <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($site['why'] as $item)
                    <div class="card card-hover reveal p-7">
                        <div class="icon-disc"><x-icon :name="$item['icon']" class="size-5" /></div>
                        <h3 class="mt-5 font-display text-[1.08rem] font-bold">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-[0.9rem] leading-relaxed text-ink-600">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ DESTINATIONS ============ --}}
    <section class="section bg-grey-100">
        <div class="wrap">
            <div class="max-w-2xl">
                <p class="eyebrow">Destinations</p>
                <h2 class="h-section mt-3">Where we place candidates</h2>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                @foreach ($site['countries'] as $country)
                    <article class="card reveal overflow-hidden">
                        <div class="relative">
                            <img src="{{ asset($country['image']) }}" width="800" height="600" alt="Illustration representing {{ $country['name'] }}" loading="lazy" decoding="async" class="aspect-[16/9] w-full object-cover">
                            <span class="absolute left-5 top-5 inline-flex items-center gap-2 rounded-full bg-white/95 px-3.5 py-1.5 text-[0.8rem] font-semibold text-navy-900 shadow-card">
                                <span class="text-base leading-none" aria-hidden="true">{{ $country['flag'] }}</span> {{ $country['name'] }}
                            </span>
                        </div>
                        <div class="p-7">
                            <h3 class="font-display text-[1.3rem] font-bold">{{ $country['headline'] }}</h3>
                            <p class="mt-3 text-[0.92rem] leading-relaxed text-ink-600">{{ $country['text'] }}</p>
                            <div class="mt-5 flex flex-wrap gap-1.5">
                                @foreach ($country['tags'] as $tag)
                                    <span class="rounded-full bg-grey-100 px-3 py-1 text-[0.72rem] font-medium text-ink-600">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('vacancies', ['country' => $country['name']]) }}" class="mt-6 inline-flex items-center gap-2 text-[0.9rem] font-semibold text-navy-900 hover:text-gold-600">
                                View {{ $country['name'] }} vacancies <x-icon name="arrow-right" class="size-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ CURRENT OPENINGS ============ --}}
    <section class="section bg-white">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-5">
                <div class="max-w-2xl">
                    <p class="eyebrow">Current Openings</p>
                    <h2 class="h-section mt-3">Roles open for application</h2>
                    @if ($lastUpdated)
                        <p class="mt-3 inline-flex items-center gap-2 font-mono text-[0.72rem] uppercase tracking-wider text-ink-500">
                            <span class="size-2 rounded-full bg-stamp"></span> Last updated {{ $lastUpdated->format('j F Y') }}
                        </p>
                    @endif
                </div>
                <a href="{{ route('vacancies') }}" class="btn btn-outline">View all vacancies <x-icon name="arrow-right" class="size-4" /></a>
            </div>

            @if ($featured->isNotEmpty())
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featured as $vacancy)
                        <x-vacancy-card :vacancy="$vacancy" class="reveal" />
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-2xl border border-dashed border-grey-300 bg-grey-50 p-10 text-center">
                    <p class="font-display text-lg font-bold text-navy-900">New openings are being prepared</p>
                    <p class="mx-auto mt-2 max-w-md text-[0.92rem] text-ink-600">Join our WhatsApp Channel to be the first to hear when vacancies are published.</p>
                </div>
            @endif

            <p class="mt-8 text-[0.8rem] leading-relaxed text-ink-500">Vacancies are subject to employer selection, interview and visa approval. Registration does not guarantee a job offer.</p>
        </div>
    </section>

    {{-- ============ PROCESS ============ --}}
    <section class="section on-dark relative isolate overflow-hidden bg-navy-950">
        <div class="absolute inset-0 -z-10 opacity-[0.06]" style="background-image:radial-gradient(circle at 1px 1px,#fff 1px,transparent 0);background-size:28px 28px"></div>
        <div class="wrap">
            <div class="max-w-2xl">
                <p class="eyebrow">Our Process</p>
                <h2 class="h-section mt-3 text-white">Six checkpoints, one journey</h2>
                <p class="mt-4 text-[1rem] leading-relaxed text-white/65">Every candidate follows the same clear route. Like a boarding pass, each step is completed before you move to the next.</p>
            </div>

            <ol class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($site['process'] as $i => $step)
                    <li class="reveal rounded-2xl border border-white/10 bg-white/[0.04] p-7 transition hover:border-gold-500/40 hover:bg-white/[0.07]">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-[0.72rem] font-medium tracking-[0.18em] text-gold-400">STEP {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="flex size-10 items-center justify-center rounded-full border border-gold-500/40 text-gold-400"><x-icon :name="$step['icon']" class="size-[1.15rem]" /></span>
                        </div>
                        <h3 class="mt-5 font-display text-[1.15rem] font-bold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2.5 text-[0.88rem] leading-relaxed text-white/65">{{ $step['text'] }}</p>
                        <ul class="mt-5 space-y-2 border-t border-dashed border-white/15 pt-4">
                            @foreach ($step['points'] as $point)
                                <li class="flex items-start gap-2.5 text-[0.8rem] text-white/70"><x-icon name="check" class="mt-0.5 size-3.5 shrink-0 text-gold-400" stroke="2.4" />{{ $point }}</li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============ SERVICES PREVIEW ============ --}}
    <section class="section bg-white">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-5">
                <div class="max-w-2xl">
                    <p class="eyebrow">Services</p>
                    <h2 class="h-section mt-3">Recruitment and paperwork, under one roof</h2>
                </div>
                <a href="{{ route('services') }}" class="btn btn-outline">All {{ $serviceCount }} services <x-icon name="arrow-right" class="size-4" /></a>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($highlights as $service)
                    <div class="card card-hover reveal flex gap-4 p-6">
                        <div class="icon-disc"><x-icon :name="$service['icon']" class="size-5" /></div>
                        <div>
                            <h3 class="font-display text-[1rem] font-bold leading-snug">{{ $service['title'] }}</h3>
                            <p class="mt-1.5 text-[0.86rem] leading-relaxed text-ink-600">{{ $service['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ DOCUMENTS + SAFETY ============ --}}
    <section class="section bg-grey-100">
        <div class="wrap grid gap-8 lg:grid-cols-2">
            <div class="card reveal p-8 sm:p-10">
                <div class="icon-disc"><x-icon name="folder" class="size-5" /></div>
                <h2 class="mt-5 font-display text-[1.5rem] font-bold">Documents you will typically need</h2>
                <p class="mt-2 text-[0.92rem] text-ink-600">Exact requirements depend on the role and country. We confirm your list at registration and help you with any missing paperwork.</p>
                <ul class="mt-6 space-y-3">
                    @foreach ($site['documents'] as $doc)
                        <li class="flex items-start gap-3 text-[0.92rem] text-ink-700"><x-icon name="check" class="mt-0.5 size-[1.05rem] shrink-0 text-gold-600" stroke="2.2" />{{ $doc }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="reveal rounded-2xl border border-gold-500/30 bg-gold-50 p-8 sm:p-10">
                <div class="flex size-11 items-center justify-center rounded-full bg-gold-500 text-navy-950"><x-icon name="shield" class="size-5" /></div>
                <h2 class="mt-5 font-display text-[1.5rem] font-bold">Recruit safely: protect yourself</h2>
                <p class="mt-2 text-[0.92rem] text-ink-700">Overseas job fraud is common. Whichever agency you use, follow these checks.</p>
                <ul class="mt-6 space-y-4 text-[0.92rem] text-ink-700">
                    <li class="flex gap-3"><span class="mt-0.5 font-mono text-[0.7rem] font-medium text-gold-600">01</span><span><strong class="text-navy-900">Verify the licence.</strong> Our RA Licence No. is {{ $site['ra_licence'] }}. You can check any agent on the Government of India eMigrate portal.</span></li>
                    <li class="flex gap-3"><span class="mt-0.5 font-mono text-[0.7rem] font-medium text-gold-600">02</span><span><strong class="text-navy-900">Get a receipt.</strong> Ask for an official receipt for every payment and keep it safe.</span></li>
                    <li class="flex gap-3"><span class="mt-0.5 font-mono text-[0.7rem] font-medium text-gold-600">03</span><span><strong class="text-navy-900">Be wary of guarantees.</strong> No honest agency can guarantee a visa, a job or a salary.</span></li>
                    <li class="flex gap-3"><span class="mt-0.5 font-mono text-[0.7rem] font-medium text-gold-600">04</span><span><strong class="text-navy-900">Visit or call the office.</strong> We are at Statue, Trivandrum, and happy to meet you in person.</span></li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ============ STORIES ============ --}}
    <section class="section bg-white">
        <div class="wrap">
            <div class="max-w-2xl">
                <p class="eyebrow">Candidate Stories</p>
                <h2 class="h-section mt-3">From registration to departure</h2>
            </div>

            @if (count($site['testimonials']))
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @foreach ($site['testimonials'] as $t)
                        <figure class="card reveal p-7">
                            <blockquote class="text-[0.95rem] leading-relaxed text-ink-700">&ldquo;{{ $t['quote'] }}&rdquo;</blockquote>
                            <figcaption class="mt-5 border-t border-dashed border-grey-300 pt-4">
                                <span class="block font-display text-[0.95rem] font-bold text-navy-900">{{ $t['name'] }}</span>
                                <span class="text-[0.8rem] text-ink-500">{{ $t['role'] }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="card reveal mt-12 grid overflow-hidden lg:grid-cols-2">
                    <img src="{{ asset('images/scene-kerala.svg') }}" width="800" height="600" alt="Illustration of Kerala backwaters at sunset" loading="lazy" decoding="async" class="aspect-[4/3] size-full object-cover lg:aspect-auto">
                    <div class="flex flex-col justify-center p-8 sm:p-12">
                        <p class="eyebrow">Journeys that start in Kerala</p>
                        <h3 class="mt-3 font-display text-[1.5rem] font-bold leading-snug">Visa approvals, airport send-offs and first days abroad</h3>
                        <p class="mt-4 text-[0.95rem] leading-relaxed text-ink-600">Photos and video stories from candidates we have supported are shared with their consent. Follow our WhatsApp Channel to see new departures as they happen.</p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('success-stories') }}" class="btn btn-navy">See success stories</a>
                            <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn btn-outline">Follow on WhatsApp</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ============ FAQ ============ --}}
    <section class="section bg-grey-100">
        <div class="wrap grid gap-12 lg:grid-cols-[0.8fr_1.2fr]">
            <div>
                <p class="eyebrow">FAQ</p>
                <h2 class="h-section mt-3">Questions candidates ask us</h2>
                <p class="mt-4 text-[0.98rem] leading-relaxed text-ink-600">Can't find your answer? Call us or send an enquiry and a member of our team will respond.</p>
                <a href="{{ route('contact') }}" class="btn btn-navy mt-7">Ask our team</a>
            </div>
            <x-faq :items="$site['faqs']" />
        </div>
    </section>

    {{-- ============ WHATSAPP CTA ============ --}}
    <section class="bg-gold-500">
        <div class="wrap flex flex-col items-start justify-between gap-7 py-14 md:flex-row md:items-center">
            <div class="max-w-2xl">
                <h2 class="font-display text-[1.7rem] font-extrabold leading-tight text-navy-950 sm:text-[2.1rem]">Never miss a new overseas opening</h2>
                <p class="mt-2 text-[1rem] text-navy-950/75">Join our WhatsApp Channel for the latest overseas job updates, delivered straight to your phone.</p>
            </div>
            <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn bg-navy-950 px-7 py-4 text-white hover:bg-navy-800">
                <x-icon name="whatsapp" class="size-5 text-wa" /> Join WhatsApp Channel
            </a>
        </div>
    </section>
</x-layouts.app>

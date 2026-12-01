@php $site = config('site'); @endphp
<x-layouts.app title="About Us" description="Sameer Tours & Travels is a licensed overseas recruitment consultancy in Trivandrum, Kerala. RA Licence No. {{ $site['ra_licence'] }}.">
    <x-page-hero eyebrow="About Us" title="A licensed recruitment partner, based in Kerala" lead="We help skilled workers from Kerala and across India find genuine overseas opportunities, and guide them through every document and every step." image="images/scene-kerala.svg" />

    <section class="section bg-white">
        <div class="wrap grid gap-12 lg:grid-cols-[1.1fr_0.9fr]">
            <div>
                <p class="eyebrow">Who we are</p>
                <h2 class="h-section mt-3">Overseas recruitment, done properly</h2>
                <div class="mt-6 space-y-4 text-[1rem] leading-relaxed text-ink-600">
                    <p>Sameer Tours &amp; Travels is an overseas recruitment and travel consultancy located at Statue, Trivandrum. We connect job seekers with employers abroad, currently in Israel and Armenia, and support them with the documentation, interview preparation, visa guidance and travel arrangements that a move abroad requires.</p>
                    <p>Many of the problems candidates face come from unclear information and unlicensed agents. We aim to be the opposite: clear about requirements, open about process and honest about what we can and cannot promise.</p>
                    <p>We do not guarantee jobs, visas or salaries. Selection depends on the employer, and visas are decided by the authorities. What we do guarantee is professional guidance and careful handling of your documents.</p>
                </div>
            </div>

            <aside class="rounded-2xl border border-gold-500/40 bg-gold-50 p-8">
                <div class="flex size-12 items-center justify-center rounded-full bg-navy-900 text-gold-400"><x-icon name="certificate" class="size-6" /></div>
                <p class="mt-5 font-mono text-[0.7rem] uppercase tracking-[0.2em] text-gold-600">Recruitment Agency Licence</p>
                <p class="mt-2 break-all font-display text-[1.35rem] font-extrabold text-navy-900">{{ $site['ra_licence'] }}</p>
                <p class="mt-4 text-[0.88rem] leading-relaxed text-ink-700">We display our licence number openly. You can verify any recruiting agent on the Government of India eMigrate portal before paying or handing over documents.</p>
            </aside>
        </div>
    </section>

    <section class="section bg-grey-100">
        <div class="wrap">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="card p-8 sm:p-10">
                    <p class="eyebrow">Our mission</p>
                    <p class="mt-4 font-display text-[1.35rem] font-bold leading-snug text-navy-900">To connect skilled professionals with global career opportunities through a transparent, ethical and well-supported process.</p>
                </div>
                <div class="card p-8 sm:p-10">
                    <p class="eyebrow">Our vision</p>
                    <p class="mt-4 font-display text-[1.35rem] font-bold leading-snug text-navy-900">To be the overseas recruitment consultancy in Kerala that candidates and their families trust first.</p>
                </div>
            </div>

            <div class="mt-14 max-w-2xl"><p class="eyebrow">Our values</p><h2 class="h-section mt-3">What we hold ourselves to</h2></div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($site['values'] as $v)
                    <div class="card card-hover p-7">
                        <div class="icon-disc"><x-icon :name="$v['icon']" class="size-5" /></div>
                        <h3 class="mt-5 font-display text-[1.05rem] font-bold">{{ $v['title'] }}</h3>
                        <p class="mt-2 text-[0.88rem] leading-relaxed text-ink-600">{{ $v['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="wrap grid items-center gap-10 lg:grid-cols-2">
            <img src="{{ asset('images/scene-airport.svg') }}" width="800" height="600" alt="Illustration of an aircraft departing at night" loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover shadow-card">
            <div>
                <p class="eyebrow">Visit us</p>
                <h2 class="h-section mt-3">Talk to us in person</h2>
                <p class="mt-4 text-[1rem] leading-relaxed text-ink-600">Before you commit to any agency, meet them. Our office is at {{ $site['address']['line'] }}, {{ $site['address']['region'] }}. Bring your passport and certificates and we will tell you honestly which openings suit you.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-gold">Get directions &amp; contact</a>
                    <a href="tel:{{ $site['phones'][0]['tel'] }}" class="btn btn-outline">Call {{ $site['phones'][0]['display'] }}</a>
                </div>
            </div>
        </div>
    </section>

    <x-cta-band title="Ready to start your overseas career?" text="See what is open right now and apply in minutes.">
        <a href="{{ route('vacancies') }}" class="btn btn-gold">Current Vacancies</a>
    </x-cta-band>
</x-layouts.app>

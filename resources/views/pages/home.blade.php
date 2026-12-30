@php $site = config('site'); @endphp
<x-layouts.app
    title="Home"
    :description="($site['name'] ?? 'Sameer Tours & Travels').' — '.($site['tagline'] ?? 'Empowering Global Careers Since 2003').'. RA Licence No. '.($site['ra_licence'] ?? '4008/RAJ/PER/1000+/3/6216/2003').'.'"
>
    {{-- Hero Section with Recruitment Visual --}}
    <section class="on-dark relative isolate overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-[#0c2340]">
        <div class="absolute inset-0 -z-10 opacity-[0.08]" style="background-image:radial-gradient(circle at 1px 1px,#fff 1px,transparent 0);background-size:28px 28px"></div>
        <div class="absolute -right-24 -top-24 -z-10 size-96 rounded-full bg-gold-400/10 blur-3xl"></div>

        <div class="wrap grid items-center gap-12 py-16 lg:grid-cols-[1.15fr_0.85fr] lg:py-24">
            <div>
                <div class="inline-flex flex-wrap items-center gap-2 rounded-full border border-gold-400/35 bg-gold-400/10 px-4 py-1.5 font-mono text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-gold-300">
                    <span>MEA Licensed</span>
                    <span class="text-white/40">&bull;</span>
                    <span>RA {{ $site['ra_licence'] ?? '4008/RAJ/PER/1000+/3/6216/2003' }}</span>
                </div>

                <h1 class="mt-6 font-display text-[2.4rem] font-extrabold leading-[1.08] tracking-tight text-white sm:text-[3.35rem]">
                    Empowering global careers since <span class="text-gold-400">2003</span>
                </h1>

                <p class="mt-5 max-w-2xl text-[1.05rem] leading-relaxed text-white/80">
                    Government-authorized overseas recruitment consultancy in Trivandrum, Kerala—connecting skilled and semi-skilled Indian talent with verified employers across Europe, the Middle East, and beyond.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="{{ route('services') }}#vacancies"
                       class="inline-flex items-center justify-center rounded-xl bg-gold-400 px-6 py-3.5 text-[0.92rem] font-bold text-navy-950 shadow-sm transition hover:bg-gold-300">
                        Current Vacancies
                    </a>

                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-white/40 bg-white/10 px-6 py-3.5 text-[0.92rem] font-bold text-white backdrop-blur transition hover:border-gold-300 hover:bg-white/20">
                        Send Enquiry
                    </a>

                    <a href="{{ $site['whatsapp_channel'] ?? 'https://whatsapp.com/channel/0029VbBhfPx47XeJhhDYV026' }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#25D366] px-5 py-3.5 text-[0.92rem] font-bold text-white shadow-sm transition hover:bg-[#1ebe5d]">
                        <x-icon name="whatsapp" class="size-5" /> Join WhatsApp Channel
                    </a>
                </div>

                {{-- Trust Metrics --}}
                <dl class="mt-10 grid grid-cols-3 gap-4 border-t border-white/15 pt-6 text-white">
                    <div>
                        <dt class="font-mono text-[0.68rem] uppercase tracking-wider text-white/60">Legacy</dt>
                        <dd class="mt-1 font-display text-xl font-extrabold text-gold-400 sm:text-2xl">20+ Years</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[0.68rem] uppercase tracking-wider text-white/60">Regions</dt>
                        <dd class="mt-1 font-display text-xl font-extrabold text-white sm:text-2xl">EU &amp; Gulf</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[0.68rem] uppercase tracking-wider text-white/60">Support</dt>
                        <dd class="mt-1 font-display text-xl font-extrabold text-white sm:text-2xl">Loan Aid*</dd>
                    </div>
                </dl>
            </div>

            {{-- Recruitment Visual Frame --}}
            <div class="relative">
                <div class="overflow-hidden rounded-3xl border border-gold-400/30 bg-navy-900 shadow-2xl">
                    <img
                        src="{{ asset('images/hero-recruitment.jpg') }}"
                        alt="Overseas recruitment consultation and global career guidance at Sameer Tours & Travels"
                        class="h-[24rem] w-full object-cover sm:h-[28rem]"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div class="hidden h-[24rem] w-full flex-col justify-between bg-gradient-to-br from-navy-800 via-navy-900 to-navy-950 p-8 sm:h-[28rem]">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-gold-400/15 px-3.5 py-1 font-mono text-xs font-bold uppercase tracking-wider text-gold-300">
                                Global Placement Desk
                            </span>
                            <span class="font-mono text-xs text-white/60">Trivandrum, Kerala</span>
                        </div>
                        <div class="space-y-4">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-gold-300">Featured Benefit</p>
                                <p class="mt-1 font-display text-lg font-bold text-white">Loan Facility Available for Israel Carers</p>
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-xs text-white/80">
                                <div class="rounded-xl bg-white/5 p-3.5">
                                    <p class="font-bold text-white">Visa &amp; TRC Guidance</p>
                                    <p class="mt-0.5 text-white/65">Israel, Armenia &amp; Moldova</p>
                                </div>
                                <div class="rounded-xl bg-white/5 p-3.5">
                                    <p class="font-bold text-white">MEA Verified</p>
                                    <p class="mt-0.5 text-white/65">Transparent processing</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between rounded-2xl border border-white/15 bg-white/5 px-5 py-3.5 text-xs text-white/80 backdrop-blur">
                    <span>Capital Tower, Statue, Trivandrum</span>
                    <a href="{{ route('contact') }}" class="font-bold text-gold-400 hover:text-gold-300">Contact Us &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Current Vacancies Snapshot --}}
    <section class="section bg-grey-100">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Current Vacancies</p>
                    <h2 class="h-section mt-2">Openings ready for screening</h2>
                </div>
                <a href="{{ route('services') }}#vacancies" class="text-[0.9rem] font-bold text-navy-900 hover:text-gold-600">
                    Full service &amp; eligibility details &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                {{-- Israel --}}
                <div class="card flex flex-col justify-between border-2 border-gold-500/70 bg-white p-7">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.75rem] font-bold uppercase text-navy-900">Israel &middot; Carer</span>
                            <span class="rounded-full bg-gold-100 px-3 py-1 text-[0.72rem] font-extrabold text-gold-700">
                                Loan Facility Available
                            </span>
                        </div>
                        <p class="mt-3 font-display text-xl font-extrabold text-navy-950">2 Lakh – 2.5 Lakh</p>
                        <ul class="mt-4 space-y-2 text-[0.89rem] text-ink-700">
                            <li><strong>Age:</strong> 26–48 (Female) &middot; 27–44 (Male)</li>
                            <li><strong>Experience:</strong> 2 years carer experience</li>
                            <li><strong>Qualification:</strong> Minimum 10th pass</li>
                            <li><strong>Processing:</strong> 3–4 months</li>
                        </ul>
                    </div>
                    <a href="{{ route('contact') }}?type=Israel+Carer" class="btn btn-navy mt-6 w-full">Apply / Enquire</a>
                </div>

                {{-- Armenia --}}
                <div class="card flex flex-col justify-between bg-white p-7">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.75rem] font-bold uppercase text-navy-900">Armenia</span>
                            <span class="rounded-full bg-grey-100 px-3 py-1 text-[0.72rem] font-bold text-navy-900">
                                TRC in 45 Days
                            </span>
                        </div>
                        <p class="mt-1 text-[0.86rem] font-semibold text-gold-700">Warehouse, Drivers &amp; Kitchen Helper</p>
                        <p class="mt-2 font-display text-xl font-extrabold text-navy-950">55,000 – 80,000</p>
                        <ul class="mt-4 space-y-2 text-[0.89rem] text-ink-700">
                            <li><strong>Age:</strong> 20–52 (Male &amp; Female)</li>
                            <li><strong>Qualification:</strong> 10th pass</li>
                            <li><strong>Visa:</strong> 120-day business visit to TRC</li>
                            <li><strong>Processing:</strong> 1 month</li>
                        </ul>
                    </div>
                    <a href="{{ route('contact') }}?type=Armenia+Vacancies" class="btn btn-navy mt-6 w-full">Apply / Enquire</a>
                </div>

                {{-- Moldova --}}
                <div class="card flex flex-col justify-between bg-white p-7">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.75rem] font-bold uppercase text-navy-900">Moldova</span>
                            <span class="rounded-full bg-grey-100 px-3 py-1 text-[0.72rem] font-bold text-navy-900">
                                TRC in 1 Month
                            </span>
                        </div>
                        <p class="mt-1 text-[0.86rem] font-semibold text-gold-700">Food Delivery Drivers</p>
                        <p class="mt-2 font-display text-xl font-extrabold text-navy-950">600 – 1,200 Euro</p>
                        <ul class="mt-4 space-y-2 text-[0.89rem] text-ink-700">
                            <li><strong>Age:</strong> 25–40 (Male only)</li>
                            <li><strong>TRC:</strong> In 1 month</li>
                            <li><strong>Processing:</strong> 45 days</li>
                        </ul>
                    </div>
                    <a href="{{ route('contact') }}?type=Moldova+Food+Delivery+Driver" class="btn btn-navy mt-6 w-full">Apply / Enquire</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Bottom CTA Band --}}
    <section class="bg-navy-950 py-14 text-white on-dark">
        <div class="wrap flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-[1.7rem] font-extrabold tracking-tight text-white">
                    20+ years of MEA-compliant overseas recruitment
                </h2>
                <p class="mt-1.5 text-[0.95rem] text-white/75">
                    Visit our Trivandrum office or contact our advisors for eligibility checks and documentation support.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('about') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-gold-400 px-5 py-3 text-[0.9rem] font-bold text-navy-950 transition hover:bg-gold-300">
                    About Us
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-white/40 bg-white/10 px-5 py-3 text-[0.9rem] font-bold text-white transition hover:border-gold-300 hover:bg-white/20">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>

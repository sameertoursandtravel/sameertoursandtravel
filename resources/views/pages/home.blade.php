@php $site = config('site'); @endphp
<x-layouts.app
    title="Home"
    :description="$site['name'].' — '.$site['tagline'].'. RA Licence No. '.$site['ra_licence'].'.'"
>
    <section class="on-dark relative isolate overflow-hidden bg-navy-950">
        <div class="absolute inset-0 -z-10 opacity-[0.07]" style="background-image:radial-gradient(circle at 1px 1px,#fff 1px,transparent 0);background-size:28px 28px"></div>
        <div class="wrap py-20 sm:py-24">
            <div class="max-w-3xl">
                <p class="font-mono text-[0.74rem] uppercase tracking-[0.2em] text-gold-400">
                    Licensed by Ministry of External Affairs &middot; RA {{ $site['ra_licence'] }}
                </p>
                <h1 class="mt-4 font-display text-[2.3rem] font-extrabold leading-tight text-white sm:text-[3.2rem]">
                    Empowering global careers since <span class="text-gold-400">2003</span>
                </h1>
                <p class="mt-4 text-[1.05rem] leading-relaxed text-white/75">
                    Government-authorized overseas recruitment consultancy in Trivandrum, Kerala, connecting skilled and semi-skilled talent with employers across Europe, the Middle East, and beyond.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('services') }}#vacancies" class="btn btn-gold">Current Vacancies</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline border-white/25 text-white hover:bg-white/10">Send Enquiry</a>
                    <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn btn-wa">
                        <x-icon name="whatsapp" class="size-5" /> Join WhatsApp Channel
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-grey-100">
        <div class="wrap">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Current Vacancies</p>
                    <h2 class="h-section mt-2">Openings ready for screening</h2>
                </div>
                <a href="{{ route('services') }}#vacancies" class="text-[0.9rem] font-semibold text-navy-900 hover:text-gold-600">
                    Full service &amp; eligibility details &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                <div class="card flex flex-col justify-between border-2 border-gold-500/60 p-7">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.75rem] font-bold uppercase text-navy-900">Israel &middot; Carer</span>
                            <span class="rounded-full bg-gold-100 px-3 py-1 text-[0.72rem] font-extrabold text-gold-700">
                                Loan Facility Available
                            </span>
                        </div>
                        <p class="mt-3 font-display text-lg font-extrabold text-navy-950">2 Lakh – 2.5 Lakh</p>
                        <ul class="mt-4 space-y-2 text-[0.89rem] text-ink-700">
                            <li><strong>Age:</strong> 26–48 (Female) &middot; 27–44 (Male)</li>
                            <li><strong>Experience:</strong> 2 years carer experience</li>
                            <li><strong>Qualification:</strong> Minimum 10th pass</li>
                            <li><strong>Processing:</strong> 3–4 months</li>
                        </ul>
                    </div>
                    <a href="{{ route('contact') }}?type=Israel+Carer" class="btn btn-navy mt-6 w-full">Apply / Enquire</a>
                </div>

                <div class="card flex flex-col justify-between p-7">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.75rem] font-bold uppercase text-navy-900">Armenia</span>
                            <span class="rounded-full bg-grey-100 px-3 py-1 text-[0.72rem] font-bold text-navy-900">
                                TRC in 45 Days
                            </span>
                        </div>
                        <p class="mt-1 text-[0.86rem] font-semibold text-gold-700">Warehouse, Drivers &amp; Kitchen Helper</p>
                        <p class="mt-2 font-display text-lg font-extrabold text-navy-950">55,000 – 80,000</p>
                        <ul class="mt-4 space-y-2 text-[0.89rem] text-ink-700">
                            <li><strong>Age:</strong> 20–52 (Male &amp; Female)</li>
                            <li><strong>Qualification:</strong> 10th pass</li>
                            <li><strong>Visa:</strong> 120-day business visit to TRC</li>
                            <li><strong>Processing:</strong> 1 month</li>
                        </ul>
                    </div>
                    <a href="{{ route('contact') }}?type=Armenia+Vacancies" class="btn btn-navy mt-6 w-full">Apply / Enquire</a>
                </div>

                <div class="card flex flex-col justify-between p-7">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.75rem] font-bold uppercase text-navy-900">Moldova</span>
                            <span class="rounded-full bg-grey-100 px-3 py-1 text-[0.72rem] font-bold text-navy-900">
                                TRC in 1 Month
                            </span>
                        </div>
                        <p class="mt-1 text-[0.86rem] font-semibold text-gold-700">Food Delivery Drivers</p>
                        <p class="mt-2 font-display text-lg font-extrabold text-navy-950">600 – 1,200 Euro</p>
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

    <x-cta-band
        title="20+ years of MEA-compliant overseas recruitment"
        text="Visit our Trivandrum office or send an enquiry to speak with an advisor."
    >
        <a href="{{ route('about') }}" class="btn btn-gold">About Us</a>
        <a href="{{ route('contact') }}" class="btn btn-outline border-white/25 text-white hover:bg-white/10">Contact Us</a>
    </x-cta-band>
</x-layouts.app>

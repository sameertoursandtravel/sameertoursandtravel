@php $site = config('site'); $mapQ = urlencode($site['map_query']); @endphp
<x-layouts.app title="Contact Us" description="Contact Sameer Tours & Travels, Statue, Trivandrum, Kerala. Call +91 79076 54764 or send an enquiry. RA Licence No. {{ $site['ra_licence'] }}.">
    <x-page-hero eyebrow="Contact Us" title="Let's talk about your next step" lead="Call, message or visit us. Or send an enquiry below with your resume and we will get back to you." />

    <section class="section bg-grey-100">
        <div class="wrap grid items-start gap-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div class="space-y-5">
                <div class="card p-7">
                    <h2 class="font-display text-[1.2rem] font-bold">Our office</h2>
                    <ul class="mt-5 space-y-5 text-[0.93rem] text-ink-700">
                        <li class="flex gap-3.5"><span class="icon-disc shrink-0"><x-icon name="map-pin" class="size-5" /></span><span>{{ $site['address']['line'] }}<br>{{ $site['address']['locality'] }}, {{ $site['address']['region'] }}, {{ $site['address']['country'] }}</span></li>
                        @foreach ($site['phones'] as $p)
                            <li class="flex gap-3.5"><span class="icon-disc shrink-0"><x-icon name="phone" class="size-5" /></span><a href="tel:{{ $p['tel'] }}" class="self-center font-semibold hover:text-gold-600">{{ $p['display'] }}</a></li>
                        @endforeach
                        <li class="flex gap-3.5"><span class="icon-disc shrink-0"><x-icon name="mail" class="size-5" /></span><span class="self-center"><a href="mailto:{{ $site['emails']['general'] }}" class="font-semibold hover:text-gold-600">{{ $site['emails']['general'] }}</a><br><a href="mailto:{{ $site['emails']['careers'] }}" class="hover:text-gold-600">{{ $site['emails']['careers'] }}</a></span></li>
                        <li class="flex gap-3.5"><span class="icon-disc shrink-0"><x-icon name="clock" class="size-5" /></span><span>@foreach ($site['hours'] as $h)<span class="block"><strong>{{ $h['days'] }}:</strong> {{ $h['time'] }}</span>@endforeach</span></li>
                    </ul>
                    <p class="mt-6 border-t border-dashed border-grey-300 pt-4 text-[0.8rem] text-ink-500">RA Licence No. <span class="font-mono">{{ $site['ra_licence'] }}</span></p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn btn-wa"><x-icon name="whatsapp" class="size-5" /> Join WhatsApp Channel</a>
                    @if ($site['whatsapp_chat'])
                        <a href="https://wa.me/{{ $site['whatsapp_chat'] }}" target="_blank" rel="noopener" class="btn btn-outline"><x-icon name="whatsapp" class="size-5 text-wa" /> Chat on WhatsApp</a>
                    @endif
                    <a href="tel:{{ $site['phones'][0]['tel'] }}" class="btn btn-navy"><x-icon name="phone" class="size-4" /> Call now</a>
                </div>
            </div>

            <div class="card p-7 sm:p-9">
                <h2 class="font-display text-[1.4rem] font-bold text-navy-900">Send an enquiry</h2>
                <p class="mb-6 mt-1.5 text-[0.9rem] text-ink-600">Fields marked * are required. Attaching a resume is optional.</p>
                <livewire:enquiry-form :vacancy-id="request()->integer('vacancy') ?: null" />
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="wrap py-14">
            <h2 class="font-display text-[1.4rem] font-bold text-navy-900">Find us</h2>
            <div class="mt-6 overflow-hidden rounded-2xl border border-grey-200 shadow-card">
                <iframe title="Map showing the Sameer Tours &amp; Travels office near Statue, Trivandrum" src="https://www.google.com/maps?q={{ $mapQ }}&output=embed" class="h-[22rem] w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query={{ $mapQ }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-[0.9rem] font-semibold text-navy-900 hover:text-gold-600">Open in Google Maps <x-icon name="arrow-right" class="size-4" /></a>
        </div>
    </section>
</x-layouts.app>

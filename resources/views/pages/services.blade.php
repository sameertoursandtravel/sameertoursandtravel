@php $site = config('site'); @endphp
<x-layouts.app title="Services" description="Overseas recruitment services and complete documentation support: CV preparation, interview training, visa guidance, PCC, apostille, attestation and more.">
    <x-page-hero eyebrow="Services" title="Everything you need for your move abroad" lead="Recruitment support and documentation services from the same team, so nothing falls between the cracks." />

    <section class="section bg-white">
        <div class="wrap">
            <div class="max-w-2xl"><p class="eyebrow">Recruitment services</p><h2 class="h-section mt-3">From first enquiry to departure</h2></div>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($site['services']['recruitment'] as $s)
                    <div class="card card-hover flex gap-4 p-6">
                        <div class="icon-disc"><x-icon :name="$s['icon']" class="size-5" /></div>
                        <div><h3 class="font-display text-[1rem] font-bold leading-snug">{{ $s['title'] }}</h3><p class="mt-1.5 text-[0.86rem] leading-relaxed text-ink-600">{{ $s['text'] }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-grey-100">
        <div class="wrap">
            <div class="max-w-2xl"><p class="eyebrow">Documentation services</p><h2 class="h-section mt-3">Paperwork handled under one roof</h2>
                <p class="mt-4 text-[1rem] leading-relaxed text-ink-600">Overseas employers and embassies are strict about documents. We guide you through each one and tell you exactly what is needed before you spend time or money.</p></div>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($site['services']['documentation'] as $s)
                    <div class="card card-hover p-6">
                        <div class="icon-disc"><x-icon :name="$s['icon']" class="size-5" /></div>
                        <h3 class="mt-4 font-display text-[0.98rem] font-bold leading-snug">{{ $s['title'] }}</h3>
                        <p class="mt-1.5 text-[0.83rem] leading-relaxed text-ink-600">{{ $s['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-8 text-[0.82rem] text-ink-500">Government fees, courier and third-party charges are separate from our service charges and are explained before you proceed. See our <a href="{{ route('fees') }}" class="underline hover:text-navy-900">Service &amp; Fee Policy</a>.</p>
        </div>
    </section>

    <x-cta-band title="Not sure which service you need?" text="Tell us your situation and we will point you to the right next step.">
        <a href="{{ route('contact') }}" class="btn btn-gold">Contact Us</a>
        <a href="{{ route('vacancies') }}" class="btn btn-outline-light">View Vacancies</a>
    </x-cta-band>
</x-layouts.app>

@php
    $site = config('site');
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'JobPosting',
        'title' => $vacancy->title,
        'description' => $vacancy->summary,
        'datePosted' => optional($vacancy->posted_at)->toDateString(),
        'employmentType' => 'FULL_TIME',
        'hiringOrganization' => ['@type' => 'Organization', 'name' => $site['name'], 'sameAs' => url('/')],
        'jobLocation' => ['@type' => 'Place', 'address' => ['@type' => 'PostalAddress', 'addressCountry' => $vacancy->country_code]],
        'identifier' => ['@type' => 'PropertyValue', 'name' => $site['name'], 'value' => $vacancy->reference_code],
    ];
@endphp
<x-layouts.app :title="$vacancy->title.' in '.$vacancy->country" :description="$vacancy->summary">
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    </x-slot:head>

    <section class="on-dark relative isolate overflow-hidden bg-navy-950">
        <div class="absolute inset-0 -z-10 opacity-[0.07]" style="background-image:radial-gradient(circle at 1px 1px,#fff 1px,transparent 0);background-size:28px 28px"></div>
        <div class="wrap py-14 sm:py-16">
            <a href="{{ route('vacancies') }}" class="inline-flex items-center gap-2 text-[0.85rem] text-white/60 hover:text-white"><x-icon name="arrow-left" class="size-4" /> All vacancies</a>
            <div class="mt-5 flex flex-wrap items-center gap-3 text-[0.82rem] text-white/70">
                <span class="text-lg" aria-hidden="true">{{ $vacancy->flag }}</span><span class="font-semibold text-white">{{ $vacancy->country }}</span>
                <span class="font-mono text-gold-400">{{ $vacancy->reference_code }}</span>
            </div>
            <h1 class="mt-3 font-display text-[2.1rem] font-extrabold leading-tight text-white sm:text-[2.8rem]">{{ $vacancy->title }}</h1>
            <p class="mt-4 max-w-2xl text-[1.02rem] leading-relaxed text-white/70">{{ $vacancy->summary }}</p>
        </div>
    </section>

    <section class="section bg-grey-100">
        <div class="wrap grid items-start gap-8 lg:grid-cols-[1.15fr_0.85fr]">
            <div class="space-y-6">
                <div class="card p-7 sm:p-9">
                    <h2 class="font-display text-[1.3rem] font-bold">About the role</h2>
                    <p class="mt-3 whitespace-pre-line text-[0.95rem] leading-relaxed text-ink-600">{{ $vacancy->description }}</p>

                    <dl class="mt-7 grid gap-4 border-t border-dashed border-grey-300 pt-6 sm:grid-cols-3">
                        <div><dt class="font-mono text-[0.66rem] uppercase tracking-wider text-ink-400">Country</dt><dd class="mt-1 text-[0.92rem] font-semibold text-navy-900">{{ $vacancy->country }}</dd></div>
                        <div><dt class="font-mono text-[0.66rem] uppercase tracking-wider text-ink-400">Category</dt><dd class="mt-1 text-[0.92rem] font-semibold text-navy-900">{{ $vacancy->category }}</dd></div>
                        <div><dt class="font-mono text-[0.66rem] uppercase tracking-wider text-ink-400">Language</dt><dd class="mt-1 text-[0.92rem] font-semibold text-navy-900">{{ $vacancy->english_level ?: 'Not specified' }}</dd></div>
                    </dl>
                </div>

                @if (! empty($vacancy->responsibilities))
                    <div class="card p-7 sm:p-9">
                        <h2 class="font-display text-[1.3rem] font-bold">Responsibilities</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach ($vacancy->responsibilities as $item)
                                <li class="flex gap-3 text-[0.93rem] text-ink-700"><x-icon name="check" class="mt-0.5 size-[1.05rem] shrink-0 text-gold-600" stroke="2.2" />{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (! empty($vacancy->requirements))
                    <div class="card p-7 sm:p-9">
                        <h2 class="font-display text-[1.3rem] font-bold">Requirements</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach ($vacancy->requirements as $item)
                                <li class="flex gap-3 text-[0.93rem] text-ink-700"><x-icon name="check" class="mt-0.5 size-[1.05rem] shrink-0 text-gold-600" stroke="2.2" />{{ $item }}</li>
                            @endforeach
                        </ul>
                        @if ($vacancy->trc_assistance)
                            <p class="mt-5 rounded-xl bg-gold-50 px-4 py-3 text-[0.88rem] text-ink-700">Temporary Residence Card (TRC) assistance is available for this role.</p>
                        @endif
                    </div>
                @endif

                <p class="text-[0.8rem] leading-relaxed text-ink-500">Selection is by the employer after interview, and the visa is subject to approval by the authorities. Applying does not guarantee a job offer.</p>
            </div>

            <aside class="card p-7 sm:p-8 lg:sticky lg:top-24" id="apply">
                <h2 class="font-display text-[1.3rem] font-bold text-navy-900">Apply for this role</h2>
                <p class="mb-6 mt-1.5 text-[0.88rem] text-ink-600">Fill in your details and our team will contact you.</p>
                <livewire:enquiry-form :vacancy-id="$vacancy->id" />
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section bg-white">
            <div class="wrap">
                <h2 class="h-section">More openings in {{ $vacancy->country }}</h2>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $r)<x-vacancy-card :vacancy="$r" />@endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>

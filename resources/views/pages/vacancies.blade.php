@php
    $site = config('site');
    $data = $vacancies->map(fn ($v) => [
        'id' => $v->id,
        'text' => mb_strtolower($v->title.' '.$v->country.' '.$v->category.' '.$v->summary),
        'country' => $v->country,
        'category' => $v->category,
    ])->values();
@endphp
<x-layouts.app title="Current Vacancies" description="Current overseas job vacancies in Israel and Armenia: caregivers, welders, electricians, CNC operators, warehouse and helper jobs. Apply online.">
    <x-page-hero eyebrow="Current Vacancies" title="Overseas jobs open for application" lead="Browse current openings in Israel and Armenia, then apply online in a couple of minutes.">
        @if ($lastUpdated)
            <p class="mt-5 inline-flex items-center gap-2 font-mono text-[0.72rem] uppercase tracking-wider text-white/60"><span class="size-2 rounded-full bg-stamp"></span> Last updated {{ $lastUpdated->format('j F Y') }}</p>
        @endif
    </x-page-hero>

    <section class="section bg-grey-100" id="search"
             x-data="{ q: new URLSearchParams(location.search).get('q') || '', country: new URLSearchParams(location.search).get('country') || '', category: '', items: @js($data),
                       get visible() { const t = this.q.trim().toLowerCase(); return this.items.filter(i => (!t || i.text.includes(t)) && (!this.country || i.country === this.country) && (!this.category || i.category === this.category)).map(i => i.id) },
                       show(id) { return this.visible.includes(id) } }">
        <div class="wrap">
            <div class="card grid gap-4 p-5 sm:grid-cols-[1.5fr_1fr_1fr] sm:p-6">
                <div>
                    <label for="q" class="field-label">Search</label>
                    <input id="q" type="search" x-model="q" placeholder="Job title, country or category" class="field">
                </div>
                <div>
                    <label for="f-country" class="field-label">Country</label>
                    <select id="f-country" x-model="country" class="field">
                        <option value="">All countries</option>
                        @foreach ($countries as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label for="f-cat" class="field-label">Category</label>
                    <select id="f-cat" x-model="category" class="field">
                        <option value="">All categories</option>
                        @foreach ($categories as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach
                    </select>
                </div>
            </div>

            <p class="mt-6 text-[0.85rem] text-ink-500" aria-live="polite"><span x-text="visible.length"></span> of {{ $vacancies->count() }} positions shown</p>

            <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($vacancies as $vacancy)
                    <div x-show="show({{ $vacancy->id }})" class="contents">
                        <x-vacancy-card :vacancy="$vacancy" />
                    </div>
                @endforeach
            </div>

            <div x-show="visible.length === 0" x-cloak class="mt-8 rounded-2xl border border-dashed border-grey-300 bg-white p-10 text-center">
                <p class="font-display text-lg font-bold text-navy-900">No matching vacancies</p>
                <p class="mt-2 text-[0.92rem] text-ink-600">Try a different search, or send us an enquiry and we will tell you when a suitable role opens.</p>
                <a href="{{ route('contact') }}" class="btn btn-navy mt-5">Send an enquiry</a>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl bg-navy-900 p-8 text-white on-dark">
                    <h2 class="font-display text-[1.3rem] font-bold">Get new vacancies on WhatsApp</h2>
                    <p class="mt-2 text-[0.92rem] text-white/65">Join our WhatsApp Channel for the latest overseas job updates.</p>
                    <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn btn-wa mt-5"><x-icon name="whatsapp" class="size-5" /> Join WhatsApp Channel</a>
                </div>
                <div class="card p-8">
                    <h2 class="font-display text-[1.3rem] font-bold text-navy-900">Before you apply</h2>
                    <p class="mt-2 text-[0.88rem] leading-relaxed text-ink-600">Vacancies are subject to employer selection, interview and visa approval. Applying does not guarantee a job offer. Never pay anyone who promises a guaranteed job, and always ask for an official receipt.</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>

@props(['vacancy'])

<article {{ $attributes->merge(['class' => 'card card-hover group relative flex h-full flex-col overflow-hidden']) }}>
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center justify-between gap-3">
            <span class="inline-flex items-center gap-2 text-[0.82rem] font-semibold text-navy-900">
                <span class="text-[1.15rem] leading-none" aria-hidden="true">{{ $vacancy->flag }}</span>
                {{ $vacancy->country }}
            </span>
            <span class="font-mono text-[0.68rem] tracking-wider text-ink-400">{{ $vacancy->reference_code }}</span>
        </div>

        <h3 class="mt-5 font-display text-[1.2rem] font-bold leading-snug text-navy-900">
            <a href="{{ route('vacancies.show', $vacancy) }}" class="after:absolute after:inset-0 focus-visible:outline-none">{{ $vacancy->title }}</a>
        </h3>
        <p class="mt-2.5 flex-1 text-[0.9rem] leading-relaxed text-ink-600">{{ $vacancy->summary }}</p>

        <div class="mt-5 flex flex-wrap gap-1.5">
            <span class="rounded-full bg-grey-100 px-2.5 py-1 text-[0.7rem] font-medium text-ink-600">{{ $vacancy->category }}</span>
            @if ($vacancy->trc_assistance)
                <span class="rounded-full bg-gold-100 px-2.5 py-1 text-[0.7rem] font-semibold text-gold-600">TRC assistance</span>
            @endif
        </div>
    </div>

    <div class="boarding-stub relative flex items-center justify-between gap-3 px-6 py-4">
        <span class="text-[0.75rem] text-ink-500">{{ $vacancy->english_level ?: 'On-the-job guidance' }}</span>
        <span class="inline-flex items-center gap-1.5 text-[0.85rem] font-semibold text-navy-900 transition group-hover:text-gold-600">
            Apply now <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-0.5" />
        </span>
    </div>
</article>

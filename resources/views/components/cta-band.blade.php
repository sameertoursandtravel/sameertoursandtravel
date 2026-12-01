@props(['title', 'text' => null])

<section class="on-dark bg-navy-900">
    <div class="wrap flex flex-col items-start justify-between gap-6 py-14 sm:flex-row sm:items-center">
        <div class="max-w-xl">
            <h2 class="font-display text-[1.5rem] font-bold leading-tight text-white sm:text-[1.8rem]">{{ $title }}</h2>
            @if ($text)
                <p class="mt-2 text-[0.95rem] text-white/65">{{ $text }}</p>
            @endif
        </div>
        <div class="flex flex-wrap gap-3">
            {{ $slot }}
        </div>
    </div>
</section>

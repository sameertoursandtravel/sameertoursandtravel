@props(['items'])

<div x-data="{ open: 0 }" class="divide-y divide-grey-200 overflow-hidden rounded-2xl border border-grey-200 bg-white shadow-card">
    @foreach ($items as $i => $faq)
        <div>
            <h3>
                <button type="button"
                        class="flex w-full items-center justify-between gap-4 px-5 py-5 text-left font-display text-[0.98rem] font-semibold leading-snug text-navy-900 sm:px-6"
                        x-on:click="open = open === {{ $i }} ? null : {{ $i }}"
                        x-bind:aria-expanded="(open === {{ $i }}).toString()">
                    <span>{{ $faq['q'] }}</span>
                    <span class="shrink-0 transition duration-200" x-bind:class="open === {{ $i }} ? 'rotate-180' : ''">
                        <x-icon name="chevron-down" class="size-5 text-gold-600" />
                    </span>
                </button>
            </h3>
            <div x-show="open === {{ $i }}" x-cloak x-transition.opacity class="px-5 pb-6 text-[0.93rem] leading-relaxed text-ink-600 sm:px-6">
                {{ $faq['a'] }}
            </div>
        </div>
    @endforeach
</div>

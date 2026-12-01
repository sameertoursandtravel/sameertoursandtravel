@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'noindex' => false,
])

@php
    $site = config('site');
    $pageTitle = $title ? $title.' | '.$site['name'] : $site['name'].' | Overseas Recruitment Consultancy, Trivandrum, Kerala';
    $pageDescription = $description ?: 'Licensed overseas recruitment and travel consultancy in Trivandrum, Kerala. Current job openings in Israel and Armenia, plus visa, documentation and departure support. RA Licence No. '.$site['ra_licence'].'.';
    $ogImage = asset($image ?: 'images/og-cover.png');

    $nav = [
        ['label' => 'Home', 'route' => 'home', 'match' => 'home'],
        ['label' => 'About Us', 'route' => 'about', 'match' => 'about'],
        ['label' => 'Services', 'route' => 'services', 'match' => 'services'],
        ['label' => 'Current Vacancies', 'route' => 'vacancies', 'match' => 'vacancies*'],
        ['label' => 'Success Stories', 'route' => 'success-stories', 'match' => 'success-stories'],
        ['label' => 'Contact Us', 'route' => 'contact', 'match' => 'contact'],
    ];

    $sameAs = array_values(array_filter(array_merge([$site['whatsapp_channel']], array_values($site['socials']))));

    $organisation = [
        '@context' => 'https://schema.org',
        '@type' => 'EmploymentAgency',
        'name' => $site['name'],
        'url' => url('/'),
        'logo' => asset('apple-touch-icon.png'),
        'image' => asset('images/og-cover.png'),
        'description' => 'Licensed overseas recruitment and travel consultancy placing candidates in Israel and Armenia, with visa, documentation and departure support.',
        'telephone' => $site['phones'][0]['tel'],
        'email' => $site['emails']['general'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $site['address']['line'],
            'addressLocality' => $site['address']['locality'],
            'addressRegion' => $site['address']['region'],
            'addressCountry' => 'IN',
        ],
        'areaServed' => ['Israel', 'Armenia'],
        'identifier' => [
            '@type' => 'PropertyValue',
            'name' => 'Recruitment Agency (RA) Licence No.',
            'value' => $site['ra_licence'],
        ],
        'sameAs' => $sameAs,
    ];

    $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="theme-color" content="#0b1e3d">
    <link rel="canonical" href="{{ url()->current() }}">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <script type="application/ld+json">{!! json_encode($organisation, $jsonFlags) !!}</script>
    {{ $head ?? '' }}

    <script>
        (function (d) {
            d.classList.add('js');
            try {
                if (!sessionStorage.getItem('smr_seen')) {
                    d.classList.add('preload');
                    sessionStorage.setItem('smr_seen', '1');
                }
            } catch (e) {}
            var t0 = Date.now();
            var done = function () {
                var p = d.getElementById('preloader');
                if (!d.classList.contains('preload') || !p) return;
                p.classList.add('is-hiding');
                setTimeout(function () { d.classList.remove('preload'); }, 500);
            };
            window.addEventListener('load', function () { setTimeout(done, Math.max(0, 900 - (Date.now() - t0))); });
            setTimeout(done, 3000);
        })(document.documentElement);
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-white">

    <div id="preloader" class="fixed inset-0 z-[100] items-center justify-center bg-navy-950" aria-hidden="true">
        <div class="flex flex-col items-center gap-6">
            <svg class="size-14" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="#122a52"/><polygon points="6.5,17 26,7.5 19,25.5 15,18.5" fill="#c9a227" class="preload-plane"/></svg>
            <p class="font-mono text-[0.7rem] font-medium uppercase tracking-[0.3em] text-gold-400">Sameer Tours &amp; Travels</p>
        </div>
    </div>

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[110] focus:rounded-lg focus:bg-navy-900 focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

    {{-- ============ HEADER ============ --}}
    <header data-site-header x-data="{ open: false }" x-on:keydown.escape.window="open = false"
            class="sticky top-0 z-50 border-b border-grey-200 bg-white/90 backdrop-blur-md transition-shadow [&.is-scrolled]:shadow-card">
        <div class="wrap flex h-[72px] items-center justify-between gap-6">
            <a href="{{ route('home') }}" aria-label="{{ $site['name'] }} - home"><x-logo /></a>

            <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
                @foreach ($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if ($active) aria-current="page" @endif
                       class="relative py-2 text-[0.88rem] font-medium transition {{ $active ? 'text-navy-900' : 'text-ink-600 hover:text-navy-900' }}">
                        {{ $item['label'] }}
                        @if ($active)
                            <span class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-gold-500"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <a href="{{ route('vacancies') }}#search" class="flex size-10 items-center justify-center rounded-full text-ink-600 transition hover:bg-grey-100 hover:text-navy-900" aria-label="Search vacancies">
                    <x-icon name="search" class="size-[1.15rem]" />
                </a>
                <a href="{{ route('contact') }}" class="btn btn-navy px-5 py-3">Enquire Now</a>
            </div>

            <button type="button" class="-mr-2 flex size-11 items-center justify-center rounded-lg text-navy-900 lg:hidden"
                    x-on:click="open = !open" x-bind:aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Toggle menu">
                <span x-show="!open"><x-icon name="menu" class="size-6" /></span>
                <span x-show="open" x-cloak><x-icon name="close" class="size-6" /></span>
            </button>
        </div>

        <div id="mobile-nav" x-show="open" x-cloak x-transition.opacity.duration.150ms class="border-t border-grey-200 bg-white lg:hidden">
            <nav class="wrap flex flex-col py-3" aria-label="Mobile">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center justify-between border-b border-grey-100 py-3.5 text-[0.98rem] font-medium {{ request()->routeIs($item['match']) ? 'text-navy-900' : 'text-ink-600' }}">
                        {{ $item['label'] }}
                        <x-icon name="arrow-right" class="size-4 text-gold-500" />
                    </a>
                @endforeach
                <div class="grid grid-cols-2 gap-3 py-4">
                    <a href="tel:{{ $site['phones'][0]['tel'] }}" class="btn btn-outline">Call us</a>
                    <a href="{{ route('contact') }}" class="btn btn-navy">Enquire Now</a>
                </div>
            </nav>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    {{-- ============ FOOTER ============ --}}
    <footer class="on-dark bg-navy-950 text-white">
        <div class="wrap grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-logo :light="true" />
                <p class="mt-5 max-w-sm text-[0.88rem] leading-relaxed text-white/60">
                    Licensed overseas recruitment and travel consultancy in Trivandrum, Kerala, guiding candidates from first enquiry to departure day.
                </p>
                <p class="mt-5 inline-block rounded-lg border border-gold-500/40 px-3 py-2 font-mono text-[0.7rem] leading-relaxed tracking-wider text-gold-400">
                    RA LICENCE NO.<br>{{ $site['ra_licence'] }}
                </p>
                @if (array_filter($site['socials']))
                    <div class="mt-6 flex gap-2">
                        @foreach ($site['socials'] as $network => $url)
                            @if ($url)
                                <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="flex size-10 items-center justify-center rounded-full border border-white/15 text-white/70 transition hover:border-gold-400 hover:text-gold-400">
                                    <x-icon :name="$network" class="size-[1.1rem]" />
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-2">
                <h2 class="eyebrow eyebrow-light text-white/45!">Explore</h2>
                <ul class="mt-5 space-y-3 text-[0.9rem] text-white/75">
                    @foreach ($nav as $item)
                        <li><a href="{{ route($item['route']) }}" class="transition hover:text-gold-400">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="eyebrow eyebrow-light text-white/45!">Contact</h2>
                <ul class="mt-5 space-y-3 text-[0.9rem] text-white/75">
                    <li class="flex gap-3"><x-icon name="map-pin" class="mt-0.5 size-[1.1rem] shrink-0 text-gold-400" /><span>{{ $site['name'] }}<br>{{ $site['address']['line'] }}, {{ $site['address']['region'] }}, {{ $site['address']['country'] }}</span></li>
                    @foreach ($site['phones'] as $phone)
                        <li class="flex gap-3"><x-icon name="phone" class="mt-0.5 size-[1.1rem] shrink-0 text-gold-400" /><a href="tel:{{ $phone['tel'] }}" class="transition hover:text-gold-400">{{ $phone['display'] }}</a></li>
                    @endforeach
                    <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 size-[1.1rem] shrink-0 text-gold-400" /><a href="mailto:{{ $site['emails']['general'] }}" class="break-all transition hover:text-gold-400">{{ $site['emails']['general'] }}</a></li>
                    <li class="flex gap-3"><x-icon name="briefcase" class="mt-0.5 size-[1.1rem] shrink-0 text-gold-400" /><a href="mailto:{{ $site['emails']['careers'] }}" class="break-all transition hover:text-gold-400">{{ $site['emails']['careers'] }}</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="eyebrow eyebrow-light text-white/45!">Job updates</h2>
                <p class="mt-5 text-[0.88rem] leading-relaxed text-white/65">New overseas openings are posted first on our WhatsApp Channel.</p>
                <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener" class="btn btn-wa mt-5 w-full sm:w-auto">
                    <x-icon name="whatsapp" class="size-5" /> Join WhatsApp Channel
                </a>
                <p class="mt-6 flex gap-2.5 text-[0.78rem] leading-relaxed text-white/50">
                    <x-icon name="alert" class="mt-0.5 size-4 shrink-0 text-gold-400" />
                    Always verify an agency's RA licence on the Government of India eMigrate portal and ask for an official receipt for every payment.
                </p>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="wrap flex flex-col gap-3 py-6 text-[0.78rem] text-white/45 md:flex-row md:items-center md:justify-between">
                <p>&copy; {{ date('Y') }} {{ $site['name'] }}. All rights reserved.</p>
                <ul class="flex flex-wrap gap-x-5 gap-y-1.5">
                    <li><a href="{{ route('privacy') }}" class="transition hover:text-gold-400">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="transition hover:text-gold-400">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('fees') }}" class="transition hover:text-gold-400">Service &amp; Fee Policy</a></li>
                    <li><a href="{{ route('disclaimer') }}" class="transition hover:text-gold-400">Disclaimer</a></li>
                </ul>
            </div>
        </div>
    </footer>

    {{-- ============ FLOATING ACTIONS ============ --}}
    <a href="{{ $site['whatsapp_channel'] }}" target="_blank" rel="noopener"
       aria-label="Join our WhatsApp Channel for Latest Overseas Job Updates"
       class="fixed bottom-5 right-4 z-50 flex items-center gap-3 rounded-full bg-wa py-3 pl-3.5 pr-3.5 text-white shadow-lift transition hover:brightness-95 md:pr-5">
        <x-icon name="whatsapp" class="size-6 shrink-0" />
        <span class="hidden leading-tight md:block">
            <span class="block text-[0.8rem] font-bold">Join our WhatsApp Channel</span>
            <span class="block text-[0.68rem] text-white/85">for Latest Overseas Job Updates</span>
        </span>
    </a>

    <a href="tel:{{ $site['phones'][0]['tel'] }}" aria-label="Call {{ $site['name'] }}"
       class="fixed bottom-5 left-4 z-50 flex size-[3.1rem] items-center justify-center rounded-full bg-navy-900 text-gold-400 shadow-lift transition hover:bg-navy-700 lg:hidden">
        <x-icon name="phone" class="size-5" />
    </a>

    {{-- ============ COOKIE CONSENT ============ --}}
    <div x-data="{
            show: false,
            init() { try { this.show = !localStorage.getItem('smr_cookie'); } catch (e) { this.show = true; } },
            choose(v) { try { localStorage.setItem('smr_cookie', v); } catch (e) {} this.show = false; }
         }"
         x-show="show" x-cloak x-transition.opacity
         class="fixed inset-x-4 bottom-24 z-[60] rounded-2xl border border-grey-200 bg-white p-5 shadow-lift sm:bottom-5 sm:left-5 sm:right-auto sm:max-w-sm"
         role="dialog" aria-label="Cookie preferences">
        <p class="text-[0.85rem] leading-relaxed text-ink-600">
            We use essential cookies to keep this website working. Optional analytics or advertising cookies are used only with your consent.
            <a href="{{ route('privacy') }}" class="font-medium text-navy-900 underline underline-offset-4">Privacy Policy</a>
        </p>
        <div class="mt-4 flex gap-2.5">
            <button type="button" x-on:click="choose('accepted')" class="btn btn-navy px-5 py-2.5 text-[0.82rem]">Accept</button>
            <button type="button" x-on:click="choose('essential')" class="btn btn-outline px-5 py-2.5 text-[0.82rem]">Essential only</button>
        </div>
    </div>

    @livewireScripts
</body>
</html>

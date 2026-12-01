<x-layouts.app title="Page not found" :noindex="true">
    <section class="section bg-white">
        <div class="wrap max-w-2xl text-center">
            <p class="font-mono text-[0.75rem] uppercase tracking-[0.25em] text-gold-600">Error 404</p>
            <h1 class="mt-4 font-display text-[2.6rem] font-extrabold leading-tight text-navy-900">This flight isn't on the board</h1>
            <p class="mt-4 text-[1rem] leading-relaxed text-ink-600">The page you were looking for has moved or does not exist. Let us help you find your way back.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-navy">Back to Home</a>
                <a href="{{ route('vacancies') }}" class="btn btn-outline">Current Vacancies</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </section>
</x-layouts.app>

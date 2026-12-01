/*
 * Lightweight enhancements. Alpine.js is provided by Livewire (@livewireScripts),
 * so it is intentionally not imported here.
 */

// Header shadow once the page scrolls
const header = document.querySelector('[data-site-header]');
if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

// Animated counters + scroll-reveal share one observer
const reveal = (els, cb, threshold = 0.25) => {
    if (!('IntersectionObserver' in window)) {
        els.forEach((el) => cb(el, true));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                cb(entry.target, false);
                io.unobserve(entry.target);
            }
        });
    }, { threshold, rootMargin: '0px 0px -6% 0px' });
    els.forEach((el) => io.observe(el));
};

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

reveal(document.querySelectorAll('[data-counter]'), (el, instant) => {
    const target = parseInt(el.dataset.counter, 10) || 0;
    if (instant || reduceMotion || target === 0) {
        el.textContent = target.toLocaleString();
        return;
    }
    const duration = 1200;
    const start = performance.now();
    const tick = (now) => {
        const p = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(eased * target).toLocaleString();
        if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
});

reveal(document.querySelectorAll('.reveal'), (el) => el.classList.add('is-visible'), 0.12);

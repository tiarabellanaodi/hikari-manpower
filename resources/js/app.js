import './bootstrap';

/**
 * Animasi scroll reveal ringan berbasis IntersectionObserver.
 * - Hormati prefers-reduced-motion (tanpa animasi jika aktif).
 * - Hanya berjalan sekali per elemen (unobserve setelah tampil).
 * - Jika JS tidak berjalan, elemen tetap tampil normal secara default.
 */
function initScrollReveal() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        return;
    }

    const revealItems = document.querySelectorAll('[data-reveal]');
    const heroItems = document.querySelectorAll('[data-hero-reveal]');

    if (revealItems.length === 0 && heroItems.length === 0) {
        return;
    }

    document.documentElement.classList.add('js-reveal');

    if (revealItems.length === 0) {
        return;
    }

    const observer = new IntersectionObserver(
        (entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -32px 0px',
        },
    );

    revealItems.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.92) {
            el.classList.add('is-revealed');
        } else {
            observer.observe(el);
        }
    });
}

/**
 * Slider horizontal alumni berbasis CSS scroll-snap (tanpa library, tanpa autoplay).
 * Mendukung geser sentuh (HP), tombol panah kiri/kanan (laptop), titik posisi, dan keyboard.
 */
function initAlumniSlider() {
    const slider = document.querySelector('[data-alumni-slider]');
    if (!slider) return;

    const track = slider.querySelector('[data-slider-track]');
    const prevBtn = slider.querySelector('[data-slider-prev]');
    const nextBtn = slider.querySelector('[data-slider-next]');
    const dotsContainer = slider.querySelector('[data-slider-dots]');
    const slides = Array.from(slider.querySelectorAll('[data-slider-slide]'));

    if (!track || slides.length === 0) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const scrollBehavior = prefersReducedMotion ? 'auto' : 'smooth';

    // Buat tombol titik penunjuk posisi per slide
    const dots = [];
    if (dotsContainer) {
        dotsContainer.innerHTML = '';
        slides.forEach((_, index) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', `Tampilkan kartu alumni ke-${index + 1}`);
            dot.className = 'h-2.5 w-2.5 cursor-pointer rounded-full bg-slate-300 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2';
            dot.addEventListener('click', () => {
                const targetSlide = slides[index];
                if (!targetSlide) return;
                track.scrollTo({
                    left: targetSlide.offsetLeft - track.offsetLeft,
                    behavior: scrollBehavior,
                });
            });
            dotsContainer.appendChild(dot);
            dots.push(dot);
        });
    }

    function getStepWidth() {
        const firstSlide = slides[0];
        if (!firstSlide) return 320;
        const style = window.getComputedStyle(track);
        const gap = parseFloat(style.columnGap || style.gap || '20') || 20;
        return firstSlide.getBoundingClientRect().width + gap;
    }

    function updateControls() {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        const currentScroll = track.scrollLeft;

        if (prevBtn) {
            prevBtn.disabled = currentScroll <= 4;
        }
        if (nextBtn) {
            nextBtn.disabled = currentScroll >= maxScroll - 4;
        }

        // Tentukan indeks slide terdekat untuk menyorot titik posisi aktif
        let activeIndex = 0;
        let smallestDistance = Infinity;
        slides.forEach((slide, index) => {
            const distance = Math.abs((slide.offsetLeft - track.offsetLeft) - currentScroll);
            if (distance < smallestDistance) {
                smallestDistance = distance;
                activeIndex = index;
            }
        });

        dots.forEach((dot, index) => {
            const isActive = index === activeIndex;
            dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            dot.classList.toggle('bg-primary', isActive);
            dot.classList.toggle('w-6', isActive);
            dot.classList.toggle('bg-slate-300', !isActive);
            dot.classList.toggle('w-2.5', !isActive);
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            track.scrollBy({ left: -getStepWidth(), behavior: scrollBehavior });
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            track.scrollBy({ left: getStepWidth(), behavior: scrollBehavior });
        });
    }

    // Navigasi keyboard saat fokus berada di area slider
    track.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            track.scrollBy({ left: getStepWidth(), behavior: scrollBehavior });
        } else if (event.key === 'ArrowLeft') {
            event.preventDefault();
            track.scrollBy({ left: -getStepWidth(), behavior: scrollBehavior });
        }
    });

    let scrollRaf = null;
    track.addEventListener('scroll', () => {
        if (scrollRaf) return;
        scrollRaf = window.requestAnimationFrame(() => {
            updateControls();
            scrollRaf = null;
        });
    }, { passive: true });

    window.addEventListener('resize', updateControls, { passive: true });
    updateControls();
}

document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initAlumniSlider();
});

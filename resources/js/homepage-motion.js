// Decorative enhancement only: content is visible before JS and after every effect.
export function initHomepageMotion(root, view = globalThis.window) {
    if (!root || !view?.matchMedia || !view.IntersectionObserver) return;

    const preference = view.matchMedia('(prefers-reduced-motion: reduce)');
    if (preference.matches) return;

    const mobile = view.matchMedia('(max-width: 767px)').matches;
    const pending = new Set(root.querySelectorAll('[data-home-motion]'));
    const active = new Map();
    const revealThreshold = 0.15;
    let stopped = false;

    const observer = new view.IntersectionObserver((entries) => {
        for (const { target, isIntersecting, intersectionRatio } of entries) {
            if (stopped || !isIntersecting || intersectionRatio < revealThreshold || !pending.has(target)) continue;
            pending.delete(target);
            observer.unobserve(target);
            if (!target.animate || target.contains(root.ownerDocument.activeElement)) continue;

            const effect = target.dataset.homeMotion;
            let transform = `translateY(${mobile ? 12 : 28}px)`;
            if (effect === 'stack') transform += ' scale(.985)';
            if (effect === 'glide') transform = `translateX(-${mobile ? 12 : 28}px)`;
            if (effect === 'image') transform = `translateX(${mobile ? 12 : 32}px) scale(1.025)`;
            if (effect === 'fade') transform = 'none';
            const order = Math.min(4, Math.max(0, Number.parseInt(target.dataset.homeOrder, 10) || 0));

            try {
                const animation = target.animate([
                    { opacity: 0, transform },
                    { opacity: 1, transform: 'none' },
                ], {
                    duration: mobile ? 750 : 1100,
                    delay: mobile ? Math.min(order * 45, 90) : order * 110,
                    easing: 'cubic-bezier(.16, 1, .3, 1)',
                    fill: 'backwards',
                });
                active.set(target, animation);
                const release = () => active.delete(target);
                animation.addEventListener('finish', release, { once: true });
                animation.addEventListener('cancel', release, { once: true });
            } catch {
                // Unsupported effects must never interfere with reading or applying.
            }
        }
        if (!pending.size) observer.disconnect();
    }, { threshold: revealThreshold, rootMargin: '0px 0px -48px 0px' });

    const revealFocused = ({ target }) => {
        for (const [element, animation] of active) {
            if (element.contains(target)) {
                animation.cancel();
                active.delete(element);
            }
        }
    };
    const stop = () => {
        stopped = true;
        observer.disconnect();
        active.forEach((animation) => animation.cancel());
        active.clear();
        root.removeEventListener('focusin', revealFocused);
        preference.removeEventListener('change', onPreferenceChange);
    };
    const onPreferenceChange = ({ matches }) => { if (matches) stop(); };

    root.addEventListener('focusin', revealFocused);
    preference.addEventListener('change', onPreferenceChange);
    pending.forEach((target) => observer.observe(target));
    return stop;
}

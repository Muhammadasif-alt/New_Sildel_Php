/**
 * Product stage: a horizontally scrolling strip of photographs (up to three in view).
 * Thumbnails scroll their photo to the left edge of the strip; the active thumbnail follows
 * the scroll position, so swiping and the thumbnails always agree. Arrow keys move between
 * thumbnails. Without JavaScript the strip still scrolls and the thumbnails are plain links.
 */
export default function initGalleries(galleries) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    galleries.forEach((gallery) => {
        const track = gallery.querySelector('[data-gallery-track]');
        const slides = [...gallery.querySelectorAll('[data-gallery-slide]')];
        const thumbs = [...gallery.querySelectorAll('[data-gallery-thumb]')];
        if (!track || thumbs.length < 2) return;

        const setActive = (index) => {
            thumbs.forEach((thumb, i) => {
                const active = i === index;
                thumb.classList.toggle('is-active', active);
                if (active) thumb.setAttribute('aria-current', 'true');
                else thumb.removeAttribute('aria-current');
            });
        };

        // While a thumbnail's smooth scroll runs, the scroll handler leaves the chosen thumbnail alone.
        let pinned = false;
        let release = 0;

        const go = (index, focus = false) => {
            pinned = true;
            clearTimeout(release);
            release = setTimeout(() => (pinned = false), 900);
            track.scrollTo({ left: slides[index].offsetLeft, behavior: reduced ? 'auto' : 'smooth' });
            setActive(index);
            if (focus) thumbs[index].focus();
        };

        // Follow manual scrolling (swipe, trackpad): the first photo at least half in view is active.
        // At the very end of the strip, a thumbnail whose photo is still in view stays active.
        let frame = 0;
        track.addEventListener(
            'scroll',
            () => {
                if (pinned) {
                    clearTimeout(release);
                    release = setTimeout(() => (pinned = false), 150);
                    return;
                }
                cancelAnimationFrame(frame);
                frame = requestAnimationFrame(() => {
                    const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
                    const firstVisible = slides.findIndex((slide) => slide.offsetLeft + slide.offsetWidth / 2 >= track.scrollLeft);
                    if (atEnd && track.scrollLeft > 4) {
                        const current = thumbs.findIndex((thumb) => thumb.classList.contains('is-active'));
                        if (current < firstVisible) setActive(firstVisible);
                        return;
                    }
                    setActive(Math.max(0, firstVisible));
                });
            },
            { passive: true },
        );

        thumbs.forEach((thumb, index) => {
            thumb.addEventListener('click', (event) => {
                event.preventDefault();
                go(index);
            });

            thumb.addEventListener('keydown', (event) => {
                const keys = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 };
                if (!(event.key in keys)) return;
                event.preventDefault();
                go((index + keys[event.key] + thumbs.length) % thumbs.length, true);
            });
        });
    });
}

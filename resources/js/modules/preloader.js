const SESSION_KEY = 'sildel:intro';
// Kept short: the intro shows the name, it does not wait for every photograph to download.
const MIN_DURATION = 900;

/**
 * Plays the letter-by-letter intro once per session, then slides it away.
 * The inline <head> script already skipped it (html.no-preloader) for returning
 * visitors and reduced motion. Resolves when the page is revealed.
 *
 * @returns {Promise<void>}
 */
export function initPreloader() {
    const root = document.documentElement;
    const loader = document.querySelector('[data-preloader]');

    const reveal = () => {
        root.classList.remove('is-loading');
        // Next frame so the hero zoom-out transition actually runs.
        requestAnimationFrame(() => root.classList.add('is-loaded'));
    };

    if (!loader || root.classList.contains('no-preloader')) {
        loader?.remove();
        requestAnimationFrame(reveal);
        return Promise.resolve();
    }

    const started = performance.now();

    return new Promise((resolve) => {
        let finished = false;

        const finish = () => {
            if (finished) return;
            finished = true;

            setTimeout(() => {
                loader.classList.add('is-done');
                reveal();
                try {
                    sessionStorage.setItem(SESSION_KEY, '1');
                } catch {
                    // Private mode: the intro simply plays again next time.
                }
                loader.addEventListener('transitionend', () => loader.remove(), { once: true });
                resolve();
            }, Math.max(0, MIN_DURATION - (performance.now() - started)));
        };

        // The page is already parsed when this runs; images keep loading behind the reveal.
        finish();
    });
}

/**
 * Wideo w hero: przycisk pauzy (WCAG 2.2.2) i brak autoodtwarzania
 * przy prefers-reduced-motion.
 */
export function initHeroVideo() {
	const video = document.querySelector('[data-hero-video]');
	const toggle = document.querySelector('[data-hero-video-toggle]');

	if (!video) {
		return;
	}

	const setPaused = (paused) => {
		if (paused) {
			video.pause();
		} else {
			video.play().catch(() => {});
		}

		if (toggle) {
			toggle.setAttribute('aria-pressed', String(paused));
			toggle.setAttribute('aria-label', paused ? toggle.dataset.labelPlay : toggle.dataset.labelPause);
		}
	};

	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		video.removeAttribute('autoplay');
		setPaused(true);
	}

	toggle?.addEventListener('click', () => setPaused(!video.paused));
}

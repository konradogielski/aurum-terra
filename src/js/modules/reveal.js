/**
 * Subtelne wejście elementów [data-reveal] przy przewijaniu.
 * Wyłączone przy prefers-reduced-motion i bez IntersectionObserver.
 */
export function initReveal() {
	const elements = document.querySelectorAll('[data-reveal]');
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (!elements.length || reducedMotion || !('IntersectionObserver' in window)) {
		return;
	}

	const observer = new IntersectionObserver(
		(entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		},
		{ rootMargin: '0px 0px -10% 0px' }
	);

	// Elementy już widoczne nie znikają na moment po załadowaniu skryptu.
	elements.forEach((el) => {
		if (el.getBoundingClientRect().top < window.innerHeight) {
			el.classList.add('is-visible');
		} else {
			observer.observe(el);
		}
	});

	document.documentElement.classList.add('has-reveal');
}

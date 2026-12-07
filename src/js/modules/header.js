/**
 * Header: klasa .is-scrolled po przewinięciu (zwarty header, tło na hero).
 */
export function initHeader() {
	const header = document.querySelector('[data-site-header]');

	if (!header) {
		return;
	}

	let ticking = false;

	const update = () => {
		header.classList.toggle('is-scrolled', window.scrollY > 16);
		ticking = false;
	};

	window.addEventListener(
		'scroll',
		() => {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		},
		{ passive: true }
	);

	update();
}

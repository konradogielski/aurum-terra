/**
 * Menu mobilne: przycisk z aria-expanded/aria-controls, panel pełnoekranowy.
 * Otwarte menu: reszta strony jest `inert` (focus zostaje w headerze),
 * Esc zamyka i oddaje focus przyciskowi.
 */
export function initNav() {
	const toggle = document.querySelector('[data-nav-toggle]');
	const nav = toggle && document.getElementById(toggle.getAttribute('aria-controls'));

	if (!toggle || !nav) {
		return;
	}

	const header = toggle.closest('[data-site-header]');
	const label = toggle.querySelector('[data-nav-label]');
	const desktop = window.matchMedia('(min-width: 992px)');
	const outside = () =>
		Array.from(document.body.children).filter(
			(el) => el !== header && !el.contains(header) && el.tagName !== 'SCRIPT'
		);

	const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

	const setOpen = (open, { returnFocus = true } = {}) => {
		toggle.setAttribute('aria-expanded', String(open));
		nav.classList.toggle('is-open', open);
		header?.classList.toggle('is-menu-open', open);
		document.documentElement.classList.toggle('is-nav-open', open);
		outside().forEach((el) => {
			el.inert = open;
		});

		if (label) {
			label.textContent = open ? toggle.dataset.labelClose : toggle.dataset.labelOpen;
		}

		if (open) {
			nav.querySelector('a')?.focus();
		} else if (returnFocus) {
			toggle.focus();
		}
	};

	toggle.addEventListener('click', () => setOpen(!isOpen()));

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && isOpen()) {
			setOpen(false);
		}
	});

	// Kliknięcie linku (także kotwicy na tej samej stronie) zamyka panel.
	nav.addEventListener('click', (event) => {
		if (event.target.closest('a') && isOpen()) {
			setOpen(false, { returnFocus: false });
		}
	});

	desktop.addEventListener('change', (event) => {
		if (event.matches && isOpen()) {
			setOpen(false, { returnFocus: false });
		}
	});
}

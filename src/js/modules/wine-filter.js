/**
 * Filtr win na archiwum – bez przeładowania strony.
 * Bez JS te same linki (?kolor=…) filtrują po stronie serwera.
 */
export function initWineFilter() {
	const filter = document.querySelector('[data-wine-filter]');
	const grid = document.querySelector('[data-wine-grid]');

	if (!filter || !grid) {
		return;
	}

	const links = Array.from(filter.querySelectorAll('[data-filter]'));
	const items = Array.from(grid.children);
	const status = filter.querySelector('[data-wine-filter-status]');

	const apply = (slug) => {
		let visible = 0;

		items.forEach((item) => {
			const match = !slug || (item.dataset.colors || '').split(' ').includes(slug);
			item.hidden = !match;
			visible += match ? 1 : 0;
		});

		links.forEach((link) => {
			if (link.dataset.filter === slug) {
				link.setAttribute('aria-current', 'true');
			} else {
				link.removeAttribute('aria-current');
			}
		});

		if (status) {
			status.textContent = `Pokazano win: ${visible}`;
		}
	};

	filter.addEventListener('click', (event) => {
		const link = event.target.closest('[data-filter]');

		if (!link || event.metaKey || event.ctrlKey || event.shiftKey) {
			return;
		}

		event.preventDefault();
		apply(link.dataset.filter);
		window.history.pushState({ wineFilter: link.dataset.filter }, '', link.href);
	});

	window.addEventListener('popstate', () => {
		apply(new URLSearchParams(window.location.search).get('kolor') || '');
	});
}

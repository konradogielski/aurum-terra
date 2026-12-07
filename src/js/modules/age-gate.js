/**
 * Bramka wieku 18+.
 * - odpowiedź „tak” zapamiętana w localStorage (bez cookies); gdy storage
 *   jest niedostępny (tryb prywatny), działa do końca wizyty (sessionStorage / zmienna),
 * - focus uwięziony w oknie, Esc nie zamyka (odpowiedź jest wymagana),
 * - bez <dialog>/inert na stronie, by baner cookies (wyższy z-index) dało się obsłużyć.
 */
const KEY = 'wn-age-ok';
const TTL = 1000 * 60 * 60 * 24 * 365; // rok

let memory = false;

const storage = (type) => {
	try {
		const store = window[type];
		store.setItem('wn-test', '1');
		store.removeItem('wn-test');
		return store;
	} catch {
		return null;
	}
};

const confirmed = () => {
	if (memory) {
		return true;
	}
	const local = storage('localStorage');
	const value = Number(local?.getItem(KEY) || storage('sessionStorage')?.getItem(KEY) || 0);
	return value > 0 && Date.now() - value < TTL;
};

const remember = () => {
	memory = true;
	const store = storage('localStorage') || storage('sessionStorage');
	store?.setItem(KEY, String(Date.now()));
};

const FOCUSABLE = 'a[href], button:not([disabled]):not([hidden]), [tabindex]:not([tabindex="-1"])';

export function initAgeGate() {
	const gate = document.querySelector('[data-age-gate]');

	if (!gate || confirmed()) {
		gate?.remove();
		return;
	}

	const dialog = gate.querySelector('[role="dialog"]');
	const yes = gate.querySelector('[data-age-gate-yes]');
	const no = gate.querySelector('[data-age-gate-no]');
	const denied = gate.querySelector('[data-age-gate-denied]');
	const previous = document.activeElement;

	const onKeydown = (event) => {
		if (event.key === 'Escape') {
			event.preventDefault();
			return;
		}
		if (event.key !== 'Tab') {
			return;
		}
		const items = Array.from(dialog.querySelectorAll(FOCUSABLE)).filter((el) => el.offsetParent !== null);
		if (!items.length) {
			return;
		}
		const first = items[0];
		const last = items[items.length - 1];
		const active = document.activeElement;
		if (!dialog.contains(active)) {
			// Baner cookies itp. obsługuje swój Tab sam; strona pod spodem – nie.
			if (active === document.body || isBehindGate(active)) {
				event.preventDefault();
				first.focus();
			}
		} else if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	};

	const isBehindGate = (el) =>
		Array.from(document.querySelectorAll('.skip-link, .site-header, #main, .site-footer')).some((part) => part.contains(el));


	// Focus poza oknem (np. kliknięcie w tło) wraca do okna – chyba że trafił
	// w inny nakładający się element (baner cookies), którego nie blokujemy.
	const onFocusin = (event) => {
		if (!gate.contains(event.target) && document.body.contains(event.target) && isBehindGate(event.target)) {
			dialog.focus();
		}
	};

	const close = () => {
		remember();
		document.documentElement.classList.remove('is-age-gate-open');
		document.removeEventListener('keydown', onKeydown);
		document.removeEventListener('focusin', onFocusin);
		gate.remove();
		if (previous instanceof HTMLElement && document.body.contains(previous)) {
			previous.focus();
		}
	};

	yes?.addEventListener('click', close);
	no?.addEventListener('click', () => {
		denied.hidden = false;
		yes.focus();
	});

	gate.hidden = false;
	document.documentElement.classList.add('is-age-gate-open');
	document.addEventListener('keydown', onKeydown);
	document.addEventListener('focusin', onFocusin);
	dialog.focus();
}

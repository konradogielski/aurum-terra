# Motyw „Winnica” – Aurum Terra

Klasyczny motyw WordPress (PHP, nie FSE) dla strony winnicy Aurum Terra w Złotym Stoku.
Treści edytuje się w ACF Pro. Faza 1 to strona informacyjna: bez sklepu, cen i koszyka.

- WordPress 6.9+, PHP 8.1+, ACF Pro
- Text domain: `winnica`, prefiks funkcji: `wn_`

## Build

Style i skrypty powstają w `dist/`. Ten katalog **nie jest w repozytorium**, więc przed każdym wdrożeniem trzeba uruchomić build.

```bash
nvm use        # Node 22 (z .nvmrc), wymagany co najmniej Node 18
npm install
npm run build  # dist/main.css (skompresowany) + dist/app.js (zminifikowany)
npm run dev    # tryb pracy: watch SCSS i JS z source mapami
```

| Źródło | Narzędzie | Wynik |
|---|---|---|
| `src/scss/main.scss` | `sass` CLI | `dist/main.css` |
| `src/js/app.js` (+ `modules/`) | `esbuild` (tylko bundling i minifikacja) | `dist/app.js` |

Z Bootstrapa 5 importowane są tylko reboot, grid (z kontenerami) i utilities (`src/scss/_vendor-bootstrap.scss`).
Utility kolorów, cieni i rozmiarów fontu są usunięte, bo kolory i skala typograficzna pochodzą z tokenów marki.

## Wdrożenie

Na serwer trafia cały katalog motywu **po buildzie**, bez `node_modules/` i `src/` (nie są potrzebne do działania).
Fonty (`fonts/`) i grafiki (`images/`) są w repozytorium i nie wymagają builda.

## Struktura

```
inc/               moduły PHP (functions.php tylko je dołącza)
  setup.php        theme supports, menu, rozmiary obrazów
  enqueue.php      CSS/JS z wersją przez filemtime(), preload 2 fontów
  helpers.php      wn_image(), wn_logo(), wn_icon(), wn_wine_colors(), wn_wine_pairs()
  cleanup.php      emoji, oEmbed, wp_head, XML-RPC, komentarze wyłączone
acf-json/          grupy pól ACF (wersjonowane)
template-parts/    sections/ (layouty Flexible Content), components/
templates/         szablony stron
src/scss/          _tokens, _fonts, _base, _typography, _buttons, layout/, components/, sections/
src/js/            app.js + modules/
fonts/             WOFF2 latin + latin-ext (licencja OFL w fonts/LICENSE-*)
images/            logo SVG (fill=currentColor), icons.svg (sprite)
```

## Kolory

Baza to `--wn-mist` (#F5F0E6, tło) i `--wn-basalt` (#1C1826, tekst). Kolor rozróżnia wina, nie firmę.

Każde wino ma parę kolorów. Kontener wina dostaje zmienne przez `wn_wine_colors( $para )`, a CSS używa wyłącznie zmiennych:

| Zmienna | Znaczenie |
|---|---|
| `--wine-dark` / `--wine-light` | kolory pary |
| `--wine-on-dark` | kolor tekstu na tle `--wine-dark` |
| `--wine-ink` | kolor pary jako tekst/akcent na jasnym tle |

Wartości hex są tylko w `src/scss/_tokens.scss`. Klucze par (biała lista) są w `wn_wine_pairs()`.

### Kontrast (WCAG AA, tekst ≥ 4.5:1)

| Para | Tekst na ciemnym | Tekst na jasnym | Ciemny jako tekst na mgle |
|---|---|---|---|
| Wrzosowe pole | mgła 14.0 | bazalt 7.0 | 14.0 ✓ |
| Dzika róża | mgła 15.0 | bazalt 6.7 | 15.0 ✓ |
| Leśne runo | mgła 13.4 | bazalt 10.1 | 13.4 ✓ |
| Górska łąka | **bazalt 5.6** (biały 3.1 ✗) | bazalt 16.0 | 2.7 ✗ → `--wine-ink` = bazalt |
| Soczysta morela | **bazalt 5.7** (biały 3.1 ✗) | bazalt 14.4 | 2.7 ✗ → `--wine-ink` = bazalt |

Nowe wino = wybór pary w ACF, bez zmian w CSS. Nowa para wymaga wpisu w `$wine-pairs` (SCSS) i w `wn_wine_pairs()` (PHP), a do tego sprawdzenia kontrastu.

Powierzchnie sekcji to `.surface--mist`, `.surface--basalt`, `.surface--wine` i `.surface--wine-light`.

## Typografia

- **Stack Sans Headline** (300/400): tytuły i nazwy win
- **Inter Tight** (300/400): tekst, dane, podpisy

Fonty są lokalne (bez CDN, ze względu na RODO), w formacie WOFF2, z `font-display: swap`. Preload dotyczy tylko podzbiorów latin Stack Sans Headline 300 i Inter Tight 400.
Skala jest płynna: `--wn-step--1` … `--wn-step-5` (clamp, 360–1440 px).

## Logo

Pliki SVG pochodzą z oryginalnych materiałów marki (`aurum terra/logo`, wersje black). Dodano do nich tylko `fill="currentColor"`.
Wstawia się je przez `wn_logo( 'poziome' | 'pionowe' | 'logotyp' | 'logotyp-deskryptor' | 'sygnet', $label )`.
Nie odrysowuj znaku i nie składaj logo z fontu.

## Konfiguracja w panelu

1. Włącz **ACF PRO**. Darmowe ACF usuń, bo Pro je zastępuje.
2. **Ustawienia winnicy** (menu boczne): adres, kontakt, godziny, social media, mapa, stopka, producent, bramka wieku.
   Pola są w `acf-json/group_wn_settings.json`, więc nie trzeba ich importować. Edycję struktury pól w panelu ACF zapisuje z powrotem do tego pliku.
3. **Wygląd → Menu**: przypisz menu do lokalizacji:
   - *Menu główne*: O winnicy · Nasze wina · Zwiedzanie i degustacje · Aktualności · Kontakt
   - *Menu w stopce*: nazwa menu jest nagłówkiem kolumny w stopce
   - *Linki prawne (stopka)*: Polityka prywatności

## Header i menu

- Na stronach bez hero header jest `sticky` na mgle. Nad hero (`body.has-hero`, filtr `wn_has_hero`) jest przezroczysty z jasnym logo, a po przewinięciu przechodzi na bazalt.
- Poniżej 992 px menu działa jako pełnoekranowy panel: przycisk z `aria-expanded` / `aria-controls`, Esc zamyka, a reszta strony dostaje `inert`. Bez JS menu wyświetla się w przepływie strony (`@media (scripting: none)`).

## Sekcje stron (Flexible Content)

Strony z szablonem **„Strona z sekcji”** i strona główna składają się z sekcji ACF. Grupa pól jest w `acf-json/group_wn_sections.json`.
Każda sekcja to osobny plik w `template-parts/sections/{layout}.php`, a pętla jest w `wn_render_sections()` (`inc/sections.php`).

| Layout | Plik | Uwagi |
|---|---|---|
| Hero | `hero.php` | zdjęcie lub wideo z przyciskiem pauzy. Jako pierwsza sekcja ma H1, a ze zdjęciem lub wideo daje przezroczysty header |
| Liczby / fakty | `facts.php` | pasek pod hero |
| Tekst + zdjęcie | `text_image.php` | zdjęcie po lewej lub prawej |
| Galeria | `gallery.php` | podpisy z biblioteki mediów |
| Wybrane wina | `wines.php` | relacja do CPT `wino`, karty w kolorach etykiet (`components/wine-card.php`) |
| Cytat / historia | `quote.php` | |
| Szczepy | `varieties.php` | tekst o miejscu + lista szczepów |
| Zwiedzanie i degustacje | `offers.php` | karty, jedna może być wyróżniona |
| Zaproszenie (CTA) | `cta.php` | |
| Pytania i odpowiedzi | `faq.php` | natywne `<details>` |
| Mapa i dojazd | `map.php` | OpenStreetMap bez klucza albo statyczny obraz + link do Map Google |

Każda sekcja ma te same pola wyglądu: **tło** (mgła / bazalt / kolor wina ciemny / kolor wina jasny), **parę kolorów wina** (przy tłach „wina”), **kotwicę** i opcjonalnie **sygnet w tle**.
Jeśli strona nie zaczyna się od hero, nad sekcjami pojawia się nagłówek z tytułem strony jako H1.
Nowy layout wymaga trzech rzeczy: layoutu w ACF, pliku `template-parts/sections/{nazwa}.php` i stylów w `src/scss/sections/`.

## Wina, wydarzenia, aktualności

- **CPT `wino`** (`/wina/{nazwa}/`): pola w `acf-json/group_wn_wine.json`: para kolorów, słodkość, szczepy, rocznik, alkohol, pojemność, numer partii, opis, 3 hasła smakowe, „Idealne do” (ikona + tekst), temperatura podania, energia, alergeny, składniki.
  Typ (białe/czerwone/różowe/musujące) to taksonomia `kolor-wina`.
- **Lista win** to zwykła strona z szablonem **„Nasze wina”** (`templates/nasze-wina.php`), więc tytuł, zajawkę i sekcje pod listą edytuje się w panelu. Linki do listy biorą adres z `wn_wines_url()`. Ma filtr `?kolor=biale`. Bez JS filtruje serwer, z JS strona filtruje się bez przeładowania (`wine-filter.js`), a liczbę wyników ogłasza `aria-live`.
- **Strona wina** jest w kolorach pary. Sekcja `#skladniki` to cel kodu QR z etykiety: adres wina + `#skladniki`.
- Pole „Powiązany produkt” jest przygotowane pod WooCommerce i ukryte, dopóki WooCommerce nie jest aktywny.
- **CPT `wydarzenie`** (`/wydarzenia/`): na archiwum widać tylko nadchodzące wydarzenia, sortowane po dacie początku.
- **Wpisy** w panelu nazywają się „Aktualności” (`home.php`, `single.php`).

## Kontakt i formularz

- Szablon **„Kontakt”** (`templates/kontakt.php`): formularz Contact Form 7 (pole „Formularz kontaktowy” na stronie), dane z „Ustawień winnicy”, a pod spodem sekcje (np. mapa).
- Antyspam bez zewnętrznych usług (`inc/contact.php`): ukryte pole-pułapka i podpisany znacznik czasu. Wysyłka szybsza niż 4 s, starsza niż 7 dni albo bez poprawnego podpisu trafia do spamu.
- Odbiorca maila to e-mail z „Ustawień winnicy” (albo e-mail administratora). Na serwerze warto skonfigurować wysyłkę SMTP.

## SEO

`inc/seo.php` dodaje meta description (zajawka → opis wina → „Opis witryny” z ustawień), Open Graph / Twitter (obrazek wyróżniający albo domyślny z ustawień) i JSON-LD: `Winery` na stronie głównej, kontakcie i winach oraz `Product` na winie, **bez ceny i oferty**.
Gdy działa Yoast, Rank Math, SEOPress albo AIOSEO, motyw nic z tego nie wypisuje.

## Bramka wieku 18+

Włącza się w „Ustawieniach winnicy → Bramka wieku”. Okno jest w HTML każdej strony i ukryte, a JS pokazuje je, jeśli w `localStorage` nie ma potwierdzenia (działa więc z cache strony, bez cookies).
Esc go nie zamyka, a focus zostaje w oknie. „Nie” przekierowuje pod adres z ustawień, a bez adresu pokazuje komunikat.
`z-index` 9000 jest celowo niższy niż typowe banery cookies, a reszta strony nie dostaje `inert`, więc baner da się obsłużyć. Polityka prywatności jest dostępna bez bramki (filtr `wn_age_gate_enabled`).

## Treści demo

**Narzędzia → Treści demo → „Dodaj treści demo”** (wymaga ACF PRO i włączonego motywu). Import dodaje:

- 5 win z danymi przepisanymi z etykiet. Przy Frankovce jest `[do uzupełnienia]`, bo jej etykieta jest w przygotowaniu.
- strony Strona główna, Nasze wina, O winnicy, Zwiedzanie i degustacje, Kontakt i Aktualności, z szablonami i sekcjami.
- formularz Contact Form 7 przypięty do strony Kontakt (gdy CF7 jest włączony). Teksty spoza etykiet mają oznaczenie `[do uzupełnienia]`.
- stronę główną i stronę aktualności w ustawieniach czytania oraz trzy menu przypisane do lokalizacji.
- domyślne wartości „Ustawień winnicy”, na przykład adres i producenta.

Istniejące elementy (ten sam adres, przypisane menu, wypełnione pola) są pomijane, więc import można uruchomić ponownie.
„Usuń treści demo” kasuje wyłącznie to, co dodał import.
Z WP-CLI: `wp eval 'print_r( wn_demo_run() );'`.

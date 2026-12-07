/**
 * Motyw Winnica – punkt wejścia JS → dist/app.js (ładowany z defer).
 */
import { initHeader } from './modules/header.js';
import { initNav } from './modules/nav.js';
import { initHeroVideo } from './modules/hero-video.js';
import { initWineFilter } from './modules/wine-filter.js';
import { initReveal } from './modules/reveal.js';
import { initAgeGate } from './modules/age-gate.js';

initHeader();
initNav();
initHeroVideo();
initWineFilter();
initReveal();
initAgeGate();

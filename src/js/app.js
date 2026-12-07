/**
 * Motyw Winnica – punkt wejścia JS → dist/app.js (ładowany z defer).
 */
import { initHeader } from './modules/header.js';
import { initNav } from './modules/nav.js';
import { initReveal } from './modules/reveal.js';

initHeader();
initNav();
initReveal();

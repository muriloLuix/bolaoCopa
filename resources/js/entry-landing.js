/*
 | Entrypoint JS da LANDING (index), bundlado pelo Vite.
 | Preserva a ordem do index.html legado: competitions.js -> landing.js.
 | competitions.js expõe COMPETICOES em window; landing.js o consome.
 */
import './legacy/competitions.js';
import './legacy/landing.js';
import './legacy/hero-preview.js';
import './auth-alerts.js';

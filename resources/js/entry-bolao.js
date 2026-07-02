/*
 | Entrypoint JS do app do BOLÃO (bolao-copa), bundlado pelo Vite.
 |
 | Preserva a ORDEM de carregamento do bolao-copa.html legado. Diferenças:
 |  - SweetAlert2 e anime.js continuam via <script> CDN no Blade (antes deste bundle).
 |  - data.js NÃO é importado aqui: virou rota dinâmica (/js/bolao-data.js) servida
 |    do banco e carregada como <script> clássico ANTES deste módulo, definindo as
 |    globais window.participantes e window.chaves — o mesmo contrato de dados.
 |
 | Cada import roda por efeito colateral e expõe suas globais em window (ver os
 | próprios arquivos), reconstruindo o escopo global do site estático original.
 */
import './legacy/alerts.js';
import './legacy/competitions.js';
import './legacy/api-footballdata.js';
import './legacy/competitions-ui.js';
import './legacy/script.js';

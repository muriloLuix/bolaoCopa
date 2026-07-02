---
description: Roda a validação final da autenticação (Fase 10) via subagente validador-auth contra o checklist de sucesso, sem corrigir sozinho.
allowed-tools: Read, Grep, Glob, Bash
---

Execute a **FASE 10 — Validação da Autenticação**. Delegue ao subagente `validador-auth`.

Ele deve confirmar, item a item, o checklist: registro/login/logout OK; "lembrar-me" (se
aprovado); "esqueci a senha" enviando e-mail com link seguro (token hasheado + expiração);
redefinição funcionando e invalidando o token; **sem enumeração**; validação/mensagens em
português com `old()`; throttle e CSRF; sessão regenerada; telas com o **mesmo visual** do bolão;
bolão existente **intacto**; `.env`/`APP_URL`/`APP_KEY` OK; `php artisan serve` e `npm run dev`
sem erro; TODOs presentes.

Entregue o checklist marcado e a **lista de discrepâncias** (arquivo/linha) com recomendações.
**Não corrija automaticamente** — reporte para eu decidir.

Áreas para atenção especial: $ARGUMENTS

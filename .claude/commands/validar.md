---
description: Roda a validação final (Fase 12) via subagente validador contra o checklist de sucesso, sem corrigir sozinho.
allowed-tools: Read, Grep, Glob, Bash
---

Execute a **FASE 12 — Validação Final**. Delegue ao subagente `validador`.

Ele deve confirmar, item a item, o checklist de sucesso: `php artisan serve` e
`npm run dev`/`build` funcionando; layout idêntico; nenhuma funcionalidade quebrada;
API consumida igual; CSS/JS legados preservados; funções em `window` OK; nenhum
seletor (classe/ID/`data-*`) renomeado; Tailwind com Preflight seguro; backup presente.

Entregue o checklist marcado e a **lista de discrepâncias** (arquivo/linha) com recomendações.
**Não corrija automaticamente** — reporte para eu decidir.

Áreas para dar atenção especial: $ARGUMENTS

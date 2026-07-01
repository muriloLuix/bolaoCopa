---
description: Gera o plano de migração aprovável (Fase 2) via subagente arquiteto-migracao, sem executar mudanças.
allowed-tools: Read, Grep, Glob
---

Execute a **FASE 2 — Plano de Migração**, **sem executar nenhuma mudança**.

Delegue ao subagente `arquiteto-migracao`. O plano deve conter: estratégia (Laravel novo vs.
adaptar), backup/branch, mapa de migração (tabela origem→destino→ação), partials a extrair,
destino de CSS/JS, decisão sobre Tailwind Preflight, rotas iniciais, tratamento da API/key,
comandos na ordem, riscos+mitigação e itens fora de escopo (com TODOs).

Termine com: "Aguardando aprovação. Nada será alterado até você responder **aprovado**."

Restrições ou preferências que informo agora: $ARGUMENTS

---
description: Roda o diagnóstico read-only do projeto legado (Fase 1) via subagente explorador, sem alterar nada.
allowed-tools: Read, Grep, Glob, Bash
---

Execute a **FASE 1 — Diagnóstico** da migração, **sem alterar nenhum arquivo**.

Delegue ao subagente `explorador` (read-only). Ele deve mapear e resumir:
estrutura de arquivos, páginas HTML, CSS (globais/específicos + ordem), JS (funções globais
e handlers inline), chamadas à football-data.org (endpoints/headers/filtros),
**API key exposta?**, persistência (localStorage/sessionStorage/mock), assets/CDNs,
seletores críticos (IDs/classes/`data-*`) e riscos de migração.

Ao final, entregue um relatório curto e uma lista de perguntas em aberto para mim.
**Não proponha nem aplique mudanças.** Pare e aguarde minha decisão.

Contexto adicional que passo agora: $ARGUMENTS

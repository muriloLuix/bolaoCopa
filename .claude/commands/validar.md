---
description: Validação final pós-implementação via subagente validador — build, testes, rotas e integridade.
allowed-tools: Read, Grep, Glob, Agent, Bash
---

Execute a **validação final** do projeto Bolão Copa.

## Fluxo

1. Invoque o subagente `validador`.
2. O validador roda o checklist (testes, build, rotas, segurança da API key, integridade do front legado).
3. Apresente o relatório ao usuário.
4. Se **REPROVADO**, sugira usar `/orquestrar` com a correção — **não corrija diretamente**.

Escopo ou arquivos alterados recentemente (se souber): $ARGUMENTS

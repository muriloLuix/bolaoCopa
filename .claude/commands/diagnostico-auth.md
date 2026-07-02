---
description: Roda o diagnóstico read-only do ambiente de autenticação (Fase 1) via subagente auditor-auth, sem alterar nada.
allowed-tools: Read, Grep, Glob, Bash
---

Execute a **FASE 1 — Diagnóstico da Autenticação**, **sem alterar nenhum arquivo**.

Delegue ao subagente `auditor-auth`. Ele deve verificar: versão do Laravel e model `User`;
migrations padrão (`users`, `password_reset_tokens`, `sessions`); banco configurado/acessível;
config de e-mail (`MAIL_*`, `APP_URL`, `APP_KEY`); layout/estilo atuais para casar as telas;
onde ficam header/sidebar; resquícios de auth; riscos e o que falta.

Ao final, entregue um relatório curto e as **perguntas** (Breeze/Fortify/manual? provedor de
e-mail? verificação de e-mail? "lembrar-me"? expiração do token? redirecionos? rotas a proteger?).
**Não proponha nem aplique mudanças.** Pare e aguarde minha decisão.

Contexto adicional que passo agora: $ARGUMENTS

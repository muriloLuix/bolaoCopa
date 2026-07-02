---
description: Gera o plano de autenticação aprovável (Fase 2) via subagente arquiteto-auth, sem executar mudanças.
allowed-tools: Read, Grep, Glob
---

Execute a **FASE 2 — Plano de Autenticação**, **sem executar nenhuma mudança**.

Delegue ao subagente `arquiteto-auth`. O plano deve conter: abordagem recomendada
(Breeze Blade / Fortify / manual), schema do banco, rotas, fluxos (incl. recuperação de senha),
estratégia de e-mail (driver dev/prod, fila, enumeração, expiração), estratégia de estilização
(reaproveitar o visual), plano de segurança, integração no header/sidebar, tabela de arquivos,
comandos na ordem, riscos+mitigação e itens fora de escopo (com TODOs).

Termine com: "Aguardando aprovação. Nada será instalado ou alterado até você responder **aprovado**."

Minhas decisões/preferências (se eu já tiver respondido as perguntas): $ARGUMENTS

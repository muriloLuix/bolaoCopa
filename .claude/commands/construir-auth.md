---
description: Executa UMA fase aprovada da autenticação (banco, backend, email, frontend, estilizacao, seguranca, integracao), delegando ao subagente certo.
allowed-tools: Read, Write, Edit, Bash, Grep, Glob
---

Execute **apenas a fase que eu indicar** em `$ARGUMENTS` (ex.: "banco", "backend", "email",
"frontend", "estilizacao", "seguranca", "integracao"). Uma fase por vez. **Pré-requisito: o
plano foi aprovado.** Se não estiver claro, PARE e me avise.

Delegação por fase:
- `banco` → `banco-auth` (migrations + model User; só com banco configurado)
- `backend` → `backend-auth` (controllers, validação, rotas, middleware, throttle)
- `email` / `recuperacao` → `email-auth` (fluxo de reset + Mailable/Notification + config)
- `frontend` / `views` → `frontend-auth` (views Blade)
- `estilizacao` → `frontend-auth` (coerência visual com o bolão)
- `seguranca` → `seguranca-auth` (revisão read-only; reporta, não corrige)
- `integracao` → `backend-auth` (estado logado/deslogado no header/sidebar, rotas a proteger)

Invariantes (do AUTH_ADENDO_CLAUDE.md): não quebrar o bolão; mesmo visual do sistema; senha
sempre hasheada; CSRF; tokens hasheados com expiração; sem enumeração; throttle; credenciais só
no `.env`; nada de 2FA/social/verificação obrigatória sem aprovação.

Ao terminar a fase, entregue um resumo do que mudou e **pare para minha aprovação** antes da
próxima. Se faltar decisão (provedor de e-mail, credencial, redireciono, rota a proteger) ou
houver risco, PARE e pergunte.

Fase solicitada: $ARGUMENTS

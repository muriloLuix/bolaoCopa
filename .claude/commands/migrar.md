---
description: Executa UMA fase de migração aprovada (backup, laravel, vite/tailwind, blade, css, js, api, rotas), delegando ao subagente certo.
allowed-tools: Read, Write, Edit, Bash, Grep, Glob
---

Execute **apenas a fase que eu indicar** em `$ARGUMENTS` (ex.: "blade", "css", "js",
"setup", "api", "rotas"). Uma fase por vez. **Pré-requisito: o plano já foi aprovado e o
backup/branch já existe** — se não, PARE e me avise.

Delegação por fase:
- `backup` / `setup` / `vite` / `tailwind` → subagente `setup-laravel`
- `blade` → subagente `migrador-blade`
- `css` / `js` / `assets` → subagente `migrador-assets`
- `api` → subagente `guardiao-api`
- `rotas` → você mesmo (rotas simples em `web.php`, começando por `/`)

Regras invariantes desta fase (do CLAUDE.md): não mudar visual/comportamento, não renomear
classes/IDs/`data-*`/funções, não converter CSS para Tailwind, Preflight desligado se
alterar o visual, manter funções JS em `window`, não apagar originais sem backup.

Ao terminar a fase, entregue um resumo do que mudou e **pare para minha aprovação** antes da
próxima fase. Se surgir qualquer ambiguidade ou risco, PARE e pergunte.

Fase solicitada: $ARGUMENTS

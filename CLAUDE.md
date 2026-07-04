# Bolão Copa — Guia para Claude Code

Aplicação Laravel de bolão de futebol (Copa do Mundo e competições). Migração do legado HTML/CSS/JS concluída; o projeto está em operação contínua.

## Stack

| Camada | Tecnologia |
|--------|------------|
| Back-end | PHP 8.3, Laravel 13, Breeze (auth) |
| Front-end | Blade, Vite 8, Tailwind CSS 4, Alpine.js |
| Banco | SQLite (dev) / MySQL (prod), Eloquent, migrations |
| API externa | footballdata.io via `FootballdataService` (proxy em `/api/footballdata`) |
| Testes | PHPUnit 12 (`php artisan test`) |
| Build | `npm run dev` / `npm run build` |

## Domínio principal

- **Bolão** (`Bolao`): slug, pontuação, acesso (empresa/link/público), convidados sem conta
- **Jogo** (`Jogo`): partidas, placares, pênaltis, status ao vivo
- **Palpite** (`Palpite`): apostas dos participantes
- **Participante** (`Participante`): usuários e convidados no bolão
- **Usuario** (`Usuario`): autenticação custom (`UsuarioProvider`), tabela `usuarios`

## Estrutura de pastas

```
app/
  Http/Controllers/     # Bolao*, Dashboard, Footballdata, Auth/*, Profile
  Http/Requests/        # Form Requests (auth, profile)
  Models/               # Bolao, Jogo, Palpite, Participante, Usuario
  Services/             # BolaoDataService, BolaoJogoService, FootballdataService, etc.
  Auth/                 # UsuarioProvider
  Console/Commands/     # SyncBolaoPlacares
database/migrations/    # Prefixos bol_, jog_, pal_, par_, sel_
database/seeders/       # BolaoCopa2026Seeder
resources/views/        # Blade (bolao/, auth/, layouts/, partials/, components/)
resources/css/          # app-*.css, landing/, bolao/, legacy-bolao.css
resources/js/           # entry-*.js, legacy/*.js (funções globais window.*)
routes/web.php          # Rotas públicas do bolão + dashboard autenticado
routes/auth.php         # Rotas Breeze adaptadas
tests/Feature/          # Auth, BolaoConvidadoEntrada, Profile
```

## Rotas críticas

- `/` — landing
- `/bolao-{slug}` — tela do bolão (pública)
- `/bolao-{slug}/data.js` — dados JSON para o JS legado
- `/api/footballdata/{path}` — proxy da API (chave no servidor)
- `/dashboard` — painel autenticado
- `/atualizar-api` — sync manual de placares

## Regras do projeto

1. **Preservar o visual legado** — não redesenhar; CSS/JS legado em `resources/js/legacy/`
2. **Funções globais** — o JS legado usa `window.*`; não quebrar sem motivo
3. **API key** — nunca expor `FOOTBALLDATA_API_KEY` no front-end; usar proxy
4. **Prefixos de coluna** — models usam `bol_`, `jog_`, `pal_`, etc.; respeitar
5. **Idioma** — mensagens de validação e UI em português
6. **Escopo mínimo** — mudanças focadas; não refatorar o que não foi pedido

## Orquestração de agentes (OBRIGATÓRIO para implementação)

Para **qualquer tarefa que altere código**, use o comando `/orquestrar` em vez de implementar direto.

Fluxo:
1. **Orquestrador** classifica a tarefa e escolhe o agente
2. **Agente operacional** implementa dentro do escopo permitido
3. **Validador** (opcional) confere o resultado

Agentes disponíveis: `orquestrador`, `explorador`, `frontend`, `backend`, `banco-dados`, `integracao-api`, `testes`, `validador`

## Comandos úteis

```bash
composer dev          # serve + queue + logs + vite
php artisan test      # testes
php artisan migrate   # migrations
npm run build         # build de produção
php artisan bolao:sync-placares  # sync API (se existir)
```

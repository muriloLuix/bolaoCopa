# Bolão Copa 2026

Site estático (HTML + CSS + JS) para acompanhar o bolão da Copa do Mundo da empresa.

## Como atualizar os resultados

Os placares reais ficam em `resultados.json`. Edite esse arquivo manualmente conforme os jogos terminam, depois faça o deploy novamente na Vercel (ou git push se conectado ao GitHub) para todos verem o resultado atualizado.

O mata-mata segue a estrutura da Copa 2026: **16 avos** → **oitavas** → **quartas** → **semifinais** (Chave A e Chave B).

1. Abra `resultados.json`
2. Localize o jogo pela chave `TimeCasa-TimeFora` (ex.: `Brasil-Marrocos`)
3. Troque `null` pelo placar real: `{ "casa": 2, "fora": 1 }`
4. Salve o arquivo
5. Publique a atualização:
   - **Com GitHub conectado:** `git add resultados.json` → `git commit --trailer "Co-authored-by: Cursor <cursoragent@cursor.com>"` → `git push` (a Vercel redeploya automaticamente)
   - **Sem GitHub:** rode `vercel --prod` no terminal

> `null` nos dois campos significa que o jogo ainda não aconteceu. Só preencha quando o jogo terminar (0×0 é válido: `{ "casa": 0, "fora": 0 }`).

## Editar palpites

Os palpites fixos de cada participante ficam em `data.js`.

## Testar localmente

```bash
npx serve .
```

Abra `http://localhost:3000`. O `fetch` de `resultados.json` não funciona abrindo o `index.html` direto pelo explorador de arquivos.

## Deploy na Vercel

```bash
npm i -g vercel
vercel          # preview
vercel --prod   # produção
```

## Estrutura

```
index.html            # landing page do Pitaquinho
bolao-copa.html       # app do Bolão Copa 2026 (lê de resultados.json)
styles/               # design system (tokens, base, componentes, layout, landing)
landing.js            # interações da landing
style.css             # estilos do app da Copa
script.js             # lógica e renderização do bolão
data.js               # participantes, chaves (mata-mata) e palpites
resultados.json       # placares reais do bolão (fonte da verdade, manual)
api/football.js       # proxy serverless para a football-data.org (token protegido)
api-football-data.js  # cliente front-end que consome o proxy
```

## Integração com a football-data.org (dados ao vivo)

O navegador **não** fala direto com a football-data.org (ela bloqueia CORS e o token
não pode ficar exposto no front). Por isso existe um **proxy serverless** em
`api/football.js`, que roda na Vercel e guarda o token no servidor.

### Configurar o token
1. Registre-se grátis em <https://www.football-data.org/client/register> e copie seu token.
2. **Produção (Vercel):** Project → Settings → Environment Variables → adicione
   `FOOTBALL_DATA_TOKEN` com o valor do token e faça redeploy.
3. **Local:** crie um arquivo `.env` (veja `.env.example`) com `FOOTBALL_DATA_TOKEN=...`
   e rode `vercel dev` (o `npx serve`/Live Server **não** executa funções serverless).

### Testar
```bash
# depois de configurar o token e rodar `vercel dev`
curl "http://localhost:3000/api/football?path=/competitions/PL/matches&status=SCHEDULED"
```
Do front-end, use o cliente já pronto (`api-football-data.js`):
```js
const dados = await FootballDataApi.jogos("PL", { status: "SCHEDULED" });
```

> ⚠️ Cobertura: o plano **gratuito** cobre ligas como Premier League, Brasileirão,
> La Liga etc., mas **não** a Copa do Mundo 2026. Por isso o Bolão da Copa continua
> usando `resultados.json` (manual); o proxy serve as demais competições da plataforma.
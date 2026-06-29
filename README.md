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
index.html        # página principal
style.css         # estilos
script.js         # lógica e renderização
data.js           # participantes, chaves (mata-mata) e palpites
resultados.json   # placares reais (fonte da verdade)
```
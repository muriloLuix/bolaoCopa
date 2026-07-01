/**
 * Proxy serverless para a API-Football v3 (Vercel Function).
 * @see https://www.api-football.com/documentation-v3
 *
 * Por que existe:
 *  - Segurança: a chave fica SÓ no servidor (env API_FOOTBALL_KEY), nunca no navegador.
 *  - CORS: chamadas diretas do browser expõem a chave; o proxy resolve.
 *
 * Uso a partir do front-end (mesma origem, sem chave) — mesmo contrato do proxy Laravel:
 *   GET /api/football?endpoint=fixtures&league=39&season=2025
 *   GET /api/football?endpoint=standings&league=71&season=2025
 *   GET /api/football?endpoint=fixtures&live=all
 *   GET /api/football?endpoint=status
 *
 * Só endpoints de LEITURA são permitidos (allowlist abaixo). A API é GET-only.
 */

const BASE = "https://v3.football.api-sports.io";

// Allowlist de endpoints de leitura da API-Football v3.
const ALLOWED_ENDPOINTS = new Set([
  "status", "timezone", "countries", "seasons",
  "leagues", "teams", "teams/statistics", "teams/seasons", "teams/countries",
  "venues", "standings",
  "fixtures", "fixtures/rounds", "fixtures/headtohead", "fixtures/events",
  "fixtures/lineups", "fixtures/statistics", "fixtures/players",
  "players", "players/squads", "players/topscorers", "players/topassists",
  "predictions", "injuries", "coachs", "trophies", "sidelined", "transfers",
  "odds", "odds/live"
]);

module.exports = async (req, res) => {
  const key = process.env.API_FOOTBALL_KEY;
  if (!key) {
    return res.status(503).json({
      error: "chave_ausente",
      message: "Configure a variável de ambiente API_FOOTBALL_KEY na Vercel."
    });
  }

  if (req.method !== "GET") {
    res.setHeader("Allow", "GET");
    return res.status(405).json({ error: "method_not_allowed" });
  }

  const endpoint = String(req.query.endpoint || "").trim().replace(/^\/+/, "");
  if (!ALLOWED_ENDPOINTS.has(endpoint)) {
    return res.status(400).json({
      error: "endpoint_invalido",
      message: "Endpoint não permitido. Ex.: fixtures, standings, leagues, teams, status."
    });
  }

  // Repassa todos os filtros da query, exceto o seletor "endpoint".
  const params = new URLSearchParams();
  for (const [chave, valor] of Object.entries(req.query)) {
    if (chave === "endpoint") continue;
    if (valor != null && valor !== "") {
      params.set(chave, String(valor));
    }
  }
  const qs = params.toString();
  const url = `${BASE}/${endpoint}${qs ? `?${qs}` : ""}`;

  try {
    const upstream = await fetch(url, {
      headers: { "x-apisports-key": key, Accept: "application/json" }
    });

    const body = await upstream.text();

    // Cache de borda curto: alivia o limite do plano grátis (~100 req/dia).
    res.setHeader("Cache-Control", "public, s-maxage=60, stale-while-revalidate=300");
    res.setHeader("Content-Type", "application/json; charset=utf-8");
    return res.status(upstream.status).send(body);
  } catch (err) {
    return res.status(502).json({
      error: "falha_upstream",
      message: "Não foi possível consultar a API-Football.",
      detail: String(err && err.message ? err.message : err)
    });
  }
};

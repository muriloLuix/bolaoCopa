/**
 * Cliente front-end da Footballdata.io — via proxy próprio (/api/footballdata).
 * @see https://footballdata.io/documentation
 *
 * O navegador NUNCA fala direto com a API: a chave (Bearer) fica no servidor.
 * Resposta: { success, data, meta, pagination? }
 */
const Footballdata = {
  proxyUrl: "/api/footballdata",

  async get(path, params = {}) {
    const clean = String(path).replace(/^\//, "");
    const query = new URLSearchParams(params);
    const qs = query.toString();
    const url = `${this.proxyUrl}/${clean}${qs ? `?${qs}` : ""}`;

    const res = await fetch(url, { headers: { Accept: "application/json" } });

    const json = await res.json().catch(() => ({}));

    if (!res.ok || json.success === false) {
      const msg = json?.error?.message || json?.message || `HTTP ${res.status}`;
      throw new Error(`Footballdata.io: ${msg}`);
    }

    return json;
  },

  ligas() {
    return this.get("leagues");
  },

  jogosLiga(leagueId, params = {}) {
    return this.get(`leagues/${leagueId}/matches`, params);
  },

  classificacao(leagueId) {
    return this.get(`leagues/${leagueId}/standings`);
  },

  resultadosRecentes() {
    return this.get("fixtures/results");
  },

  aoVivo() {
    return this.get("fixtures/live");
  },

  jogosHoje() {
    return this.get("fixtures/today");
  },

  jogosPorData(data) {
    return this.get(`matches/date/${data}`);
  },

  uso() {
    return this.get("account/usage");
  },

  /** Retorna % de uso da cota (0–100) ou null. */
  async percentualUso() {
    try {
      const json = await this.uso();
      const data = json.data ?? json.meta ?? {};
      const used = Number(data.requests_used ?? data.used ?? 0);
      const limit = Number(data.requests_limit ?? data.limit ?? 0);
      if (!limit) return null;
      return Math.min(100, Math.round((used / limit) * 100));
    } catch {
      return null;
    }
  }
};

window.Footballdata = Footballdata;

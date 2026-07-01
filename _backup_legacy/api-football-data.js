/**
 * Cliente front-end da football-data.org — via proxy serverless próprio.
 * @see https://www.football-data.org/documentation/quickstart
 *
 * O navegador NUNCA fala direto com a football-data.org (CORS + segurança do token).
 * Todas as chamadas passam por /api/football, onde o token fica protegido no servidor.
 *
 * Observação: em desenvolvimento local, a rota /api só funciona com `vercel dev`.
 * Abrindo por Live Server / npx serve, o proxy não existe — as chamadas vão falhar
 * (o app da Copa continua usando resultados.json e não depende disto).
 */
const FootballDataApi = {
  proxyUrl: "/api/football",

  async get(path, filtros = {}) {
    const params = new URLSearchParams({ path, ...filtros });
    const res = await fetch(`${this.proxyUrl}?${params.toString()}`, {
      headers: { Accept: "application/json" }
    });
    if (!res.ok) {
      let detalhe = "";
      try {
        detalhe = (await res.json())?.message || "";
      } catch (_) {}
      throw new Error(`Proxy football-data respondeu ${res.status}${detalhe ? ` — ${detalhe}` : ""}`);
    }
    return res.json();
  },

  competicao(code) {
    return this.get(`/competitions/${code}`);
  },

  jogos(code, filtros = {}) {
    return this.get(`/competitions/${code}/matches`, filtros);
  },

  classificacao(code, filtros = {}) {
    return this.get(`/competitions/${code}/standings`, filtros);
  },

  times(code, filtros = {}) {
    return this.get(`/competitions/${code}/teams`, filtros);
  }
};

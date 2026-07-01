/**
 * Cliente preparado para integração com football-data.org v4.
 * @see https://www.football-data.org/documentation/quickstart
 *
 * Em produção, o token deve ficar em um proxy serverless (Vercel Function, etc.)
 * para evitar expor a chave no navegador e contornar CORS.
 */
const FootballDataApi = {
  baseUrl: FOOTBALL_DATA_API.baseUrl,

  headers(token) {
    return {
      [FOOTBALL_DATA_API.header]: token,
      Accept: "application/json"
    };
  },

  async get(path, token) {
    const res = await fetch(`${this.baseUrl}${path}`, {
      headers: this.headers(token)
    });
    if (!res.ok) {
      throw new Error(`football-data.org respondeu ${res.status} em ${path}`);
    }
    return res.json();
  },

  competicao(code, token) {
    return this.get(`/competitions/${code}`, token);
  },

  jogos(code, filtros = {}, token) {
    const qs = new URLSearchParams(filtros).toString();
    const path = `/competitions/${code}/matches${qs ? `?${qs}` : ""}`;
    return this.get(path, token);
  },

  classificacao(code, filtros = {}, token) {
    const qs = new URLSearchParams(filtros).toString();
    const path = `/competitions/${code}/standings${qs ? `?${qs}` : ""}`;
    return this.get(path, token);
  },

  times(code, filtros = {}, token) {
    const qs = new URLSearchParams(filtros).toString();
    const path = `/competitions/${code}/teams${qs ? `?${qs}` : ""}`;
    return this.get(path, token);
  }
};

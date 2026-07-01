/**
 * Cliente front-end da API-Football v3 — via proxy próprio (/api/football).
 * @see https://www.api-football.com/documentation-v3
 *
 * O navegador NUNCA fala direto com a API-Football: a chave (x-apisports-key) fica
 * protegida no servidor. Todas as chamadas passam por /api/football?endpoint=...&<filtros>.
 *
 * A resposta segue o envelope padrão da API:
 *   { get, parameters, errors, results, paging, response }
 * O array "response" é onde ficam os dados; "errors" vem vazio em caso de sucesso.
 */
const ApiFootball = {
  proxyUrl: "/api/football",

  async get(endpoint, params = {}) {
    const query = new URLSearchParams({ endpoint, ...params });
    const res = await fetch(`${this.proxyUrl}?${query.toString()}`, {
      headers: { Accept: "application/json" }
    });

    if (!res.ok) {
      let detalhe = "";
      try {
        detalhe = (await res.json())?.message || "";
      } catch (_) {}
      throw new Error(`Proxy API-Football respondeu ${res.status}${detalhe ? ` — ${detalhe}` : ""}`);
    }

    const json = await res.json();

    // A API pode devolver "errors" como array (vazio no sucesso) ou objeto com mensagens.
    const erros = json?.errors;
    const temErro = Array.isArray(erros)
      ? erros.length > 0
      : erros && typeof erros === "object" && Object.keys(erros).length > 0;
    if (temErro) {
      throw new Error(`API-Football retornou erros: ${JSON.stringify(erros)}`);
    }

    return json;
  },

  // Atalhos para os endpoints mais usados (todos aceitam filtros por query).
  status() {
    return this.get("status");
  },

  ligas(filtros = {}) {
    return this.get("leagues", filtros);
  },

  jogos(filtros = {}) {
    return this.get("fixtures", filtros);
  },

  aoVivo() {
    return this.get("fixtures", { live: "all" });
  },

  classificacao(filtros = {}) {
    return this.get("standings", filtros);
  },

  times(filtros = {}) {
    return this.get("teams", filtros);
  }
};

// [Migração Laravel/Vite] Expõe o cliente para os demais scripts do bundle.
window.ApiFootball = ApiFootball;

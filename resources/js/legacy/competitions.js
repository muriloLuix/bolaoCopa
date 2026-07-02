/**
 * Catálogo de competições alinhado à Footballdata.io.
 * @see https://footballdata.io/documentation
 *
 * Cada competição tem `leagueId` (ID na Footballdata.io). Descubra em GET /leagues.
 * Copa do Mundo 2026: configure FOOTBALLDATA_WC_LEAGUE_ID no .env do servidor.
 */
const FOOTBALLDATA = {
  baseUrl: "https://footballdata.io/api/v1",
  header: "Authorization: Bearer",
  version: "v1",
  rateLimit: "cota mensal conforme seu plano (consulte /account/usage)"
};

const COMPETICOES = [
  {
    id: "wc",
    leagueId: null,
    nome: "Copa do Mundo",
    regiao: "Mundo",
    tipo: "CUP",
    ativo: true,
    icon: "trophy",
    cor: "#047857",
    descricao: "Bolão da empresa — palpites, ranking e chaveamento com atualização opcional em tempo real."
  },
  {
    id: "cl",
    leagueId: null,
    nome: "Champions League",
    regiao: "Europa",
    tipo: "CUP",
    ativo: false,
    icon: "star",
    cor: "#1e3a8a",
    descricao: "Jogos, classificação e mata-mata da principal competição europeia."
  },
  {
    id: "pl",
    leagueId: null,
    nome: "Premier League",
    regiao: "Inglaterra",
    tipo: "LEAGUE",
    ativo: false,
    icon: "crown",
    cor: "#4c1d95",
    descricao: "Tabela, rodadas e resultados da elite do futebol inglês."
  },
  {
    id: "pd",
    leagueId: null,
    nome: "La Liga",
    regiao: "Espanha",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#be123c",
    descricao: "Campeonato espanhol com jogos e standings por rodada."
  },
  {
    id: "bl1",
    leagueId: null,
    nome: "Bundesliga",
    regiao: "Alemanha",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#b91c1c",
    descricao: "1. Bundesliga — calendário, resultados e tabela."
  },
  {
    id: "sa",
    leagueId: null,
    nome: "Serie A",
    regiao: "Itália",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#047857",
    descricao: "Campeonato italiano com dados de times e partidas."
  },
  {
    id: "fl1",
    leagueId: null,
    nome: "Ligue 1",
    regiao: "França",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#1e40af",
    descricao: "Primeira divisão francesa — jogos e classificação."
  },
  {
    id: "bsa",
    leagueId: null,
    nome: "Brasileirão Série A",
    regiao: "Brasil",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#16a34a",
    descricao: "Campeonato Brasileiro — calendário e classificação."
  }
];

const RECURSOS_API = [
  {
    id: "fixtures",
    titulo: "Jogos",
    icon: "calendar-days",
    endpoint: (comp) => comp.leagueId ? `/leagues/${comp.leagueId}/matches` : "/fixtures/today",
    filtros: "league_id, page, limit, date",
    descricao: "Partidas com placar, status e horários."
  },
  {
    id: "standings",
    titulo: "Classificação",
    icon: "table-list",
    endpoint: (comp) => comp.leagueId ? `/leagues/${comp.leagueId}/standings` : "/leagues",
    filtros: "league_id",
    descricao: "Tabela com pontos, vitórias, saldo e posição."
  },
  {
    id: "live",
    titulo: "Ao vivo",
    icon: "satellite-dish",
    endpoint: () => "/fixtures/live",
    filtros: "—",
    descricao: "Partidas em andamento neste momento."
  },
  {
    id: "results",
    titulo: "Resultados",
    icon: "futbol",
    endpoint: () => "/fixtures/results",
    filtros: "—",
    descricao: "Últimos jogos finalizados."
  },
  {
    id: "usage",
    titulo: "Uso da API",
    icon: "gauge-high",
    endpoint: () => "/account/usage",
    filtros: "—",
    descricao: "Cota consumida do seu plano (requisições/mês)."
  }
];

function competicaoPorId(id) {
  return COMPETICOES.find((c) => c.id === id) || COMPETICOES[0];
}

function endpointUrl(path) {
  return `${FOOTBALLDATA.baseUrl}${path}`;
}

window.FOOTBALLDATA = FOOTBALLDATA;
window.COMPETICOES = COMPETICOES;
window.RECURSOS_API = RECURSOS_API;
window.competicaoPorId = competicaoPorId;
window.endpointUrl = endpointUrl;

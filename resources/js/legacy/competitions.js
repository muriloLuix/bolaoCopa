/**
 * Catálogo de competições alinhado à API-Football v3.
 * @see https://www.api-football.com/documentation-v3
 * @see https://v3.football.api-sports.io/leagues (IDs numéricos de cada liga/copa)
 *
 * Cada competição tem um `league` (ID numérico da API-Football) e um `season` de
 * exemplo. A Copa do Mundo 2026 é `league: 1, season: 2026`.
 */
const API_FOOTBALL = {
  baseUrl: "https://v3.football.api-sports.io",
  header: "x-apisports-key",
  version: "v3",
  rateLimit: "100 requisições/dia (plano gratuito)"
};

const COMPETICOES = [
  {
    id: "wc",
    league: 1,
    season: 2026,
    nome: "Copa do Mundo",
    regiao: "Mundo",
    tipo: "CUP",
    ativo: true,
    icon: "trophy",
    cor: "#047857",
    descricao: "Bolão da empresa — palpites, ranking e chaveamento em tempo real."
  },
  {
    id: "cl",
    league: 2,
    season: 2025,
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
    league: 39,
    season: 2025,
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
    league: 140,
    season: 2025,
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
    league: 78,
    season: 2025,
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
    league: 135,
    season: 2025,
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
    league: 61,
    season: 2025,
    nome: "Ligue 1",
    regiao: "França",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#1e40af",
    descricao: "Primeira divisão francesa — jogos e classificação."
  },
  {
    id: "ded",
    league: 88,
    season: 2025,
    nome: "Eredivisie",
    regiao: "Holanda",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#c2410c",
    descricao: "Liga holandesa com fixtures e tabela atualizada."
  },
  {
    id: "ppl",
    league: 94,
    season: 2025,
    nome: "Primeira Liga",
    regiao: "Portugal",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#15803d",
    descricao: "Campeonato português — rodadas e resultados."
  },
  {
    id: "elc",
    league: 40,
    season: 2025,
    nome: "Championship",
    regiao: "Inglaterra",
    tipo: "LEAGUE",
    ativo: false,
    icon: "layer-group",
    cor: "#1d4ed8",
    descricao: "Segunda divisão inglesa com tabela e jogos."
  },
  {
    id: "bsa",
    league: 71,
    season: 2025,
    nome: "Brasileirão Série A",
    regiao: "Brasil",
    tipo: "LEAGUE",
    ativo: false,
    icon: "shield-halved",
    cor: "#16a34a",
    descricao: "Campeonato Brasileiro — calendário e classificação."
  },
  {
    id: "ec",
    league: 4,
    season: 2028,
    nome: "Eurocopa",
    regiao: "Europa",
    tipo: "CUP",
    ativo: false,
    icon: "trophy",
    cor: "#1e40af",
    descricao: "Campeonato Europeu de seleções — fases e eliminatórias."
  }
];

const RECURSOS_API = [
  {
    id: "fixtures",
    titulo: "Jogos",
    icon: "calendar-days",
    endpoint: (comp) => `/fixtures?league=${comp.league}&season=${comp.season}`,
    filtros: "league, season, date, team, live, status, round",
    descricao: "Fixtures, placares e status (NS, 1H, HT, 2H, FT, LIVE)."
  },
  {
    id: "standings",
    titulo: "Classificação",
    icon: "table-list",
    endpoint: (comp) => `/standings?league=${comp.league}&season=${comp.season}`,
    filtros: "league, season, team",
    descricao: "Tabela com pontos, vitórias, saldo e posição."
  },
  {
    id: "teams",
    titulo: "Times",
    icon: "users",
    endpoint: (comp) => `/teams?league=${comp.league}&season=${comp.season}`,
    filtros: "league, season, id, search, country",
    descricao: "Times participantes da temporada."
  },
  {
    id: "leagues",
    titulo: "Liga",
    icon: "database",
    endpoint: (comp) => `/leagues?id=${comp.league}&season=${comp.season}`,
    filtros: "id, season, country, current, code",
    descricao: "Metadados, temporadas e cobertura da competição."
  }
];

function competicaoPorId(id) {
  return COMPETICOES.find((c) => c.id === id) || COMPETICOES[0];
}

function endpointUrl(path) {
  return `${API_FOOTBALL.baseUrl}${path}`;
}

// [Migração Laravel/Vite] Expõe as globais para os demais scripts do bundle (landing + bolão).
window.API_FOOTBALL = API_FOOTBALL;
window.COMPETICOES = COMPETICOES;
window.RECURSOS_API = RECURSOS_API;
window.competicaoPorId = competicaoPorId;
window.endpointUrl = endpointUrl;

/**
 * Catálogo de competições alinhado ao tier gratuito da football-data.org.
 * @see https://www.football-data.org/coverage
 * @see https://www.football-data.org/documentation/quickstart
 */
const FOOTBALL_DATA_API = {
  baseUrl: "https://api.football-data.org/v4",
  header: "X-Auth-Token",
  rateLimit: "10 requisições/min (plano gratuito)"
};

const COMPETICOES = [
  {
    id: "wc",
    code: "WC",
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
    code: "CL",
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
    code: "PL",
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
    code: "PD",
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
    code: "BL1",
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
    code: "SA",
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
    code: "FL1",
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
    code: "DED",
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
    code: "PPL",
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
    code: "ELC",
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
    code: "BSA",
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
    code: "EC",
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
    id: "matches",
    titulo: "Jogos",
    icon: "calendar-days",
    endpoint: (code) => `/competitions/${code}/matches`,
    filtros: "dateFrom, dateTo, matchday, status, stage, season",
    descricao: "Fixtures, placares e status (SCHEDULED, LIVE, FINISHED)."
  },
  {
    id: "standings",
    titulo: "Classificação",
    icon: "table-list",
    endpoint: (code) => `/competitions/${code}/standings`,
    filtros: "season, matchday, date",
    descricao: "Tabela com pontos, vitórias, saldo e posição."
  },
  {
    id: "teams",
    titulo: "Times",
    icon: "users",
    endpoint: (code) => `/competitions/${code}/teams`,
    filtros: "season",
    descricao: "Elenco participante da temporada atual."
  },
  {
    id: "competition",
    titulo: "Competição",
    icon: "database",
    endpoint: (code) => `/competitions/${code}`,
    filtros: "—",
    descricao: "Metadados, temporada corrente e área."
  }
];

function competicaoPorId(id) {
  return COMPETICOES.find((c) => c.id === id) || COMPETICOES[0];
}

function endpointUrl(code, path) {
  return `${FOOTBALL_DATA_API.baseUrl}${path}`;
}

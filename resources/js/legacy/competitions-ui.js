let competicaoAtual = "wc";

const SIDEBAR_STORAGE_KEY = "pitaquinho-bolao-sidebar";

function renderSidebar() {
  const sidebar = document.getElementById("sidebar");
  if (!sidebar) return;

  const ativas = COMPETICOES.filter((c) => c.ativo);
  const futuras = COMPETICOES.filter((c) => !c.ativo);

  const item = (c) => `
    <button
      type="button"
      class="sidebar-item${competicaoAtual === c.id ? " sidebar-item--active" : ""}${c.ativo ? "" : " sidebar-item--soon"}"
      data-competition="${c.id}"
      title="${c.nome}"
      aria-current="${competicaoAtual === c.id ? "page" : "false"}"
      style="--comp-cor: ${c.cor}"
    >
      <span class="sidebar-item-icon">${faIcon(c.icon)}</span>
      <span class="sidebar-item-body">
        <span class="sidebar-item-nome">${c.nome}</span>
        <span class="sidebar-item-meta">${c.regiao}</span>
      </span>
      ${c.ativo ? '<span class="sidebar-live-dot" title="Em andamento" aria-hidden="true"></span>' : ""}
    </button>`;

  sidebar.innerHTML = `
    <div class="sidebar-head">
      <a class="sidebar-brand" href="/" title="Voltar ao Pitaquinho">
        <span class="sidebar-brand-icon sidebar-brand-icon--logo">
          <img src="/images/logoPitaquinho.png" alt="" width="32" height="32" decoding="async">
        </span>
        <span class="sidebar-brand-copy">
          <strong>Pitaquinho</strong>
          <span>Início</span>
        </span>
      </a>
      <button type="button" class="sidebar-collapse" id="sidebar-collapse" aria-controls="sidebar" aria-expanded="true" aria-label="Minimizar menu">
        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
      </button>
    </div>
    <nav class="sidebar-nav" aria-label="Competições">
      ${ativas.length ? `<p class="sidebar-section">Competição ativa</p>${ativas.map(item).join("")}` : ""}
      ${futuras.length ? `<p class="sidebar-section">Em breve</p>${futuras.map(item).join("")}` : ""}
    </nav>
    <footer class="sidebar-footer">
      <a href="https://footballdata.io/documentation" target="_blank" rel="noopener noreferrer" class="sidebar-footer-link" title="Footballdata.io">
        <i class="fa-solid fa-database" aria-hidden="true"></i>
        <span class="sidebar-footer-text">Footballdata.io</span>
      </a>
    </footer>`;

  atualizarBotaoSidebar();
}

function renderPlaceholder(comp) {
  const recursos = RECURSOS_API.map(
    (r) => `
    <article class="api-card">
      <header class="api-card-header">
        <h3>${faIcon(r.icon, "api-card-fa")} ${r.titulo}</h3>
        <span class="api-card-tag">GET</span>
      </header>
      <code class="api-card-endpoint">${endpointUrl(r.endpoint(comp))}</code>
      <p class="api-card-desc">${r.descricao}</p>
      <p class="api-card-filtros"><span>Filtros:</span> ${r.filtros}</p>
    </article>`
  ).join("");

  const tipoLabel = comp.tipo === "CUP" ? "Copa" : "Liga";

  return `
    <div class="placeholder-view">
      <header class="placeholder-hero" style="--hero-cor: ${comp.cor}">
        <div class="placeholder-hero-inner">
          <span class="placeholder-hero-icon">${faIcon(comp.icon)}</span>
          <div>
            <p class="placeholder-hero-kicker">${comp.regiao} \u00B7 ${tipoLabel}${comp.leagueId ? ` \u00B7 <code>league=${comp.leagueId}</code>` : ""}</p>
            <h2 class="placeholder-hero-titulo">${comp.nome}</h2>
            <p class="placeholder-hero-desc">${comp.descricao}</p>
          </div>
          <span class="placeholder-badge">${faIcon("hammer", "placeholder-badge-fa")} Em desenvolvimento</span>
        </div>
      </header>

      <section class="placeholder-section" aria-labelledby="preview-${comp.id}">
        <h3 id="preview-${comp.id}" class="placeholder-section-titulo">Prévia do que virá</h3>
        <p class="placeholder-section-sub">Interface preparada para consumir a API ${FOOTBALLDATA.version} — autenticação via header <code>${FOOTBALLDATA.header}</code>.</p>
        <div class="preview-grid">
          <article class="preview-card preview-card--disabled">
            <span class="preview-card-icon">${faIcon("calendar-days")}</span>
            <h4>Próximos jogos</h4>
            <p>Calendário com status, horários e confrontos.</p>
          </article>
          <article class="preview-card preview-card--disabled">
            <span class="preview-card-icon">${faIcon("table-list")}</span>
            <h4>Classificação</h4>
            <p>Tabela com pontos, jogos e saldo de gols.</p>
          </article>
          <article class="preview-card preview-card--disabled">
            <span class="preview-card-icon">${faIcon("futbol")}</span>
            <h4>Resultados</h4>
            <p>Placares finais e histórico por rodada.</p>
          </article>
          <article class="preview-card preview-card--disabled">
            <span class="preview-card-icon">${faIcon("users")}</span>
            <h4>Times</h4>
            <p>Clubes participantes da temporada.</p>
          </article>
        </div>
      </section>

      <section class="placeholder-section" aria-labelledby="api-${comp.id}">
        <h3 id="api-${comp.id}" class="placeholder-section-titulo">Endpoints da API</h3>
        <div class="api-grid">${recursos}</div>
      </section>
    </div>`;
}

function criarViewsPlaceholder() {
  const container = document.getElementById("competition-views");
  if (!container) return;

  COMPETICOES.filter((c) => !c.ativo).forEach((comp) => {
    const view = document.createElement("div");
    view.id = `view-${comp.id}`;
    view.className = "competition-view";
    view.hidden = true;
    view.innerHTML = renderPlaceholder(comp);
    container.appendChild(view);
  });
}

function atualizarHeader(comp) {
  const header = document.getElementById("site-header");
  const title = document.querySelector(".header-title");
  const stats = document.querySelector(".header-stats");

  if (comp.id === "wc") {
    if (header) header.style.background = "";
    if (title) title.textContent = "Bolão Copa 2026";
    if (stats) stats.hidden = false;
    document.title = "Bolão Copa 2026 — Pitaquinho";
    document.querySelector('meta[name="theme-color"]')?.setAttribute("content", "#073b2f");
  } else {
    if (header) header.style.background = comp.cor;
    if (title) title.textContent = comp.nome;
    if (stats) stats.hidden = true;
    document.title = `${comp.nome} — Pitaquinho`;
    document.querySelector('meta[name="theme-color"]')?.setAttribute("content", comp.cor);
  }
}

function alternarCompeticao(id) {
  const comp = competicaoPorId(id);
  competicaoAtual = comp.id;

  document.querySelectorAll(".competition-view").forEach((view) => {
    view.hidden = view.id !== `view-${comp.id}`;
  });

  document.querySelectorAll(".sidebar-item").forEach((btn) => {
    const ativo = btn.dataset.competition === comp.id;
    btn.classList.toggle("sidebar-item--active", ativo);
    btn.setAttribute("aria-current", ativo ? "page" : "false");
  });

  const bottomNav = document.querySelector(".tabs--bottom");
  if (bottomNav) {
    bottomNav.hidden = comp.id !== "wc" || !window.matchMedia("(max-width: 640px)").matches;
  }

  atualizarHeader(comp);
  syncHeaderHeight?.();
}

function sidebarEstaMinimizada() {
  return document.querySelector(".app-shell")?.classList.contains("sidebar-is-collapsed") ?? false;
}

function atualizarBotaoSidebar() {
  const btn = document.getElementById("sidebar-collapse");
  if (!btn) return;

  const minimizada = sidebarEstaMinimizada();
  btn.setAttribute("aria-expanded", minimizada ? "false" : "true");
  btn.setAttribute("aria-label", minimizada ? "Expandir menu" : "Minimizar menu");
}

function alternarSidebarMinimizada() {
  const shell = document.querySelector(".app-shell");
  if (!shell) return;

  shell.classList.toggle("sidebar-is-collapsed");
  try {
    localStorage.setItem(SIDEBAR_STORAGE_KEY, sidebarEstaMinimizada() ? "minimized" : "expanded");
  } catch (_) {}

  atualizarBotaoSidebar();
  syncHeaderHeight?.();
}

function initCompetitionNav() {
  criarViewsPlaceholder();
  renderSidebar();

  const shell = document.querySelector(".app-shell");

  try {
    const saved = localStorage.getItem(SIDEBAR_STORAGE_KEY);
    if (saved === "minimized" || saved === "collapsed") {
      shell?.classList.add("sidebar-is-collapsed");
    }
  } catch (_) {}

  document.getElementById("sidebar")?.addEventListener("click", (e) => {
    if (e.target.closest("#sidebar-collapse")) {
      alternarSidebarMinimizada();
      return;
    }

    const btn = e.target.closest("[data-competition]");
    if (!btn) return;
    alternarCompeticao(btn.dataset.competition);
  });

  window.addEventListener("resize", () => {
    const bottomNav = document.querySelector(".tabs--bottom");
    if (bottomNav && competicaoAtual === "wc") {
      bottomNav.hidden = !window.matchMedia("(max-width: 640px)").matches;
    }
    syncHeaderHeight?.();
  });

  atualizarBotaoSidebar();
}

// [Migração Laravel/Vite] Expõe a função usada pelo script.js do bundle.
window.initCompetitionNav = initCompetitionNav;

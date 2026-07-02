let competicaoAtual = "wc";

function renderSidebar() {
  const sidebar = document.getElementById("sidebar");
  if (!sidebar) return;

  const ativas = COMPETICOES.filter((c) => c.ativo);
  const futuras = COMPETICOES.filter((c) => !c.ativo);

  const item = (c) => `
    <button
      type="button"
      class="sidebar-item${competicaoAtual === c.id ? " sidebar-item--active" : ""}"
      data-competition="${c.id}"
      aria-current="${competicaoAtual === c.id ? "page" : "false"}"
      style="--comp-cor: ${c.cor}"
    >
      <span class="sidebar-item-icon">${faIcon(c.icon)}</span>
      <span class="sidebar-item-text">
        <span class="sidebar-item-nome">${c.nome}</span>
        <span class="sidebar-item-regiao">${c.regiao}</span>
      </span>
      ${c.ativo ? '<span class="sidebar-badge sidebar-badge--live">Ao vivo</span>' : '<span class="sidebar-badge sidebar-badge--soon">Em breve</span>'}
    </button>`;

  sidebar.innerHTML = `
    <a class="sidebar-brand" href="/" title="Voltar ao Pitaquinho" style="color: inherit; text-decoration: none;">
      <span class="sidebar-brand-icon">${faIcon("futbol")}</span>
      <div class="sidebar-brand-text">
        <strong>Pitaquinho</strong>
        <span><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar ao início</span>
      </div>
    </a>
    <nav class="sidebar-nav" aria-label="Competições">
      ${ativas.length ? `<p class="sidebar-section">Em andamento</p>${ativas.map(item).join("")}` : ""}
      <p class="sidebar-section">Futuras integrações</p>
      ${futuras.map(item).join("")}
    </nav>
    <footer class="sidebar-footer">
      <p>Dados via <a href="https://footballdata.io/documentation" target="_blank" rel="noopener noreferrer">Footballdata.io</a></p>
      <p class="sidebar-footer-meta">${FOOTBALLDATA.rateLimit}</p>
    </footer>`;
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
  const meta = document.querySelector(".header-meta");
  const alerts = document.getElementById("header-alerts");

  if (comp.id === "wc") {
    if (header) header.style.background = "";
    if (title) title.textContent = "Bolão Copa 2026";
    if (meta) meta.hidden = false;
    if (alerts) alerts.hidden = false;
    document.title = "Bolão Copa 2026";
    document.querySelector('meta[name="theme-color"]')?.setAttribute("content", "#047857");
  } else {
    if (header) header.style.background = comp.cor;
    if (title) title.textContent = comp.nome;
    if (meta) meta.hidden = true;
    if (alerts) alerts.hidden = true;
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
  fecharSidebarMobile();
  syncHeaderHeight?.();
}

function fecharSidebarMobile() {
  document.body.classList.remove("sidebar-open");
  const toggle = document.getElementById("sidebar-toggle");
  if (toggle) toggle.setAttribute("aria-expanded", "false");
}

function initCompetitionNav() {
  criarViewsPlaceholder();
  renderSidebar();

  document.getElementById("sidebar")?.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-competition]");
    if (!btn) return;
    alternarCompeticao(btn.dataset.competition);
  });

  const toggle = document.getElementById("sidebar-toggle");
  const overlay = document.getElementById("sidebar-overlay");

  toggle?.addEventListener("click", () => {
    const aberto = document.body.classList.toggle("sidebar-open");
    toggle.setAttribute("aria-expanded", aberto ? "true" : "false");
  });

  overlay?.addEventListener("click", fecharSidebarMobile);

  window.addEventListener("resize", () => {
    if (window.innerWidth > 900) fecharSidebarMobile();
    const bottomNav = document.querySelector(".tabs--bottom");
    if (bottomNav && competicaoAtual === "wc") {
      bottomNav.hidden = !window.matchMedia("(max-width: 640px)").matches;
    }
  });
}

// [Migração Laravel/Vite] Expõe a função usada pelo script.js do bundle.
window.initCompetitionNav = initCompetitionNav;

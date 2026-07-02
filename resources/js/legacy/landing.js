/**
 * Pitaquinho — Landing page
 * - Menu mobile (hambúrguer)
 * - Render dos cards de competição a partir do catálogo (competitions.js)
 * - Fechamento suave da navegação e feedback do formulário de contato (MOCK)
 */
(function () {
  "use strict";

  /* --- Menu mobile ------------------------------------------------------ */
  const toggle = document.getElementById("nav-toggle");
  const nav = document.getElementById("site-nav");

  function closeNav() {
    document.body.classList.remove("nav-open");
    toggle?.setAttribute("aria-expanded", "false");
  }

  toggle?.addEventListener("click", () => {
    const open = document.body.classList.toggle("nav-open");
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
  });

  nav?.addEventListener("click", (e) => {
    if (e.target.closest("a")) closeNav();
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 1024) closeNav();
  });

  /* --- Menu do usuário autenticado ------------------------------------- */
  const userMenu = document.getElementById("user-menu");
  const userMenuToggle = document.getElementById("user-menu-toggle");
  const userMenuDropdown = document.getElementById("user-menu-dropdown");

  function closeUserMenu() {
    if (!userMenuDropdown || !userMenuToggle) return;
    userMenuDropdown.hidden = true;
    userMenuToggle.setAttribute("aria-expanded", "false");
    userMenu?.classList.remove("is-open");
  }

  userMenuToggle?.addEventListener("click", (event) => {
    event.stopPropagation();
    const open = userMenuDropdown.hidden;
    userMenuDropdown.hidden = !open;
    userMenuToggle.setAttribute("aria-expanded", open ? "true" : "false");
    userMenu?.classList.toggle("is-open", open);
  });

  document.addEventListener("click", (event) => {
    if (!userMenu?.contains(event.target)) closeUserMenu();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") closeUserMenu();
  });

  /* --- Cards de competição --------------------------------------------- */
  const grid = document.getElementById("competition-cards");
  if (grid && typeof COMPETICOES !== "undefined") {
    const tipoLabel = (t) => (t === "CUP" ? "Copa" : "Liga");
    const status = (c) =>
      c.ativo
        ? '<span class="badge badge--live">Ao vivo</span>'
        : '<span class="badge badge--soon">Em breve</span>';

    grid.innerHTML = COMPETICOES.map(
      (c) => `
      <article class="card card--hover competition-card">
        <div class="comp-top">
          <span class="comp-icon" style="--comp-color:${c.cor}"><i class="fa-solid fa-${c.icon}"></i></span>
          ${status(c)}
        </div>
        <div>
          <h3>${c.nome}</h3>
          <p class="comp-region"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> ${c.regiao} · ${tipoLabel(c.tipo)}</p>
        </div>
        <div class="comp-actions">
          <a href="${c.ativo ? "bolao-copa.html" : "criar-bolao.html"}" class="btn btn--secondary btn--sm btn--block">
            ${c.ativo ? "Ver jogos" : "Criar bolão"}
          </a>
        </div>
      </article>`
    ).join("");
  }

  /* --- Formulário de contato (MOCK — sem backend) ---------------------- */
  const form = document.getElementById("contact-form");
  const feedback = document.getElementById("contact-feedback");
  form?.addEventListener("submit", (e) => {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    // MOCK: aqui entraria o POST para o backend de contato.
    const nome = document.getElementById("c-name")?.value?.trim() || "";
    form.reset();
    if (feedback) {
      feedback.textContent = `Obrigado${nome ? ", " + nome : ""}! Recebemos sua mensagem e responderemos em breve.`;
      feedback.style.color = "var(--green-600)";
    }
  });

  /* --- Simulador de planos: extras + taxa sobre prêmio ---------------- */
  const pricingConfig = document.getElementById("pricing-config");
  if (pricingConfig) {
    const extras = pricingConfig.querySelectorAll('input[name="extra"]');
    const prizeInput = document.getElementById("prize-amount");
    const feePercentEl = document.getElementById("fee-percent");
    const feeAmountEl = document.getElementById("fee-amount");
    const feeAmountRow = document.getElementById("fee-amount-row");
    const netPrizeEl = document.getElementById("net-prize");
    const netPrizeRow = document.getElementById("net-prize-row");
    const feeNoteEl = document.getElementById("fee-note");

    const fmtBRL = (n) =>
      n.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
    const fmtPct = (n) =>
      n.toLocaleString("pt-BR", { minimumFractionDigits: 0, maximumFractionDigits: 1 }) + "%";

    function calcFeePercent() {
      let total = 0;
      extras.forEach((cb) => {
        if (cb.checked) total += parseFloat(cb.dataset.fee) || 0;
      });
      return total;
    }

    function updatePricing() {
      const feePercent = calcFeePercent();
      const prize = Math.max(0, parseFloat(prizeInput?.value) || 0);
      const hasExtras = feePercent > 0;
      const feeAmount = prize * (feePercent / 100);
      const netPrize = prize - feeAmount;

      if (feePercentEl) feePercentEl.textContent = fmtPct(feePercent);

      if (!hasExtras) {
        feeAmountRow?.setAttribute("hidden", "");
        netPrizeRow?.setAttribute("hidden", "");
        if (feeNoteEl) {
          feeNoteEl.textContent =
            "Sem extras selecionados — nenhuma taxa sobre o prêmio.";
        }
        return;
      }

      if (prize <= 0) {
        feeAmountRow?.setAttribute("hidden", "");
        netPrizeRow?.setAttribute("hidden", "");
        if (feeNoteEl) {
          feeNoteEl.textContent =
            `Com extras ativos, a taxa será de ${fmtPct(feePercent)} sobre o valor do prêmio quando houver premiação em dinheiro.`;
        }
        return;
      }

      feeAmountRow?.removeAttribute("hidden");
      netPrizeRow?.removeAttribute("hidden");
      if (feeAmountEl) feeAmountEl.textContent = fmtBRL(feeAmount);
      if (netPrizeEl) netPrizeEl.textContent = fmtBRL(netPrize);
      if (feeNoteEl) {
        feeNoteEl.textContent =
          `O Pitaquinho retém ${fmtPct(feePercent)} (${fmtBRL(feeAmount)}) do prêmio para cobrir os extras escolhidos. O restante vai ao vencedor.`;
      }
    }

    extras.forEach((cb) => cb.addEventListener("change", updatePricing));
    prizeInput?.addEventListener("input", updatePricing);
    updatePricing();
  }
})();

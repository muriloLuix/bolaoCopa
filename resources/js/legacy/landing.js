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
    if (window.innerWidth > 900) closeNav();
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
})();

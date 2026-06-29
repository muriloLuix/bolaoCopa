const estadoAbertura = {};

const FASES = [
  { id: "avos16", titulo: "16 avos de final" },
  { id: "oitavas", titulo: "Oitavas de final" },
  { id: "quartas", titulo: "Quartas de final" },
  { id: "semifinais", titulo: "Semifinais" }
];

const bandeiraMap = {};
Object.values(chaves).forEach((chave) => {
  chave.times.forEach((t) => {
    bandeiraMap[t.nome] = t.bandeira;
  });
});

function jogoKey(chaveId, fase, index) {
  return `${chaveId}-${fase}-${index}`;
}

function jogoResultadoKey(chaveId, fase, index, jogo) {
  if (jogo.timeCasa && jogo.timeFora) {
    return `${jogo.timeCasa}-${jogo.timeFora}`;
  }
  return `${fase}-${index}`;
}

function placarPreenchido(placar) {
  return (
    placar &&
    typeof placar.casa === "number" &&
    typeof placar.fora === "number" &&
    !Number.isNaN(placar.casa) &&
    !Number.isNaN(placar.fora)
  );
}

async function carregarResultados() {
  const res = await fetch(`resultados.json?t=${Date.now()}`, { cache: "no-store" });
  if (!res.ok) throw new Error(`HTTP ${res.status}`);
  return res.json();
}

function aplicarResultados(resultados) {
  Object.keys(chaves).forEach((chaveId) => {
    FASES.forEach(({ id: fase }) => {
      chaves[chaveId][fase].forEach((jogo, index) => {
        const key = jogoResultadoKey(chaveId, fase, index, jogo);
        const r = resultados[chaveId]?.[key];
        if (r && placarPreenchido(r)) {
          jogo.placarReal = { casa: r.casa, fora: r.fora };
        } else {
          jogo.placarReal = null;
        }
      });
    });
  });
}

function resultado(casa, fora) {
  if (casa > fora) return "casa";
  if (casa < fora) return "fora";
  return "empate";
}

function calcularPontos(palpite, placarReal) {
  if (!placarPreenchido(placarReal) || !palpite) return null;
  if (palpite.casa === null || palpite.fora === null || Number.isNaN(palpite.casa) || Number.isNaN(palpite.fora)) {
    return null;
  }
  if (palpite.casa === placarReal.casa && palpite.fora === placarReal.fora) return 3;
  if (resultado(palpite.casa, palpite.fora) === resultado(placarReal.casa, placarReal.fora)) return 1;
  return 0;
}

function calcularRanking() {
  const totais = {};
  participantes.forEach((p) => {
    totais[p] = 0;
  });

  Object.keys(chaves).forEach((chaveId) => {
    FASES.forEach(({ id: fase }) => {
      chaves[chaveId][fase].forEach((jogo) => {
        if (!placarPreenchido(jogo.placarReal)) return;
        participantes.forEach((p) => {
          const pts = calcularPontos(jogo.palpites[p], jogo.placarReal);
          if (pts !== null) totais[p] += pts;
        });
      });
    });
  });

  return participantes
    .map((nome) => ({ nome, pontos: totais[nome] }))
    .sort((a, b) => b.pontos - a.pontos);
}

function flagImg(nome) {
  const code = bandeiraMap[nome] || "un";
  return `<img class="flag" src="https://flagcdn.com/${code}.svg" alt="${nome}" loading="lazy">`;
}

function renderTime(nome) {
  if (!nome) {
    return `<span class="time-info time-info--tbd"><span class="flag-placeholder" aria-hidden="true">\uD83D\uDEE1\uFE0F</span><span>A definir</span></span>`;
  }
  return `<span class="time-info">${flagImg(nome)}<span>${nome}</span></span>`;
}

function jogoAberto(key, temResultado) {
  if (estadoAbertura[key] !== undefined) return estadoAbertura[key];
  return !temResultado;
}

function renderPlacar(jogo) {
  if (placarPreenchido(jogo.placarReal)) {
    return `
      <div class="placar-display placar-display--ok">
        <span class="placar-label">Placar:</span>
        <strong>${jogo.placarReal.casa} \u00D7 ${jogo.placarReal.fora}</strong>
      </div>`;
  }
  return `<div class="placar-display placar-display--pendente">\uD83D\uDD1C A definir</div>`;
}

function parseHorario(horario) {
  if (!horario || horario === "A confirmar") return null;
  const m = horario.match(/^(\d+)h(\d+)?$/);
  if (!m) return null;
  return { h: parseInt(m[1], 10), mi: m[2] ? parseInt(m[2], 10) : 0 };
}

function jogoTimestamp(jogo) {
  if (!jogo.data) return Number.MAX_SAFE_INTEGER;
  const [ano, mes, dia] = jogo.data.split("-").map(Number);
  const parsed = parseHorario(jogo.horario);
  if (!parsed) return new Date(ano, mes - 1, dia, 23, 59).getTime();
  return new Date(ano, mes - 1, dia, parsed.h, parsed.mi).getTime();
}

function ordenarJogos(jogos) {
  return jogos
    .map((jogo, originalIndex) => ({ jogo, originalIndex }))
    .sort((a, b) => {
      const pendente = (j) =>
        !j.timeCasa ||
        !j.timeFora ||
        !j.horario ||
        j.horario === "A confirmar";

      const aPendente = pendente(a.jogo);
      const bPendente = pendente(b.jogo);
      if (aPendente && !bPendente) return 1;
      if (!aPendente && bPendente) return -1;

      return jogoTimestamp(a.jogo) - jogoTimestamp(b.jogo);
    });
}

function formatarAgendaJogo(jogo) {
  if (!jogo.data) return "";

  const [ano, mes, dia] = jogo.data.split("-").map(Number);
  const agora = new Date();
  const hoje =
    ano === agora.getFullYear() &&
    mes === agora.getMonth() + 1 &&
    dia === agora.getDate();

  const horario = jogo.horario || "";

  if (hoje && horario && horario !== "A confirmar") {
    return `<span class="jogo-agenda jogo-agenda--hoje">HOJE \u00B7 ${horario}</span>`;
  }

  const meses = ["jan", "fev", "mar", "abr", "mai", "jun", "jul", "ago", "set", "out", "nov", "dez"];
  const horarioStr = horario ? ` \u00B7 ${horario}` : "";
  return `<span class="jogo-agenda">${dia} ${meses[mes - 1]}${horarioStr}</span>`;
}

function renderJogoCard(jogo, chaveId, fase, index) {
  const key = jogoKey(chaveId, fase, index);
  const temResultado = placarPreenchido(jogo.placarReal);
  const aberto = jogoAberto(key, temResultado);
  const statusLabel = temResultado ? "Finalizado" : "Pendente";
  const statusClass = temResultado ? "jogo-status--finalizado" : "jogo-status--pendente";

  const linhas = participantes
    .map((p) => {
      const palpite = jogo.palpites[p];
      const pts = temResultado ? calcularPontos(palpite, jogo.placarReal) : null;
      let cls = "";
      if (pts === 3) cls = ' class="hit-exact"';
      else if (pts === 1) cls = ' class="hit-result"';

      const palpiteStr =
        palpite && palpite.casa !== null && palpite.fora !== null
          ? `${palpite.casa} \u00D7 ${palpite.fora}`
          : '<span class="palpite-vazio">\u2014</span>';

      return `<tr${cls}><td>${p}</td><td>${palpiteStr}</td><td>${pts !== null ? `+${pts}` : "\u2014"}</td></tr>`;
    })
    .join("");

  return `
    <details class="jogo-card ${temResultado ? "jogo-card--finalizado" : "jogo-card--pendente"}" data-key="${key}"${aberto ? " open" : ""}>
      <summary class="jogo-summary">
        <span class="jogo-chevron" aria-hidden="true">\u25B6</span>
        <div class="jogo-summary-main">
          <div class="jogo-match">
            <div class="jogo-times">
              ${renderTime(jogo.timeCasa)}
              <span class="jogo-vs">\u00D7</span>
              ${renderTime(jogo.timeFora)}
            </div>
            ${formatarAgendaJogo(jogo)}
          </div>
          <span class="jogo-status ${statusClass}">${statusLabel}</span>
        </div>
        ${renderPlacar(jogo)}
      </summary>
      <div class="jogo-body">
        <div class="palpites-table-wrap">
          <table class="palpites-table">
            <thead>
              <tr><th>Participante</th><th>Palpite</th><th>Pts</th></tr>
            </thead>
            <tbody>${linhas}</tbody>
          </table>
        </div>
      </div>
    </details>`;
}

function renderChave(chaveId) {
  const chave = chaves[chaveId];
  const panel = document.getElementById(`panel-${chaveId}`);

  const secoes = FASES.map(({ id: fase, titulo }) => {
    const cards = ordenarJogos(chave[fase])
      .map(({ jogo, originalIndex }) => renderJogoCard(jogo, chaveId, fase, originalIndex))
      .join("");

    return `
      <section class="fase-section">
        <h2 class="fase-titulo">${titulo}</h2>
        <div class="jogos-grid">${cards}</div>
      </section>`;
  }).join("");

  panel.innerHTML = secoes;

  panel.querySelectorAll(".jogo-card").forEach((card) => {
    card.addEventListener("toggle", () => {
      estadoAbertura[card.dataset.key] = card.open;
    });
  });
}

function rankMood(index, total) {
  if (index < 3) return "rank-happy";
  if (index >= total - 4) return "rank-sad";
  return "rank-serious";
}

function rankMoodEmoji(index, total, isLeader) {
  if (isLeader) return "";
  if (index < 3) return '<span class="mood-emoji mood-emoji--happy" aria-hidden="true">\uD83D\uDE04</span>';
  if (index >= total - 4) return '<span class="mood-emoji mood-emoji--sad" aria-hidden="true">\uD83D\uDE2D</span>';
  return "";
}

function rankNomeHtml(item, index, total, isLeader) {
  if (isLeader) {
    return `<span class="leader-nome">${item.nome}</span><span class="leader-badge">l\u00EDder</span>`;
  }
  if (index >= total - 4) {
    const lanterna = index === total - 1
      ? '<span class="rank-tag rank-tag--lanterna">lanterna</span>'
      : "";
    const worst = index === total - 1 ? " rank-nome--lanterna" : "";
    return `<span class="rank-nome rank-nome--sad${worst}">${item.nome}</span>${lanterna}`;
  }
  if (index < 3) {
    return `<span class="rank-nome rank-nome--happy">${item.nome}</span>`;
  }
  return `<span class="rank-nome rank-nome--serious">${item.nome}</span>`;
}

function coletarEliminados() {
  const faseTitulo = Object.fromEntries(FASES.map((f) => [f.id, f.titulo]));
  const eliminados = [];

  Object.keys(chaves).forEach((chaveId) => {
    FASES.forEach(({ id: fase }) => {
      chaves[chaveId][fase].forEach((jogo) => {
        if (!jogo.timeCasa || !jogo.timeFora || !placarPreenchido(jogo.placarReal)) return;

        const { casa, fora } = jogo.placarReal;
        if (casa === fora) return;

        const perdedor = casa > fora ? jogo.timeFora : jogo.timeCasa;
        const vencedor = casa > fora ? jogo.timeCasa : jogo.timeFora;

        eliminados.push({
          time: perdedor,
          chaveId,
          fase: faseTitulo[fase],
          adversario: vencedor,
          placar: `${jogo.placarReal.casa} \u00D7 ${jogo.placarReal.fora}`,
          ordem: jogoTimestamp(jogo)
        });
      });
    });
  });

  return eliminados.sort((a, b) => b.ordem - a.ordem);
}

function renderEliminados() {
  const panel = document.getElementById("panel-eliminados");
  const eliminados = coletarEliminados();

  if (eliminados.length === 0) {
    panel.innerHTML = `
      <div class="eliminados-card eliminados-card--vazio">
        <p class="eliminados-vazio">Nenhuma sele\u00E7\u00E3o eliminada ainda.</p>
      </div>`;
    return;
  }

  const linhas = eliminados
    .map(
      (item) => `
      <li class="eliminado-item">
        <div class="eliminado-time">${renderTime(item.time)}</div>
        <div class="eliminado-detalhe">
          <span class="eliminado-chave">Chave ${item.chaveId}</span>
          <span class="eliminado-meta">${item.fase} \u00B7 ${item.placar} vs ${item.adversario}</span>
        </div>
      </li>`
    )
    .join("");

  panel.innerHTML = `
    <div class="eliminados-card">
      <ul class="eliminados-list">${linhas}</ul>
    </div>`;
}

function renderRanking() {
  const panel = document.getElementById("panel-ranking");
  const ranking = calcularRanking();
  const total = ranking.length;

  const linhas = ranking
    .map((item, i) => {
      const isLeader = i === 0 && item.pontos > 0;
      const mood = rankMood(i, total);
      const isWorst = i === total - 1;
      const rowClass = [
        isLeader ? "leader" : "",
        mood,
        isWorst ? "rank-sad--worst" : ""
      ].filter(Boolean).join(" ");

      const trophy = isLeader ? '<span class="trophy leader-trophy" aria-hidden="true">\uD83C\uDFC6</span>' : "";
      const emoji = rankMoodEmoji(i, total, isLeader);
      const nome = rankNomeHtml(item, i, total, isLeader);

      const pontos = isLeader
        ? `<span class="leader-pontos">${item.pontos}</span>`
        : i >= total - 4
          ? `<span class="rank-pontos rank-pontos--sad">${item.pontos}</span>`
          : i < 3
            ? `<span class="rank-pontos rank-pontos--happy">${item.pontos}</span>`
            : `<span class="rank-pontos rank-pontos--serious">${item.pontos}</span>`;

      return `
        <tr class="${rowClass}" data-rank="${i}">
          <td><span class="posicao${isLeader ? " leader-pos" : ""}">${i + 1}\u00BA</span>${emoji}${trophy}${nome}</td>
          <td>${pontos}</td>
        </tr>`;
    })
    .join("");

  panel.innerHTML = `
    <div class="ranking-card">
      <table class="ranking-table">
        <thead>
          <tr><th>Participante</th><th>Pontos</th></tr>
        </thead>
        <tbody>${linhas}</tbody>
      </table>
    </div>`;

  initRankingAnimations();
}

function renderErro(msg) {
  document.querySelectorAll("#panel-A, #panel-B").forEach((p) => {
    p.innerHTML = `<p class="erro-carregamento">${msg}</p>`;
  });
}

function initTabs() {
  const tabs = document.querySelectorAll(".tab");
  const panels = document.querySelectorAll(".panel");

  tabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      const target = tab.dataset.tab;

      tabs.forEach((t) => {
        t.classList.toggle("active", t === tab);
        t.setAttribute("aria-selected", t === tab ? "true" : "false");
      });

      panels.forEach((p) => {
        p.classList.toggle("active", p.id === `panel-${target}`);
      });

      if (target === "ranking") {
        initRankingAnimations();
      }
    });
  });
}

function motionOk() {
  return typeof anime !== "undefined" && !window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

function loopAnime(params) {
  return anime({ ...params, loop: true, direction: "alternate" });
}

function initRankingAnimations() {
  if (!motionOk()) return;

  const panel = document.getElementById("panel-ranking");
  if (!panel) return;

  anime.remove(panel.querySelectorAll(".ranking-table tbody tr, .leader-trophy, .mood-emoji--sad"));

  const rows = panel.querySelectorAll(".ranking-table tbody tr");
  anime({
    targets: rows,
    opacity: [0, 1],
    translateY: [4, 0],
    delay: anime.stagger(35),
    duration: 360,
    easing: "easeOutQuad"
  });

  const trophy = panel.querySelector(".leader-trophy");
  if (trophy) {
    loopAnime({
      targets: trophy,
      translateY: [0, -3],
      duration: 1400,
      easing: "easeInOutSine"
    });
  }

  panel.querySelectorAll(".mood-emoji--sad").forEach((el) => {
    loopAnime({
      targets: el,
      translateY: [0, 2],
      duration: 1500,
      easing: "easeInOutSine"
    });
  });
}

function initPixPopup() {
  const popup = document.getElementById("pix-popup");
  const chaveEl = document.getElementById("pix-chave");
  const copiarBtn = document.getElementById("pix-copiar");
  if (!popup) return;

  const chavePix = chaveEl?.textContent?.trim() || "06419831903";

  function abrirPopup() {
    popup.hidden = false;
    document.body.classList.add("pix-popup-aberto");

    const card = document.getElementById("pix-popup-card");
    if (motionOk() && card) {
      anime({
        targets: card,
        scale: [0.85, 1.05, 1],
        duration: 500,
        easing: "easeOutElastic(1, .6)"
      });
    }
  }

  function fecharPopup() {
    popup.hidden = true;
    document.body.classList.remove("pix-popup-aberto");
  }

  popup.querySelectorAll("[data-fechar-pix]").forEach((el) => {
    el.addEventListener("click", fecharPopup);
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && !popup.hidden) fecharPopup();
  });

  if (copiarBtn) {
    copiarBtn.addEventListener("click", async () => {
      try {
        await navigator.clipboard.writeText(chavePix);
        copiarBtn.textContent = "COPIADO! AGORA S\u00D3 FALTA PAGAR";
        setTimeout(() => {
          copiarBtn.textContent = "\uD83D\uDCB6 COPIAR PIX AGORA (CORRE)";
        }, 2000);
      } catch {
        copiarBtn.textContent = "Copie manualmente acima";
        setTimeout(() => {
          copiarBtn.textContent = "\uD83D\uDCB6 COPIAR PIX AGORA (CORRE)";
        }, 2000);
      }
    });
  }

  abrirPopup();
}

async function init() {
  initPixPopup();
  initTabs();

  try {
    const resultados = await carregarResultados();
    aplicarResultados(resultados);
    renderChave("A");
    renderChave("B");
    renderRanking();
    renderEliminados();
  } catch (err) {
    console.error(err);
    renderErro("N\u00E3o foi poss\u00EDvel carregar resultados.json. Use um servidor local (npx serve .) ou acesse pelo deploy na Vercel.");
  }
}

init();

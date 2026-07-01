const estadoAbertura = {};
let placarFinal = null;
let placarTerceiro = null;
let resultadosAnteriores = null;

const INTERVALO_ATUALIZACAO_MS = 30000;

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
  placarFinal = placarPreenchido(resultados.final) ? resultados.final : null;
  placarTerceiro = placarPreenchido(resultados["terceiro-lugar"]) ? resultados["terceiro-lugar"] : null;

  Object.keys(chaves).forEach((chaveId) => {
    FASES.forEach(({ id: fase }) => {
      chaves[chaveId][fase].forEach((jogo, index) => {
        const key = jogoResultadoKey(chaveId, fase, index, jogo);
        const r = resultados[chaveId]?.[key];
        if (r && placarPreenchido(r)) {
          jogo.placarReal = { casa: r.casa, fora: r.fora };
          jogo.vencedorPenaltis = r.vencedor || null;
        } else {
          jogo.placarReal = null;
          jogo.vencedorPenaltis = null;
        }
      });
    });
  });
}

function resultadoClassificacao(timeCasa, timeFora, placarReal, vencedorPenaltis) {
  if (!placarPreenchido(placarReal) || !timeCasa || !timeFora) return null;

  const { casa, fora } = placarReal;
  if (casa > fora) {
    return { vencedor: timeCasa, perdedor: timeFora, penaltis: false };
  }
  if (casa < fora) {
    return { vencedor: timeFora, perdedor: timeCasa, penaltis: false };
  }
  if (vencedorPenaltis) {
    if (vencedorPenaltis !== timeCasa && vencedorPenaltis !== timeFora) return { empate: true };
    return {
      vencedor: vencedorPenaltis,
      perdedor: vencedorPenaltis === timeCasa ? timeFora : timeCasa,
      penaltis: true
    };
  }
  return { empate: true };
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
    return `<span class="time-info time-info--tbd">${faIcon("shield", "flag-placeholder")}<span>A definir</span></span>`;
  }
  return `<span class="time-info">${flagImg(nome)}<span>${nome}</span></span>`;
}

function jogoAberto(key, temResultado) {
  if (estadoAbertura[key] !== undefined) return estadoAbertura[key];
  return !temResultado;
}

function renderPlacar(jogo) {
  if (placarPreenchido(jogo.placarReal)) {
    const classif = resultadoClassificacao(
      jogo.timeCasa,
      jogo.timeFora,
      jogo.placarReal,
      jogo.vencedorPenaltis
    );
    const penaltis = classif?.penaltis ? ' <span class="placar-penaltis">(p\u00EAn.)</span>' : "";

    return `
      <div class="placar-display placar-display--ok">
        <span class="placar-label">Placar:</span>
        <strong>${jogo.placarReal.casa} \u00D7 ${jogo.placarReal.fora}</strong>${penaltis}
      </div>`;
  }
  return `<div class="placar-display placar-display--pendente">${faIcon("clock", "placar-icone")} A definir</div>`;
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
        <span class="jogo-chevron" aria-hidden="true">${faIcon("chevron-right")}</span>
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
        <div class="palpites-mobile" aria-label="Palpites dos participantes">
          ${participantes
            .map((p) => {
              const palpite = jogo.palpites[p];
              const pts = temResultado ? calcularPontos(palpite, jogo.placarReal) : null;
              let cls = "palpite-card";
              if (pts === 3) cls += " palpite-card--exact";
              else if (pts === 1) cls += " palpite-card--result";

              const palpiteStr =
                palpite && palpite.casa !== null && palpite.fora !== null
                  ? `${palpite.casa} \u00D7 ${palpite.fora}`
                  : "\u2014";

              const ptsStr =
                pts === 3 ? "+3 exato" : pts === 1 ? "+1 acerto" : pts === 0 ? "0 pts" : "\u2014";

              return `
                <div class="${cls}">
                  <span class="palpite-card-nome">${p}</span>
                  <span class="palpite-card-placar">${palpiteStr}</span>
                  <span class="palpite-card-pts">${ptsStr}</span>
                </div>`;
            })
            .join("")}
        </div>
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

function rankMoodIcon(index, total, isLeader) {
  if (isLeader) return "";
  if (index < 3) return `<span class="mood-icon mood-icon--happy">${faIcon("face-smile")}</span>`;
  if (index >= total - 4) return `<span class="mood-icon mood-icon--sad">${faIcon("face-frown")}</span>`;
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

function analisarJogoBracket(jogo, casaOverride, foraOverride) {
  const casa = casaOverride ?? jogo.timeCasa ?? null;
  const fora = foraOverride ?? jogo.timeFora ?? null;
  let res = null;

  if (placarPreenchido(jogo.placarReal) && casa && fora) {
    const classif = resultadoClassificacao(casa, fora, jogo.placarReal, jogo.vencedorPenaltis);
    if (classif?.vencedor) {
      res = {
        vencedor: classif.vencedor,
        perdedor: classif.perdedor,
        penaltis: classif.penaltis
      };
    } else if (classif?.empate) {
      res = { empate: true };
    }
  }

  return {
    casa,
    fora,
    res,
    placar: placarPreenchido(jogo.placarReal) ? jogo.placarReal : null,
    penaltis: res?.penaltis || false
  };
}

function construirEstadoBracket(chaveId) {
  const chave = chaves[chaveId];
  const avos = chave.avos16.map((jogo) => analisarJogoBracket(jogo));

  const oitavas = chave.oitavas.map((jogo, i) => {
    const casa = jogo.timeCasa || avos[i * 2]?.res?.vencedor || null;
    const fora = jogo.timeFora || avos[i * 2 + 1]?.res?.vencedor || null;
    return analisarJogoBracket(jogo, casa, fora);
  });

  const quartas = chave.quartas.map((jogo, i) => {
    const casa = jogo.timeCasa || oitavas[i * 2]?.res?.vencedor || null;
    const fora = jogo.timeFora || oitavas[i * 2 + 1]?.res?.vencedor || null;
    return analisarJogoBracket(jogo, casa, fora);
  });

  const semi = chave.semifinais.map((jogo) => {
    const casa = jogo.timeCasa || quartas[0]?.res?.vencedor || null;
    const fora = jogo.timeFora || quartas[1]?.res?.vencedor || null;
    return analisarJogoBracket(jogo, casa, fora);
  });

  return { avos, oitavas, quartas, semi };
}

function statusTimeBracket(nome, res) {
  if (!nome) return "tbd";
  if (!res || res.empate) return "pending";
  if (res.vencedor === nome) return "winner";
  if (res.perdedor === nome) return "loser";
  return "pending";
}

function flagImgBracket(nome) {
  if (!nome) {
    return `<span class="bracket-flag bracket-flag--ph">${faIcon("shield")}</span>`;
  }
  const code = bandeiraMap[nome] || "un";
  return `<img class="bracket-flag" src="https://flagcdn.com/${code}.svg" alt="" loading="lazy">`;
}

function renderBracketTime(nome, status, gol) {
  const golHtml = gol !== null ? `<span class="bracket-team-gol">${gol}</span>` : "";
  const nomeHtml = nome
    ? `<span class="bracket-team-nome">${nome}</span>`
    : '<span class="bracket-team-nome bracket-team-nome--tbd">A definir</span>';

  return `
    <div class="bracket-team bracket-team--${status}">
      ${flagImgBracket(nome)}
      ${nomeHtml}
      ${golHtml}
    </div>`;
}

function renderBracketDupla(estado, tipo) {
  const { casa, fora, res, placar, penaltis } = estado;
  const tipoClass = tipo ? ` bracket-dupla--${tipo}` : "";
  const placarHtml = placar
    ? `<div class="bracket-placar">${placar.casa} \u00D7 ${placar.fora}${penaltis ? " (p\u00EAn.)" : ""}</div>`
    : "";

  return `
    <div class="bracket-dupla${placar ? " bracket-dupla--ok" : ""}${tipoClass}">
      ${renderBracketTime(casa, statusTimeBracket(casa, res), placar ? placar.casa : null)}
      ${renderBracketTime(fora, statusTimeBracket(fora, res), placar ? placar.fora : null)}
      ${placarHtml}
    </div>`;
}

function renderBracketCol(matches, faseLabel, side, tier) {
  const duplas = matches.map((m) => `<div class="bracket-match-wrap">${renderBracketDupla(m)}</div>`).join("");

  return `
    <div class="bracket-col bracket-col--${side} bracket-col--tier-${tier}">
      <span class="bracket-fase-label">${faseLabel}</span>
      <div class="bracket-matches">${duplas}</div>
    </div>`;
}

function renderBracketMatchMobile(estado) {
  const { casa, fora, res, placar, penaltis } = estado;
  const placarHtml = placar
    ? `<span class="bm-placar">${placar.casa} \u00D7 ${placar.fora}${penaltis ? " (p\u00EAn.)" : ""}</span>`
    : `<span class="bm-placar bm-placar--tbd">A definir</span>`;

  const renderLinha = (nome, gol) => {
    const status = statusTimeBracket(nome, res);
    const golHtml = gol !== null ? `<span class="bm-gol">${gol}</span>` : "";
    return `
      <div class="bm-team bm-team--${status}">
        ${flagImgBracket(nome)}
        <span class="bm-nome">${nome || "A definir"}</span>
        ${golHtml}
      </div>`;
  };

  return `
    <div class="bm-match${placar ? " bm-match--ok" : ""}">
      ${renderLinha(casa, placar ? placar.casa : null)}
      ${renderLinha(fora, placar ? placar.fora : null)}
      ${placarHtml}
    </div>`;
}

function renderBracketFaseMobile(titulo, matches) {
  const cards = matches.map((m) => renderBracketMatchMobile(m)).join("");
  return `
    <section class="bm-fase">
      <h3 class="bm-fase-titulo">${titulo}</h3>
      <div class="bm-fase-jogos">${cards}</div>
    </section>`;
}

function renderChaveMobile(chaveId, estado) {
  return `
    <article class="bm-chave" aria-label="Chave ${chaveId}">
      <h3 class="bm-chave-titulo">Chave ${chaveId}</h3>
      ${renderBracketFaseMobile("16 avos de final", estado.avos)}
      ${renderBracketFaseMobile("Oitavas de final", estado.oitavas)}
      ${renderBracketFaseMobile("Quartas de final", estado.quartas)}
      ${renderBracketFaseMobile("Semifinal", estado.semi)}
    </article>`;
}

function renderChaveamentoMobile(estadoA, estadoB, final, terceiro, campeao) {
  const campeaoHtml = campeao
    ? `<p class="bm-campeao">${flagImgBracket(campeao)} <strong>${campeao}</strong></p>`
    : "";

  return `
    <div class="bracket-mobile">
      ${renderChaveMobile("A", estadoA)}
      <section class="bm-fase bm-fase--destaque">
        <h3 class="bm-fase-titulo bm-fase-titulo--final">Final</h3>
        ${renderBracketMatchMobile(final)}
        ${campeaoHtml}
      </section>
      <section class="bm-fase">
        <h3 class="bm-fase-titulo">3\u00BA lugar</h3>
        ${renderBracketMatchMobile(terceiro)}
      </section>
      ${renderChaveMobile("B", estadoB)}
    </div>`;
}

function renderBracketCenter(final, terceiro, campeao) {
  const campeaoHtml = campeao
    ? `<p class="bracket-campeao">${flagImgBracket(campeao)}<strong>${campeao}</strong></p>`
    : "";

  return `
    <div class="bracket-col bracket-col--center">
      <section class="bracket-center-block bracket-center-block--final" aria-label="Final">
        <h4 class="bracket-center-titulo bracket-center-titulo--final">Final</h4>
        <div class="bracket-match-wrap bracket-match-wrap--final-top">
          ${renderBracketDupla(final, "final")}
        </div>
        ${campeaoHtml}
      </section>
      <div class="bracket-trophy" aria-hidden="true">${faIcon("trophy")}</div>
      <section class="bracket-center-block bracket-center-block--terceiro" aria-label="Disputa de terceiro lugar">
        <h4 class="bracket-center-titulo bracket-center-titulo--terceiro">3\u00BA lugar</h4>
        <div class="bracket-match-wrap bracket-match-wrap--terceiro">
          ${renderBracketDupla(terceiro, "terceiro")}
        </div>
      </section>
    </div>`;
}

function renderChaveamento() {
  const panel = document.getElementById("panel-chaveamento");
  const estadoA = construirEstadoBracket("A");
  const estadoB = construirEstadoBracket("B");

  const finalCasa = estadoA.semi[0]?.res?.vencedor || null;
  const finalFora = estadoB.semi[0]?.res?.vencedor || null;
  const final = analisarJogoBracket({ placarReal: placarFinal }, finalCasa, finalFora);

  const terceiroCasa = estadoA.semi[0]?.res?.perdedor || null;
  const terceiroFora = estadoB.semi[0]?.res?.perdedor || null;
  const terceiro = analisarJogoBracket({ placarReal: placarTerceiro }, terceiroCasa, terceiroFora);

  const campeao = final.res?.vencedor || null;

  panel.innerHTML = `
    <div class="chaveamento-wrap">
      <header class="chaveamento-header">
        <h2 class="chaveamento-titulo">Caminho at\u00E9 a final</h2>
        <p class="chaveamento-sub">Vencedores e eliminados conforme o placar dos 90 minutos</p>
      </header>
      <div class="bracket-view bracket-view--mobile">
        ${renderChaveamentoMobile(estadoA, estadoB, final, terceiro, campeao)}
      </div>
      <article class="bracket-chave bracket-view bracket-view--desktop" aria-label="Chaveamento da Copa">
        <div class="bracket-scroll">
          <div class="bracket-board bracket-board--unificado">
            ${renderBracketCol(estadoA.avos, "16 avos", "left", 8)}
            ${renderBracketCol(estadoA.oitavas, "Oitavas", "left", 4)}
            ${renderBracketCol(estadoA.quartas, "Quartas", "left", 2)}
            ${renderBracketCol(estadoA.semi, "Semi", "left", 1)}
            ${renderBracketCenter(final, terceiro, campeao)}
            ${renderBracketCol(estadoB.semi, "Semi", "right", 1)}
            ${renderBracketCol(estadoB.quartas, "Quartas", "right", 2)}
            ${renderBracketCol(estadoB.oitavas, "Oitavas", "right", 4)}
            ${renderBracketCol(estadoB.avos, "16 avos", "right", 8)}
          </div>
        </div>
      </article>
    </div>`;
}

function coletarEliminados() {
  const faseTitulo = Object.fromEntries(FASES.map((f) => [f.id, f.titulo]));
  const eliminados = [];

  Object.keys(chaves).forEach((chaveId) => {
    FASES.forEach(({ id: fase }) => {
      chaves[chaveId][fase].forEach((jogo) => {
        if (!jogo.timeCasa || !jogo.timeFora || !placarPreenchido(jogo.placarReal)) return;

        const classif = resultadoClassificacao(
          jogo.timeCasa,
          jogo.timeFora,
          jogo.placarReal,
          jogo.vencedorPenaltis
        );
        if (!classif?.vencedor) return;

        const placarStr = classif.penaltis
          ? `${jogo.placarReal.casa} \u00D7 ${jogo.placarReal.fora} (p\u00EAn.)`
          : `${jogo.placarReal.casa} \u00D7 ${jogo.placarReal.fora}`;

        eliminados.push({
          time: classif.perdedor,
          chaveId,
          fase: faseTitulo[fase],
          adversario: classif.vencedor,
          placar: placarStr,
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

      const trophy = isLeader ? `<span class="trophy leader-trophy">${faIcon("trophy")}</span>` : "";
      const moodIcon = rankMoodIcon(i, total, isLeader);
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
          <td><span class="posicao${isLeader ? " leader-pos" : ""}">${i + 1}\u00BA</span>${moodIcon}${trophy}${nome}</td>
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
    p.innerHTML = `
      <div class="estado-vazio estado-vazio--erro">
        ${faIcon("circle-exclamation", "estado-vazio-icone")}
        <p>${msg}</p>
      </div>`;
  });
  BolaoAlert.error("Erro ao carregar", msg);
}

function initTabs() {
  const wcView = document.getElementById("view-wc");
  if (!wcView) return;

  const tabs = wcView.querySelectorAll(".tab");
  const panels = wcView.querySelectorAll(".panel");

  function ativarTab(tab) {
    const target = tab.dataset.tab;

    tabs.forEach((t) => {
      const ativo = t.dataset.tab === target;
      t.classList.toggle("active", ativo);
      t.setAttribute("aria-selected", ativo ? "true" : "false");
    });

    panels.forEach((p) => {
      p.classList.toggle("active", p.id === `panel-${target}`);
    });

    if (target === "ranking") {
      initRankingAnimations();
    }
  }

  tabs.forEach((tab) => {
    tab.addEventListener("click", () => ativarTab(tab));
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

  anime.remove(panel.querySelectorAll(".ranking-table tbody tr, .leader-trophy, .mood-icon--sad"));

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

  panel.querySelectorAll(".mood-icon--sad").forEach((el) => {
    loopAnime({
      targets: el,
      translateY: [0, 2],
      duration: 1500,
      easing: "easeInOutSine"
    });
  });
}

function initPixBanner() {
  const chaveEl = document.getElementById("pix-chave");
  const copiarBtn = document.getElementById("pix-copiar");
  if (!copiarBtn) return;

  const chavePix = chaveEl?.textContent?.trim() || "06419831903";

  copiarBtn.addEventListener("click", async () => {
    try {
      await navigator.clipboard.writeText(chavePix);
      BolaoAlert.toast("Chave PIX copiada!", "success");
    } catch {
      BolaoAlert.warning("Não foi possível copiar", `Chave: ${chavePix}`);
    }
  });
}

function snapshotResultados(resultados) {
  return JSON.stringify(resultados);
}

function obterTabAtiva() {
  const panel = document.querySelector("#view-wc .panel.active");
  return panel?.id?.replace("panel-", "") || "A";
}

function renderizarTudo() {
  renderChave("A");
  renderChave("B");
  renderRanking();
  renderEliminados();
  renderChaveamento();
  syncHeaderHeight();

  if (obterTabAtiva() === "ranking") {
    initRankingAnimations();
  }
}

function mostrarAvisoAtualizacao() {
  BolaoAlert.toast("Resultados atualizados", "info");
}

async function atualizarResultados(mostrarAviso = false) {
  try {
    const resultados = await carregarResultados();
    const snap = snapshotResultados(resultados);
    if (snap === resultadosAnteriores) return false;

    resultadosAnteriores = snap;
    aplicarResultados(resultados);
    renderizarTudo();
    if (mostrarAviso) mostrarAvisoAtualizacao();
    return true;
  } catch (err) {
    console.warn("Falha ao atualizar resultados:", err);
    return false;
  }
}

function initAtualizacaoAutomatica() {
  document.addEventListener("visibilitychange", () => {
    if (!document.hidden) atualizarResultados(true);
  });

  setInterval(() => {
    if (!document.hidden) atualizarResultados(true);
  }, INTERVALO_ATUALIZACAO_MS);
}

function syncHeaderHeight() {
  const header = document.getElementById("site-header");
  if (!header) return;
  document.documentElement.style.setProperty("--header-h", `${header.offsetHeight}px`);
}

function initMobileLayout() {
  const bottomNav = document.querySelector(".tabs--bottom");
  const mq = window.matchMedia("(max-width: 640px)");

  function applyMobileNav() {
    if (bottomNav) {
      bottomNav.hidden = !mq.matches;
    }
    syncHeaderHeight();
  }

  applyMobileNav();
  window.addEventListener("resize", syncHeaderHeight);
  mq.addEventListener("change", applyMobileNav);

  if (document.fonts?.ready) {
    document.fonts.ready.then(syncHeaderHeight);
  }
}

async function init() {
  initCompetitionNav();
  initPixBanner();
  initTabs();
  initMobileLayout();

  try {
    const resultados = await carregarResultados();
    resultadosAnteriores = snapshotResultados(resultados);
    aplicarResultados(resultados);
    renderizarTudo();
    initAtualizacaoAutomatica();
  } catch (err) {
    console.error(err);
    renderErro("N\u00E3o foi poss\u00EDvel carregar resultados.json. Use um servidor local (npx serve .) ou acesse pelo deploy na Vercel.");
  }
}

init();

// [Migração Laravel/Vite] Expõe função consumida por competitions-ui.js no bundle.
window.syncHeaderHeight = syncHeaderHeight;

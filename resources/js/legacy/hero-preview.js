/**
 * Preview dinâmico do Bolão Copa 2026 no hero da landing.
 * Usa window.chaves / window.participantes (bolao-data.js) e resultados.json —
 * sem nova consulta à Footballdata.io.
 */
(function () {
  "use strict";

  const FASES = ["avos16", "oitavas", "quartas", "semifinais"];
  const cfg = window.HERO_PREVIEW || {};
  const root = document.getElementById("hero-preview");
  if (!root) return;

  const el = {
    match: document.getElementById("hero-preview-match"),
    badge: document.getElementById("hero-preview-badge"),
    ranking: document.getElementById("hero-preview-ranking"),
    palpite: document.getElementById("hero-preview-palpite"),
    float: document.getElementById("hero-preview-float"),
  };

  function placarPreenchido(placar) {
    return (
      placar &&
      typeof placar.casa === "number" &&
      typeof placar.fora === "number" &&
      !Number.isNaN(placar.casa) &&
      !Number.isNaN(placar.fora)
    );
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

  function isHoje(jogo) {
    if (!jogo.data) return false;
    const [ano, mes, dia] = jogo.data.split("-").map(Number);
    const agora = new Date();
    return (
      ano === agora.getFullYear() &&
      mes === agora.getMonth() + 1 &&
      dia === agora.getDate()
    );
  }

  function resultado(casa, fora) {
    if (casa > fora) return "casa";
    if (casa < fora) return "fora";
    return "empate";
  }

  function calcularPontos(palpite, placarReal) {
    if (!placarPreenchido(placarReal) || !palpite) return null;
    if (
      palpite.casa === null ||
      palpite.fora === null ||
      Number.isNaN(palpite.casa) ||
      Number.isNaN(palpite.fora)
    ) {
      return null;
    }
    if (palpite.casa === placarReal.casa && palpite.fora === placarReal.fora) return 3;
    if (resultado(palpite.casa, palpite.fora) === resultado(placarReal.casa, placarReal.fora)) {
      return 1;
    }
    return 0;
  }

  function bandeiraMapFromChaves(chaves) {
    const map = {};
    Object.values(chaves).forEach((chave) => {
      chave.times.forEach((t) => {
        map[t.nome] = t.bandeira;
      });
    });
    return map;
  }

  function jogoResultadoKey(chaveId, fase, index, jogo) {
    if (jogo.timeCasa && jogo.timeFora) {
      return `${jogo.timeCasa}-${jogo.timeFora}`;
    }
    return `${fase}-${index}`;
  }

  function aplicarResultados(chaves, resultados) {
    Object.keys(chaves).forEach((chaveId) => {
      FASES.forEach((fase) => {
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

  function coletarJogos(chaves) {
    const lista = [];
    Object.keys(chaves).forEach((chaveId) => {
      FASES.forEach((fase) => {
        chaves[chaveId][fase].forEach((jogo, index) => {
          if (!jogo.timeCasa || !jogo.timeFora) return;
          lista.push({ jogo, chaveId, fase, index });
        });
      });
    });
    return lista;
  }

  function encontrarJogoDestaque(lista) {
    const agora = Date.now();

    const hojeAbertos = lista.filter(
      ({ jogo }) => isHoje(jogo) && !placarPreenchido(jogo.placarReal)
    );
    if (hojeAbertos.length) {
      const comecados = hojeAbertos.filter(({ jogo }) => jogoTimestamp(jogo) <= agora);
      if (comecados.length) {
        return comecados.sort((a, b) => jogoTimestamp(b.jogo) - jogoTimestamp(a.jogo))[0];
      }
      return hojeAbertos.sort((a, b) => jogoTimestamp(a.jogo) - jogoTimestamp(b.jogo))[0];
    }

    const hojeFim = lista.filter(
      ({ jogo }) => isHoje(jogo) && placarPreenchido(jogo.placarReal)
    );
    if (hojeFim.length) {
      return hojeFim.sort((a, b) => jogoTimestamp(b.jogo) - jogoTimestamp(a.jogo))[0];
    }

    const futuros = lista.filter(
      ({ jogo }) => !placarPreenchido(jogo.placarReal) && jogoTimestamp(jogo) > agora
    );
    if (futuros.length) {
      return futuros.sort((a, b) => jogoTimestamp(a.jogo) - jogoTimestamp(b.jogo))[0];
    }

    const finalizados = lista.filter(({ jogo }) => placarPreenchido(jogo.placarReal));
    if (finalizados.length) {
      return finalizados.sort((a, b) => jogoTimestamp(b.jogo) - jogoTimestamp(a.jogo))[0];
    }

    return (
      lista.sort((a, b) => jogoTimestamp(b.jogo) - jogoTimestamp(a.jogo))[0] || null
    );
  }

  function statusJogo(jogo) {
    const agora = Date.now();
    const ts = jogoTimestamp(jogo);
    const finalizado = placarPreenchido(jogo.placarReal);

    if (finalizado) {
      return { label: "Finalizado", cls: "badge--soon" };
    }
    if (isHoje(jogo) && ts <= agora) {
      return { label: "Ao vivo", cls: "badge--live" };
    }
    if (isHoje(jogo)) {
      return { label: "Hoje", cls: "badge--gold" };
    }
    if (ts > agora) {
      return { label: "Próximo", cls: "badge--soon" };
    }
    return { label: "Em andamento", cls: "badge--live" };
  }

  function calcularRanking(chaves, participantes) {
    const totais = {};
    participantes.forEach((p) => {
      totais[p] = 0;
    });

    Object.keys(chaves).forEach((chaveId) => {
      FASES.forEach((fase) => {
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

  function resolverParticipante(userName, participantes) {
    if (!userName) return null;
    const norm = (s) => s.trim().toLowerCase();
    const n = norm(userName);
    const exact = participantes.find((p) => norm(p) === n);
    if (exact) return exact;
    const first = n.split(/\s+/)[0];
    return participantes.find((p) => norm(p) === first) || null;
  }

  function renderMatch(jogo, bandeiraMap, { compact = false } = {}) {
    const temResultado = placarPreenchido(jogo.placarReal);
    const score = temResultado
      ? `${jogo.placarReal.casa}\u2014${jogo.placarReal.fora}`
      : jogo.horario && jogo.horario !== "A confirmar"
        ? jogo.horario
        : "vs";

    const gridCls = compact
      ? "hero-match-grid hero-match-grid--compact"
      : "hero-match-grid";

    const homeTitle = compact ? ` title="${jogo.timeCasa}"` : "";
    const awayTitle = compact ? ` title="${jogo.timeFora}"` : "";

    return `
      <div class="${gridCls}">
        <div class="hero-match-team hero-match-team--home"${homeTitle}>
          <img class="team-flag" src="https://flagcdn.com/${bandeiraMap[jogo.timeCasa] || "un"}.svg" alt="${jogo.timeCasa}" loading="lazy">
          <span class="team-name">${jogo.timeCasa}</span>
        </div>
        <div class="hero-match-score">${score}</div>
        <div class="hero-match-team hero-match-team--away"${awayTitle}>
          <img class="team-flag" src="https://flagcdn.com/${bandeiraMap[jogo.timeFora] || "un"}.svg" alt="${jogo.timeFora}" loading="lazy">
          <span class="team-name">${jogo.timeFora}</span>
        </div>
      </div>`;
  }

  function renderRankingUsuario(participante, ranking) {
    const pos = ranking.findIndex((r) => r.nome === participante) + 1;
    const item = ranking[pos - 1];
    if (!pos || !item) {
      return `<p class="mock-guest-hint">Você ainda não está neste bolão.</p>`;
    }

    const topCls = pos <= 3 ? " is-top" : "";
    return `
      <div class="mock-rank-row is-you${topCls}">
        <span class="mock-rank-pos">${pos}\u00BA</span>
        <span class="mock-rank-name">${item.nome}</span>
        <span class="mock-rank-pts">${item.pontos}</span>
      </div>
      <p class="mock-rank-meta">${pos}\u00BA de ${ranking.length} jogadores \u00B7 ${item.pontos} pts</p>`;
  }

  function renderRankingConvidado(ranking) {
    const top3 = ranking.slice(0, 3);
    const rows = top3
      .map((item, i) => {
        const topCls = i < 2 ? " is-top" : "";
        return `
        <div class="mock-rank-row${topCls}">
          <span class="mock-rank-pos">${i + 1}</span>
          <span class="mock-rank-name">${item.nome}</span>
          <span class="mock-rank-pts">${item.pontos}</span>
        </div>`;
      })
      .join("");

    const loginUrl = cfg.loginUrl || "/login";
    return `
      ${rows}
      <p class="mock-guest-hint"><a href="${loginUrl}">Entre</a> para ver sua posição no bolão</p>`;
  }

  function renderPalpiteUsuario(participante, jogo, bandeiraMap) {
    const palpite = jogo.palpites[participante];
    const temPalpite =
      palpite && palpite.casa !== null && palpite.fora !== null && !Number.isNaN(palpite.casa);

    const bolaoUrl = cfg.bolaoUrl || "/bolao-copa";

    if (!temPalpite) {
      return `
        <p class="mock-guest-hint">Você ainda não palpitou neste jogo.</p>
        <a href="${bolaoUrl}" class="btn btn--primary btn--block btn--sm">Ver bolão</a>`;
    }

    return `
      ${renderMatch(
        {
          timeCasa: jogo.timeCasa,
          timeFora: jogo.timeFora,
          placarReal: { casa: palpite.casa, fora: palpite.fora },
          horario: null,
        },
        bandeiraMap,
        { compact: true }
      )}
      <a href="${bolaoUrl}" class="btn btn--secondary btn--block btn--sm">Ver no bolão</a>`;
  }

  function renderPalpiteConvidado(jogo, bandeiraMap) {
    const loginUrl = cfg.loginUrl || "/login";
    const bolaoUrl = cfg.bolaoUrl || "/bolao-copa";

    return `
      ${renderMatch(jogo, bandeiraMap, { compact: true })}
      <p class="mock-guest-hint">Entre para ver e acompanhar seus palpites.</p>
      <a href="${loginUrl}" class="btn btn--primary btn--block btn--sm">Entrar</a>
      <a href="${bolaoUrl}" class="btn btn--ghost btn--block btn--sm" style="margin-top:var(--space-2)">Ver bolão público</a>`;
  }

  function renderFloat(participante, jogo) {
    if (!participante || !placarPreenchido(jogo.placarReal)) {
      el.float?.setAttribute("hidden", "");
      return;
    }

    const pts = calcularPontos(jogo.palpites[participante], jogo.placarReal);
    if (pts === null || pts === 0) {
      el.float?.setAttribute("hidden", "");
      return;
    }

    el.float?.removeAttribute("hidden");
    const label = pts === 3 ? "Placar exato!" : "Acertou o vencedor!";
    el.float.innerHTML = `
      <span class="icon-chip icon-chip--gold"><i class="fa-solid fa-bullseye"></i></span>
      <div><div class="v">+${pts} pts</div><div class="k">${label}</div></div>`;
  }

  function renderErro(msg) {
    const text = msg || "Carregando jogos do bolão\u2026";
    if (el.badge) {
      el.badge.className = "badge badge--soon";
      el.badge.textContent = "Indisponível";
    }
    if (el.match) {
      el.match.innerHTML = `<p class="mock-guest-hint">${text}</p>`;
    }
    if (el.ranking) {
      el.ranking.innerHTML = `<p class="mock-guest-hint">${text}</p>`;
    }
    if (el.palpite) {
      el.palpite.innerHTML = `<p class="mock-guest-hint">${text}</p>`;
    }
  }

  function renderSemJogos() {
    const text = "Nenhum jogo no bolão ainda. Rode o seed no servidor.";
    if (el.badge) {
      el.badge.className = "badge badge--soon";
      el.badge.textContent = "Sem dados";
    }
    if (el.match) el.match.innerHTML = `<p class="mock-guest-hint">${text}</p>`;
    if (el.ranking) el.ranking.innerHTML = `<p class="mock-guest-hint">${text}</p>`;
    if (el.palpite) el.palpite.innerHTML = `<p class="mock-guest-hint">${text}</p>`;
  }

  function cloneData(obj) {
    if (typeof structuredClone === "function") return structuredClone(obj);
    return JSON.parse(JSON.stringify(obj));
  }

  function waitForBolaoData(maxMs = 4000) {
    return new Promise((resolve) => {
      const started = Date.now();
      (function tick() {
        if (typeof window.chaves !== "undefined" && typeof window.participantes !== "undefined") {
          resolve(true);
          return;
        }
        if (Date.now() - started >= maxMs) {
          resolve(false);
          return;
        }
        setTimeout(tick, 40);
      })();
    });
  }

  async function fetchResultados() {
    try {
      const res = await fetch(`/resultados.json?t=${Date.now()}`, { cache: "no-store" });
      if (!res.ok) return {};
      return await res.json();
    } catch {
      return {};
    }
  }

  async function init() {
    const ready = await waitForBolaoData();
    if (!ready) {
      renderErro(
        "Dados do bolão não carregaram na página. Confira o script /js/bolao-data.js e o build do front (npm run build)."
      );
      return;
    }

    if (!window.participantes.length) {
      renderSemJogos();
      return;
    }

    try {
      const resultados = await fetchResultados();
      const chaves = cloneData(window.chaves);
      const participantes = window.participantes.slice();
      aplicarResultados(chaves, resultados);

      const bandeiraMap = bandeiraMapFromChaves(chaves);
      const lista = coletarJogos(chaves);
      const destaque = encontrarJogoDestaque(lista);

      if (!destaque) {
        renderSemJogos();
        return;
      }

      const { jogo } = destaque;
      const ranking = calcularRanking(chaves, participantes);
      const participante = resolverParticipante(cfg.userName, participantes);
      const logado = Boolean(cfg.userName);

      if (el.badge) {
        const st = statusJogo(jogo);
        el.badge.className = `badge ${st.cls}`;
        el.badge.textContent = st.label;
      }

      if (el.match) {
        el.match.innerHTML = renderMatch(jogo, bandeiraMap);
      }

      if (el.ranking) {
        el.ranking.innerHTML = logado
          ? renderRankingUsuario(participante, ranking)
          : renderRankingConvidado(ranking);
      }

      if (el.palpite) {
        el.palpite.innerHTML = logado
          ? participante
            ? renderPalpiteUsuario(participante, jogo, bandeiraMap)
            : `<p class="mock-guest-hint">Sua conta não está vinculada a um participante deste bolão.</p>
               <a href="${cfg.bolaoUrl || "/bolao-copa"}" class="btn btn--secondary btn--block btn--sm">Ver bolão</a>`
          : renderPalpiteConvidado(jogo, bandeiraMap);
      }

      renderFloat(participante, jogo);
      root.removeAttribute("aria-hidden");
    } catch (err) {
      console.error("hero-preview:", err);
      renderErro("Não foi possível montar o preview do bolão.");
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();

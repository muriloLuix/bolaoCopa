@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Pitaquinho — Seu bolão de futebol, organizado em um só lugar</title>
  <meta name="description" content="Crie bolões de futebol, convide amigos, acompanhe rankings e resultados automáticos. A plataforma feita para quem gosta de futebol de verdade.">
  <link rel="icon" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/svgs/solid/futbol.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  @include('partials.auth-flash-script')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    window.HERO_PREVIEW = {
      userName: @json(auth()->check() ? auth()->user()->name : null),
      loginUrl: @json(route('login')),
      bolaoUrl: @json(route('bolao')),
    };
  </script>
  <x-vite-assets :assets="['resources/css/app-landing.css']" />
@endsection

@section('body')
  <a class="skip-link" href="#main">Pular para o conteúdo</a>

  <!-- ===================== HEADER ===================== -->
  @include('partials.site-header')

  <main id="main">
    <!-- ===================== HERO ===================== -->
    <section class="hero">
      <div class="container hero__inner">
        <div class="hero__copy">
          <span class="eyebrow"><i class="fa-solid fa-bolt"></i> Plataforma de bolões</span>
          <h1 class="hero__title">Crie seu <span class="accent">bolão de futebol</span> e dispute com seus amigos em tempo real.</h1>
          <p class="hero__subtitle">Organize palpites, acompanhe resultados automáticos, veja rankings e transforme qualquer campeonato em uma disputa entre amigos.</p>

          <div class="hero__cta">
            <a href="{{ url('/criar-bolao') }}" class="btn btn--primary btn--lg"><i class="fa-solid fa-trophy"></i> Criar meu bolão</a>
            <a href="#boloes" class="btn btn--secondary btn--lg">Ver bolões públicos</a>
          </div>

          <!-- Entrada destacada do bolão real que roda na empresa (preservado) -->
          <div class="copa-strip">
            <span class="icon-chip"><i class="fa-solid fa-earth-americas"></i></span>
            <div class="copa-strip__text">
              <strong>Bolão Copa 2026</strong>
              <span>O bolão que já está rolando — palpites, ranking e chaveamento ao vivo.</span>
            </div>
            <a href="{{ route('bolao') }}" class="btn btn--gold btn--sm">Acessar <i class="fa-solid fa-arrow-right"></i></a>
          </div>

          <div class="hero__trust">
            <div class="avatar-group" aria-hidden="true">
              <span class="avatar avatar--sm avatar--stack" style="background:#0c5f49">L</span>
              <span class="avatar avatar--sm avatar--stack" style="background:#00995a">M</span>
              <span class="avatar avatar--sm avatar--stack" style="background:#00b86b">C</span>
              <span class="avatar avatar--sm avatar--stack" style="background:#f0b13a">R</span>
            </div>
            <span>Amigos disputando bolões em tempo real</span>
          </div>
        </div>

        <!-- Preview ao vivo do Bolão Copa 2026 (dados reais do banco) -->
        <div class="hero__mock" id="hero-preview" aria-hidden="true" aria-live="polite">
          <div class="mock-window">
            <div class="mock-window__bar"><span></span><span></span><span></span></div>
            <div class="mock-row mock-row--match">
              <article class="card hero-match-card">
                <span class="badge badge--live" id="hero-preview-badge">Carregando</span>
                <div id="hero-preview-match">
                  <div class="hero-match-grid">
                    <div class="hero-match-team hero-match-team--home">
                      <span class="team-name">…</span>
                    </div>
                    <div class="hero-match-score">—</div>
                    <div class="hero-match-team hero-match-team--away">
                      <span class="team-name">…</span>
                    </div>
                  </div>
                </div>
              </article>
            </div>
            <div class="mock-row">
              <div class="card mock-rank">
                <h4><i class="fa-solid fa-ranking-star"></i> Ranking</h4>
                <div id="hero-preview-ranking">
                  <div class="mock-rank-row is-top"><span class="mock-rank-pos">…</span><span class="mock-rank-name">Carregando</span><span class="mock-rank-pts">—</span></div>
                </div>
              </div>
              <div class="card mock-rank">
                <h4><i class="fa-solid fa-pen-to-square" style="color:var(--green-500)"></i> Seu palpite</h4>
                <div id="hero-preview-palpite">
                  <p class="mock-guest-hint">Carregando…</p>
                </div>
              </div>
            </div>
          </div>
          <div class="mock-float" id="hero-preview-float" hidden>
            <span class="icon-chip icon-chip--gold"><i class="fa-solid fa-bullseye"></i></span>
            <div><div class="v">+3 pts</div><div class="k">Placar exato!</div></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== MÉTRICAS ===================== -->
    <section class="section" style="padding-block: var(--space-6);">
      <div class="container">
        <div class="metrics">
          <div class="metric"><div class="metric-value">13+</div><div class="metric-label">Competições no catálogo</div></div>
          <div class="metric"><div class="metric-value">Tempo real</div><div class="metric-label">Ranking automático</div></div>
          <div class="metric"><div class="metric-value">Grátis</div><div class="metric-label">Para criar e jogar</div></div>
          <div class="metric"><div class="metric-value">Público/Privado</div><div class="metric-label">Você define as regras</div></div>
        </div>
      </div>
    </section>

    <!-- ===================== COMO FUNCIONA ===================== -->
    <section class="section section--muted" id="como-funciona">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow"><i class="fa-solid fa-list-check"></i> Como funciona</span>
          <h2>Do zero ao ranking em 4 passos</h2>
          <p>Simples de montar, fácil de jogar. Você cuida da diversão, a gente cuida dos resultados.</p>
        </div>
        <div class="grid grid--4">
          <article class="card card--hover step-card"><div class="step-num">01</div><h3>Crie seu bolão</h3><p>Dê um nome, uma descrição e escolha se será público ou privado.</p></article>
          <article class="card card--hover step-card"><div class="step-num">02</div><h3>Escolha campeonato e regras</h3><p>Selecione a competição e configure a pontuação do jeito que quiser.</p></article>
          <article class="card card--hover step-card"><div class="step-num">03</div><h3>Convide amigos</h3><p>Compartilhe um link ou código de convite e monte a galera.</p></article>
          <article class="card card--hover step-card"><div class="step-num">04</div><h3>Acompanhe o ranking</h3><p>Os resultados chegam automáticos e a pontuação atualiza sozinha.</p></article>
        </div>
      </div>
    </section>

    <!-- ===================== FUNCIONALIDADES ===================== -->
    <section class="section" id="recursos">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow"><i class="fa-solid fa-star"></i> Recursos</span>
          <h2>Tudo que um bolão precisa</h2>
          <p>Uma plataforma completa para organizar palpites e disputas entre amigos.</p>
        </div>
        <div class="grid grid--3">
          <article class="card card--hover feature-card"><span class="icon-chip"><i class="fa-solid fa-trophy"></i></span><h3>Bolões personalizados</h3><p>Públicos ou privados, com regras, prazo e premiação definidos por você.</p></article>
          <article class="card card--hover feature-card"><span class="icon-chip"><i class="fa-solid fa-pen-to-square"></i></span><h3>Palpites por partida</h3><p>Palpite jogo a jogo, edite antes do apito inicial e trave após o começo.</p></article>
          <article class="card card--hover feature-card"><span class="icon-chip"><i class="fa-solid fa-ranking-star"></i></span><h3>Ranking automático</h3><p>Pontuação calculada sozinha, com destaque para o top 3 e para você.</p></article>
          <article class="card card--hover feature-card"><span class="icon-chip"><i class="fa-solid fa-sliders"></i></span><h3>Pontuação configurável</h3><p>Placar exato, vencedor, empate ou acerto de gols de um time — você decide.</p></article>
          <article class="card card--hover feature-card"><span class="icon-chip"><i class="fa-solid fa-link"></i></span><h3>Convites por link</h3><p>Chame a galera com um link ou código. Entrar leva segundos.</p></article>
          <article class="card card--hover feature-card"><span class="icon-chip"><i class="fa-solid fa-satellite-dish"></i></span><h3>Resultados oficiais</h3><p>Dados esportivos via Footballdata.io, com atualização opcional em tempo real.</p></article>
        </div>
      </div>
    </section>

    <!-- ===================== PLANOS E TAXA SOBRE PRÊMIO ===================== -->
    <section class="section section--muted" id="planos">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow"><i class="fa-solid fa-tags"></i> Planos</span>
          <h2>Criar bolão é grátis. Extras, só quando você quiser.</h2>
          <p>Monte seu bolão sem pagar nada. Se escolher funcionalidades extras e houver prêmio em dinheiro, o Pitaquinho retém uma pequena porcentagem para cobrir esses recursos.</p>
        </div>

        <div class="pricing-layout">
          <!-- Plano base (sempre grátis) -->
          <article class="card pricing-free">
            <div class="pricing-free__head">
              <span class="badge badge--live">Sempre grátis</span>
              <h3>Bolão essencial</h3>
              <p class="pricing-free__price">R$ 0 <span>/ para sempre</span></p>
            </div>
            <ul class="pricing-free__list">
              <li><i class="fa-solid fa-check" aria-hidden="true"></i> Criar bolão público ou privado</li>
              <li><i class="fa-solid fa-check" aria-hidden="true"></i> Palpites, ranking e convites por link</li>
              <li><i class="fa-solid fa-check" aria-hidden="true"></i> Placares sincronizados 1x por dia via Footballdata.io</li>
              <li><i class="fa-solid fa-minus" aria-hidden="true"></i> <span class="text-muted">Atualização manual na hora (extra opcional)</span></li>
              <li><i class="fa-solid fa-check" aria-hidden="true"></i> Regras de pontuação configuráveis</li>
              <li><i class="fa-solid fa-check" aria-hidden="true"></i> Sem taxa sobre prêmio (sem extras)</li>
            </ul>
            <a href="{{ url('/criar-bolao') }}" class="btn btn--primary btn--block"><i class="fa-solid fa-trophy"></i> Criar bolão grátis</a>
          </article>

          <!-- Simulador interativo de extras + taxa -->
          <article class="card pricing-config" id="pricing-config">
            <div class="pricing-config__head">
              <span class="icon-chip icon-chip--gold"><i class="fa-solid fa-sliders"></i></span>
              <div>
                <h3>Simule seu bolão com extras</h3>
                <p class="text-muted text-sm">Marque os recursos opcionais e informe o prêmio para ver a taxa do Pitaquinho.</p>
              </div>
            </div>

            <fieldset class="pricing-extras" id="pricing-extras">
              <legend class="sr-only">Funcionalidades extras pagas</legend>

              <label class="extra-option extra-option--premium">
                <input type="checkbox" name="extra" value="live-sync" data-fee="8">
                <span class="extra-option__box">
                  <span class="extra-option__icon"><i class="fa-solid fa-arrows-rotate"></i></span>
                  <span class="extra-option__text">
                    <strong>Atualização de placares sob demanda</strong>
                    <span>Botão para sincronizar resultados na hora — o plano grátis atualiza 1x por dia</span>
                  </span>
                  <span class="extra-option__fee extra-option__fee--high">+8%</span>
                </span>
              </label>

              <label class="extra-option">
                <input type="checkbox" name="extra" value="bracket" data-fee="3">
                <span class="extra-option__box">
                  <span class="extra-option__icon"><i class="fa-solid fa-sitemap"></i></span>
                  <span class="extra-option__text">
                    <strong>Chaveamento visual</strong>
                    <span>Árvore interativa da fase eliminatória</span>
                  </span>
                  <span class="extra-option__fee">+3%</span>
                </span>
              </label>

              <label class="extra-option">
                <input type="checkbox" name="extra" value="pdf" data-fee="2">
                <span class="extra-option__box">
                  <span class="extra-option__icon"><i class="fa-solid fa-file-pdf"></i></span>
                  <span class="extra-option__text">
                    <strong>Relatórios em PDF</strong>
                    <span>Exporte ranking e palpites para compartilhar</span>
                  </span>
                  <span class="extra-option__fee">+2%</span>
                </span>
              </label>

              <label class="extra-option">
                <input type="checkbox" name="extra" value="notify" data-fee="3">
                <span class="extra-option__box">
                  <span class="extra-option__icon"><i class="fa-solid fa-bell"></i></span>
                  <span class="extra-option__text">
                    <strong>Notificações automáticas</strong>
                    <span>Avisos de jogos, resultados e ranking por e-mail</span>
                  </span>
                  <span class="extra-option__fee">+3%</span>
                </span>
              </label>

              <label class="extra-option">
                <input type="checkbox" name="extra" value="brand" data-fee="2">
                <span class="extra-option__box">
                  <span class="extra-option__icon"><i class="fa-solid fa-palette"></i></span>
                  <span class="extra-option__text">
                    <strong>Logo e cores personalizadas</strong>
                    <span>Identidade visual do seu grupo ou empresa</span>
                  </span>
                  <span class="extra-option__fee">+2%</span>
                </span>
              </label>

              <label class="extra-option">
                <input type="checkbox" name="extra" value="seasons" data-fee="3">
                <span class="extra-option__box">
                  <span class="extra-option__icon"><i class="fa-solid fa-calendar-days"></i></span>
                  <span class="extra-option__text">
                    <strong>Múltiplas temporadas</strong>
                    <span>Histórico e ranking acumulado entre campeonatos</span>
                  </span>
                  <span class="extra-option__fee">+3%</span>
                </span>
              </label>
            </fieldset>

            <div class="pricing-prize field">
              <label for="prize-amount">Valor total do prêmio (opcional)</label>
              <div class="pricing-prize__input">
                <span class="pricing-prize__prefix" aria-hidden="true">R$</span>
                <input type="number" id="prize-amount" name="prize" min="0" step="10" value="200" placeholder="0">
              </div>
              <p class="text-sm text-muted">A taxa só incide quando há prêmio em dinheiro e extras selecionados.</p>
            </div>

            <div class="pricing-summary" id="pricing-summary" aria-live="polite">
              <div class="pricing-summary__row">
                <span>Taxa do Pitaquinho</span>
                <strong id="fee-percent">0%</strong>
              </div>
              <div class="pricing-summary__row pricing-summary__row--muted" id="fee-amount-row" hidden>
                <span>Retido do prêmio</span>
                <strong id="fee-amount">R$ 0,00</strong>
              </div>
              <div class="pricing-summary__row pricing-summary__row--highlight" id="net-prize-row" hidden>
                <span>Prêmio líquido ao vencedor</span>
                <strong id="net-prize">R$ 200,00</strong>
              </div>
              <p class="pricing-summary__note" id="fee-note">Sem extras selecionados — nenhuma taxa sobre o prêmio.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ===================== COMPETIÇÕES (renderizado via JS) ===================== -->
    <section class="section section--muted" id="competicoes">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow"><i class="fa-solid fa-earth-americas"></i> Competições</span>
          <h2>Escolha o campeonato do seu bolão</h2>
          <p>Do Mundial às principais ligas europeias e ao Brasileirão.</p>
        </div>
        <div class="grid grid--4" id="competition-cards"><!-- preenchido por landing.js a partir de competitions.js --></div>
      </div>
    </section>

    <!-- ===================== BOLÕES EM DESTAQUE ===================== -->
    <section class="section" id="boloes">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow"><i class="fa-solid fa-fire"></i> Em destaque</span>
          <h2>Bolões públicos para entrar agora</h2>
          <p>Exemplos de disputas em andamento. Entre em uma ou crie a sua.</p>
        </div>
        <!-- MOCK: bolões fictícios — sem backend, dados ilustrativos até haver persistência -->
        <div class="grid grid--3">
          <article class="card card--hover pool-card">
            <div class="pool-head">
              <div><h3>Bolão Copa 2026</h3><p class="pool-comp">Copa do Mundo · Empresa</p></div>
              <span class="badge badge--live">Ao vivo</span>
            </div>
            <div class="pool-meta">
              <div class="pool-meta-item"><span class="k">Jogadores</span><span class="v">8</span></div>
              <div class="pool-meta-item"><span class="k">Prêmio</span><span class="v">R$ 120</span></div>
              <div class="pool-meta-item"><span class="k">Regra</span><span class="v">3 / 1 pt</span></div>
            </div>
            <div class="pool-foot">
              <div class="avatar-group" aria-hidden="true">
                <span class="avatar avatar--sm avatar--stack" style="background:#0c5f49">L</span>
                <span class="avatar avatar--sm avatar--stack" style="background:#00995a">M</span>
                <span class="avatar avatar--sm avatar--stack" style="background:#00b86b">+6</span>
              </div>
              <a href="{{ route('bolao') }}" class="btn btn--primary btn--sm">Acessar</a>
            </div>
          </article>

          <article class="card card--hover pool-card">
            <div class="pool-head">
              <div><h3>Champions da Firma</h3><p class="pool-comp">Champions League</p></div>
              <span class="badge badge--soon">Em breve</span>
            </div>
            <div class="pool-meta">
              <div class="pool-meta-item"><span class="k">Jogadores</span><span class="v">12</span></div>
              <div class="pool-meta-item"><span class="k">Prêmio</span><span class="v">R$ 200</span></div>
              <div class="pool-meta-item"><span class="k">Tipo</span><span class="v">Privado</span></div>
            </div>
            <div class="pool-foot">
              <div class="avatar-group" aria-hidden="true">
                <span class="avatar avatar--sm avatar--stack" style="background:#0c5f49">A</span>
                <span class="avatar avatar--sm avatar--stack" style="background:#00995a">+11</span>
              </div>
              <a href="{{ url('/pool') }}" class="btn btn--secondary btn--sm">Participar</a>
            </div>
          </article>

          <article class="card card--hover pool-card">
            <div class="pool-head">
              <div><h3>Brasileirão dos Amigos</h3><p class="pool-comp">Brasileirão Série A</p></div>
              <span class="badge badge--gold">Aberto</span>
            </div>
            <div class="pool-meta">
              <div class="pool-meta-item"><span class="k">Jogadores</span><span class="v">24</span></div>
              <div class="pool-meta-item"><span class="k">Prêmio</span><span class="v">Simbólico</span></div>
              <div class="pool-meta-item"><span class="k">Tipo</span><span class="v">Público</span></div>
            </div>
            <div class="pool-foot">
              <div class="avatar-group" aria-hidden="true">
                <span class="avatar avatar--sm avatar--stack" style="background:#00995a">G</span>
                <span class="avatar avatar--sm avatar--stack" style="background:#00b86b">+23</span>
              </div>
              <a href="{{ url('/pool') }}" class="btn btn--secondary btn--sm">Participar</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ===================== NOTÍCIAS ===================== -->
    <section class="section section--muted" id="noticias">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow"><i class="fa-solid fa-newspaper"></i> Notícias</span>
          <h2>Fique por dentro do futebol</h2>
          <p>Resumos e destaques das competições dos seus bolões.</p>
        </div>
        <!-- MOCK: notícias fictícias — estrutura pronta para futura API de notícias esportivas -->
        <div class="grid grid--3">
          <article class="card card--hover news-card">
            <div class="news-thumb"><i class="fa-solid fa-futbol"></i></div>
            <div class="news-body">
              <span class="badge">Copa do Mundo</span>
              <h3>Grupos definidos para a Copa 2026</h3>
              <p class="news-excerpt">Confira o chaveamento completo e as seleções favoritas da edição com 48 times.</p>
              <span class="news-meta"><i class="fa-regular fa-clock"></i> Há 2 dias</span>
            </div>
          </article>
          <article class="card card--hover news-card">
            <div class="news-thumb"><i class="fa-solid fa-star"></i></div>
            <div class="news-body">
              <span class="badge">Champions</span>
              <h3>Fase de liga entra na reta decisiva</h3>
              <p class="news-excerpt">Times brigam por vaga direta nas oitavas enquanto outros disputam o playoff.</p>
              <span class="news-meta"><i class="fa-regular fa-clock"></i> Há 4 dias</span>
            </div>
          </article>
          <article class="card card--hover news-card">
            <div class="news-thumb"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="news-body">
              <span class="badge">Brasileirão</span>
              <h3>Rodada com clássicos movimenta o topo</h3>
              <p class="news-excerpt">Líderes se enfrentam e ranking dos bolões deve mudar bastante nesta semana.</p>
              <span class="news-meta"><i class="fa-regular fa-clock"></i> Há 6 dias</span>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ===================== SOBRE ===================== -->
    <section class="section" id="sobre">
      <div class="container container--narrow text-center">
        <span class="eyebrow" style="color:var(--green-600)"><i class="fa-solid fa-people-group"></i> Sobre</span>
        <h2 style="margin-top: var(--space-3)">Nascemos como um bolão entre amigos</h2>
        <p class="text-muted text-lg" style="margin-top: var(--space-4)">
          O Pitaquinho começou como um site simples para organizar o bolão da empresa na Copa. Deu tão certo
          que virou plataforma: hoje qualquer um pode criar seu bolão, convidar a galera, definir regras e
          disputar pontuações calculadas automaticamente a partir de resultados reais. Continuamos com o mesmo
          espírito — futebol, amigos e aquela zoeira saudável de quem cravou o placar.
        </p>
      </div>
    </section>

    <!-- ===================== CONTATO + FAQ ===================== -->
    <section class="section section--muted" id="contato">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow"><i class="fa-solid fa-envelope"></i> Contato</span>
          <h2>Fale com a gente</h2>
          <p>Dúvidas, sugestões ou suporte? Estamos por aqui.</p>
        </div>
        <div class="contact-grid">
          <!-- MOCK: formulário sem backend — submit apenas exibe confirmação local -->
          <form class="card" id="contact-form" novalidate>
            <div class="field">
              <label for="c-name">Nome</label>
              <input type="text" id="c-name" name="name" required autocomplete="name" placeholder="Seu nome">
            </div>
            <div class="field">
              <label for="c-email">E-mail</label>
              <input type="email" id="c-email" name="email" required autocomplete="email" placeholder="voce@email.com">
            </div>
            <div class="field">
              <label for="c-msg">Mensagem</label>
              <textarea id="c-msg" name="message" required placeholder="Como podemos ajudar?"></textarea>
            </div>
            <button type="submit" class="btn btn--primary btn--block">Enviar mensagem</button>
            <p class="text-sm text-muted" id="contact-feedback" role="status" style="margin-top: var(--space-3)"></p>
          </form>

          <div>
            <h3 style="margin-bottom: var(--space-4)">Perguntas frequentes</h3>
            <details class="faq-item" open><summary>O Pitaquinho é uma casa de apostas?</summary><p>Não. É uma plataforma de entretenimento e organização de palpites entre amigos. Não intermediamos apostas.</p></details>
            <details class="faq-item"><summary>Preciso pagar para criar um bolão?</summary><p>Não. Criar e jogar é grátis, com placares atualizados automaticamente 1x por dia. Funcionalidades extras (atualização sob demanda, chaveamento visual, relatórios, notificações etc.) são opcionais — e, se você tiver prêmio em dinheiro, o Pitaquinho retém uma pequena porcentagem do valor para cobrir esses recursos.</p></details>
            <details class="faq-item"><summary>De onde vêm os resultados?</summary><p>Exclusivamente da <a href="https://footballdata.io/documentation" target="_blank" rel="noopener noreferrer">Footballdata.io</a>, sincronizados automaticamente 1x por dia (ou manualmente pelo administrador). Não há placares digitados à mão.</p></details>
            <details class="faq-item"><summary>Meu bolão pode ser privado?</summary><p>Sim. Você escolhe se ele é público (qualquer um entra) ou privado (só com link/código de convite).</p></details>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== CTA FINAL ===================== -->
    <section class="section">
      <div class="container">
        <div class="cta-band">
          <h2>Seu bolão de futebol, organizado em um só lugar.</h2>
          <p>Crie bolões, convide amigos e acompanhe tudo em tempo real.</p>
          <div class="hero__cta">
            <a href="{{ url('/criar-bolao') }}" class="btn btn--gold btn--lg"><i class="fa-solid fa-trophy"></i> Criar bolão grátis</a>
            <a href="{{ route('bolao') }}" class="btn btn--secondary btn--on-dark btn--lg">Ver o Bolão Copa 2026</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ===================== FOOTER ===================== -->
  @include('partials.footer')

  @push('scripts')
    <script src="{{ route('bolao.data') }}"></script>
    <x-vite-assets assets="resources/js/entry-landing.js" />
  @endpush
@endsection

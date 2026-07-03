@extends('layouts.dashboard')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Painel — Pitaquinho</title>
  <meta name="description" content="Seu painel Pitaquinho: bolões, palpites, rankings e configurações da conta.">
  @include('partials.favicon')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  @include('partials.auth-flash-script')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <x-vite-assets :assets="['resources/css/app-dashboard.css', 'resources/js/entry-dashboard.js']" />
@endsection

@section('page_title', 'Visão geral')
@section('page_subtitle', 'Olá, ' . auth()->user()->name . '! Aqui está o resumo do seu bolão e atalhos para o que importa.')

@section('content')
  {{-- Faixa de boas-vindas --}}
  <section class="dash-welcome" aria-labelledby="dash-welcome-title">
    <div class="dash-welcome__copy">
      <p class="dash-welcome__eyebrow"><i class="fa-solid fa-sparkles" aria-hidden="true"></i> Centro de comando</p>
      <h2 id="dash-welcome-title">Tudo do seu bolão, organizado</h2>
      <p>Gerencie acessos, acompanhe resultados e entre no mata-mata com um clique.</p>
      <div class="dash-welcome__actions">
        @if ($bolaoPrincipal)
          <a href="{{ route('bolao.show', $bolaoPrincipal->bol_slug) }}" class="btn btn--primary">
            <i class="fa-solid fa-play" aria-hidden="true"></i> Abrir bolão
          </a>
          @if ($bolaoPrincipal->usuarioPodeGerir(auth()->user()))
            <a href="{{ $bolaoPrincipal->urlEditar() }}" class="btn btn--secondary btn--on-dark">
              <i class="fa-solid fa-sliders" aria-hidden="true"></i> Configurar bolão
            </a>
          @endif
        @else
          <a href="{{ route('home') }}" class="btn btn--primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Criar bolão
          </a>
        @endif
        <a href="{{ route('profile.edit') }}" class="btn btn--secondary btn--on-dark">
          <i class="fa-solid fa-user" aria-hidden="true"></i> Minha conta
        </a>
      </div>
    </div>
    <div class="dash-welcome__visual" aria-hidden="true">
      <div class="dash-welcome__orb dash-welcome__orb--1"></div>
      <div class="dash-welcome__orb dash-welcome__orb--2"></div>
      <i class="fa-solid fa-trophy dash-welcome__icon"></i>
    </div>
  </section>

  {{-- Métricas rápidas --}}
  <section class="dash-stats" aria-label="Resumo do bolão">
    <article class="dash-stat card">
      <span class="dash-stat__icon" style="--stat-color: var(--green-500)"><i class="fa-solid fa-users"></i></span>
      <div>
        <p class="dash-stat__label">Participantes</p>
        <p class="dash-stat__value">{{ $stats['participantes'] }}</p>
      </div>
    </article>
    <article class="dash-stat card">
      <span class="dash-stat__icon" style="--stat-color: var(--green-700)"><i class="fa-solid fa-futbol"></i></span>
      <div>
        <p class="dash-stat__label">Jogos com placar</p>
        <p class="dash-stat__value">{{ $stats['jogos_finalizados'] }}<span class="dash-stat__suffix">/{{ $stats['jogos_total'] }}</span></p>
      </div>
    </article>
    <article class="dash-stat card">
      <span class="dash-stat__icon" style="--stat-color: var(--gold-500)"><i class="fa-solid fa-trophy"></i></span>
      <div>
        <p class="dash-stat__label">Prêmio do bolão</p>
        <p class="dash-stat__value dash-stat__value--gold">{{ $stats['premio'] }}</p>
      </div>
    </article>
    <article class="dash-stat card">
      <span class="dash-stat__icon" style="--stat-color: var(--green-600)"><i class="fa-solid fa-user-check"></i></span>
      <div>
        <p class="dash-stat__label">Seu vínculo</p>
        <p class="dash-stat__value dash-stat__value--sm">
          @if ($participante)
            {{ $participante->par_nome }}
          @else
            Não vinculado
          @endif
        </p>
      </div>
    </article>
  </section>

  <div class="dash-layout-grid">
    {{-- Coluna principal --}}
    <div class="dash-layout-grid__main">
      <section class="dash-panel" aria-labelledby="dash-boloes-title">
        <header class="dash-panel__head">
          <h2 id="dash-boloes-title"><i class="fa-solid fa-trophy" aria-hidden="true"></i> Seus bolões</h2>
        </header>

        @if ($boloes->isEmpty())
          <p class="dash-empty">Nenhum bolão visível para sua conta. Peça ao organizador para incluir seu ID de usuário.</p>
        @else
          <ul class="dash-boloes-list">
            @foreach ($boloes as $bolao)
              <li class="dash-bolao-row card">
                <div class="dash-bolao-row__info">
                  <a href="{{ $bolao->urlEditar() }}" class="dash-bolao-row__name">{{ $bolao->bol_nome }}</a>
                  <p class="dash-bolao-row__meta">
                    <span class="badge badge--live">{{ $bolao->bol_acesso }}</span>
                    {{ $bolao->participantes()->count() }} participantes
                    @if ($bolao->bol_premio)
                      · {{ $bolao->bol_premio }}
                    @endif
                  </p>
                  <code class="dash-bolao-row__url">{{ $bolao->urlJogar() }}</code>
                </div>
                <div class="dash-bolao-row__actions">
                  <a href="{{ $bolao->urlEditar() }}" class="btn btn--secondary btn--sm" title="Editar configurações">
                    <i class="fa-solid fa-pen"></i> Editar
                  </a>
                  <a href="{{ route('bolao.show', $bolao->bol_slug) }}" class="btn btn--primary btn--sm" title="Entrar para jogar">
                    <i class="fa-solid fa-play"></i> Abrir
                  </a>
                </div>
              </li>
            @endforeach
          </ul>
        @endif
      </section>

      <section class="dash-panel" aria-labelledby="dash-quick-title">
        <header class="dash-panel__head">
          <h2 id="dash-quick-title"><i class="fa-solid fa-bolt" aria-hidden="true"></i> Acesso rápido</h2>
        </header>

        <div class="dash-quick-grid">
          @if ($bolaoPrincipal)
            <a href="{{ route('bolao.show', $bolaoPrincipal->bol_slug) }}" class="dash-quick-card dash-quick-card--featured card card--hover">
              <span class="dash-quick-card__badge badge badge--live">Ativo</span>
              <span class="dash-quick-card__icon"><i class="fa-solid fa-earth-americas"></i></span>
              <h3>{{ $bolaoPrincipal->bol_nome }}</h3>
              <p>Palpites, ranking, eliminados e chaveamento.</p>
              <span class="dash-quick-card__link">Abrir bolão <i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <a href="{{ route('bolao.show', $bolaoPrincipal->bol_slug) }}#ranking" class="dash-quick-card card card--hover">
              <span class="dash-quick-card__icon" style="--qc-color: var(--gold-500)"><i class="fa-solid fa-ranking-star"></i></span>
              <h3>Ver ranking</h3>
              <p>Confira a classificação geral dos participantes.</p>
            </a>

            <a href="{{ route('bolao.show', $bolaoPrincipal->bol_slug) }}#chaveamento" class="dash-quick-card card card--hover">
              <span class="dash-quick-card__icon" style="--qc-color: var(--green-700)"><i class="fa-solid fa-sitemap"></i></span>
              <h3>Chaveamento</h3>
              <p>Visualize o mata-mata das chaves A e B.</p>
            </a>
          @endif

          <div class="dash-quick-card card dash-quick-card--disabled" aria-disabled="true">
            <span class="dash-quick-card__icon" style="--qc-color: var(--text-muted)"><i class="fa-solid fa-plus"></i></span>
            <h3>Criar bolão</h3>
            <p>Organize um novo bolão e convide amigos.</p>
            <span class="badge badge--soon">Em breve</span>
          </div>
        </div>
      </section>

      <section class="dash-panel" aria-labelledby="dash-activity-title">
        <header class="dash-panel__head">
          <h2 id="dash-activity-title"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Atividade recente</h2>
        </header>
        <ul class="dash-activity">
          <li class="dash-activity__item">
            <span class="dash-activity__dot dash-activity__dot--live"></span>
            <div>
              <strong>{{ $bolaoPrincipal?->bol_nome ?? 'Bolão' }} em andamento</strong>
              <p>{{ $stats['jogos_finalizados'] }} jogos já têm placar oficial sincronizado.</p>
            </div>
            <time class="dash-activity__time">Agora</time>
          </li>
          <li class="dash-activity__item">
            <span class="dash-activity__dot"></span>
            <div>
              <strong>Sua conta está ativa</strong>
              <p>Último acesso pelo painel web.</p>
            </div>
            <time class="dash-activity__time">{{ now()->translatedFormat('d M') }}</time>
          </li>
          @if ($participante)
            <li class="dash-activity__item">
              <span class="dash-activity__dot dash-activity__dot--ok"></span>
              <div>
                <strong>Perfil vinculado ao bolão</strong>
                <p>Você participa como <strong>{{ $participante->par_nome }}</strong>.</p>
              </div>
            </li>
          @endif
        </ul>
      </section>
    </div>

    {{-- Coluna lateral --}}
    <aside class="dash-layout-grid__aside" aria-label="Painel lateral">
      <section class="dash-panel card dash-account">
        <header class="dash-panel__head dash-panel__head--compact">
          <h2><i class="fa-solid fa-id-card" aria-hidden="true"></i> Sua conta</h2>
        </header>
        <div class="dash-account__profile">
          <span class="dash-account__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
          <div>
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ auth()->user()->email }}</span>
          </div>
        </div>
        <ul class="dash-account__links">
          <li><a href="{{ route('profile.edit') }}"><i class="fa-solid fa-user-pen"></i> Editar perfil</a></li>
          <li><a href="{{ route('profile.edit') }}"><i class="fa-solid fa-key"></i> Alterar senha</a></li>
          <li><a href="{{ route('home') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i> Ver site público</a></li>
        </ul>
      </section>

      <section class="dash-panel card dash-help">
        <h2 class="dash-help__title"><i class="fa-solid fa-circle-info"></i> Pontuação</h2>
        <ul class="dash-help__list">
          <li><span class="dash-help__pts">+3</span> placar exato</li>
          <li><span class="dash-help__pts">+1</span> acerto do vencedor</li>
        </ul>
        <p class="dash-help__note">Regras do {{ $bolaoPrincipal?->bol_nome ?? 'bolão' }}.</p>
      </section>

      <section class="dash-panel card dash-help dash-help--dark">
        <h2 class="dash-help__title"><i class="fa-solid fa-headset"></i> Precisa de ajuda?</h2>
        <p>Organize palpites com o grupo e acompanhe tudo pelo bolão oficial.</p>
        @if ($bolaoPrincipal)
          <a href="{{ route('bolao.show', $bolaoPrincipal->bol_slug) }}" class="btn btn--secondary btn--block btn--sm">Abrir central do bolão</a>
        @endif
      </section>
    </aside>
  </div>
@endsection

@php
  $user = auth()->user();
  $participante = $user->participante;
  $iniciais = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<aside class="dash-sidebar" id="dash-sidebar" aria-label="Menu do painel">
  <div class="dash-sidebar__head">
    <a href="{{ route('dashboard') }}" class="dash-sidebar__brand">
      @include('partials.brand-mark')
      <span class="dash-sidebar__brand-text">
        <strong>Pitaquinho</strong>
        <span>Painel</span>
      </span>
    </a>
    <button
      type="button"
      class="dash-sidebar__close"
      id="dash-sidebar-close"
      aria-label="Fechar menu"
    >
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
  </div>

  <nav class="dash-sidebar__nav" aria-label="Navegação do painel">
    <p class="dash-sidebar__label">Principal</p>
    <ul class="dash-nav-list">
      <li>
        <a href="{{ route('dashboard') }}" class="dash-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
          <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
          <span>Visão geral</span>
        </a>
      </li>
      <li>
        <a href="{{ route('bolao.show', 'copa') }}" class="dash-nav-link">
          <i class="fa-solid fa-earth-americas" aria-hidden="true"></i>
          <span>Bolão Copa 2026</span>
          <span class="dash-nav-badge">Ao vivo</span>
        </a>
      </li>
      <li>
        <a href="{{ url('/criar-bolao') }}" class="dash-nav-link dash-nav-link--muted">
          <i class="fa-solid fa-plus" aria-hidden="true"></i>
          <span>Criar bolão</span>
          <span class="dash-nav-soon">Em breve</span>
        </a>
      </li>
    </ul>

    <p class="dash-sidebar__label">Conta</p>
    <ul class="dash-nav-list">
      <li>
        <a href="{{ route('profile.edit') }}" class="dash-nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
          <i class="fa-solid fa-user-gear" aria-hidden="true"></i>
          <span>Configurações</span>
        </a>
      </li>
      <li>
        <a href="{{ route('home') }}" class="dash-nav-link">
          <i class="fa-solid fa-house" aria-hidden="true"></i>
          <span>Site público</span>
        </a>
      </li>
    </ul>
  </nav>

  <div class="dash-sidebar__foot">
    <div class="dash-sidebar__user">
      <span class="dash-sidebar__avatar" aria-hidden="true">{{ $iniciais }}</span>
      <div class="dash-sidebar__user-meta">
        <strong>{{ $user->name }}</strong>
        <span>{{ $user->email }}</span>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}" class="dash-sidebar__logout">
      @csrf
      <button type="submit" class="dash-nav-link dash-nav-link--danger">
        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
        <span>Sair</span>
      </button>
    </form>
  </div>
</aside>

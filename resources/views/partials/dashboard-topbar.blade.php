@php
  $pageTitle = trim($__env->yieldContent('page_title')) ?: 'Visão geral';
  $pageSubtitle = trim($__env->yieldContent('page_subtitle')) ?: 'Acompanhe bolões, palpites e sua conta em um só lugar.';
@endphp

<header class="dash-topbar">
  <div class="dash-topbar__lead">
    <button
      type="button"
      class="dash-topbar__menu"
      id="dash-sidebar-open"
      aria-label="Abrir menu"
      aria-controls="dash-sidebar"
      aria-expanded="false"
    >
      <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>
    <div class="dash-topbar__titles">
      <nav class="dash-breadcrumb" aria-label="Você está em">
        <a href="{{ route('dashboard') }}">Painel</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span aria-current="page">{{ $pageTitle }}</span>
      </nav>
      <h1 class="dash-topbar__title">{{ $pageTitle }}</h1>
      <p class="dash-topbar__subtitle">{{ $pageSubtitle }}</p>
    </div>
  </div>

  <div class="dash-topbar__actions">
    <a href="{{ route('bolao.show', 'copa') }}" class="btn btn--primary btn--sm dash-topbar__cta">
      <i class="fa-solid fa-futbol" aria-hidden="true"></i>
      <span class="dash-topbar__cta-label">Abrir bolão</span>
    </a>
    <a href="{{ route('profile.edit') }}" class="dash-topbar__profile" aria-label="Configurações da conta">
      <span class="dash-topbar__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
    </a>
  </div>
</header>

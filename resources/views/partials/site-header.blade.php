  {{-- Header da landing (Pitaquinho). --}}
  <header class="site-header">
    <div class="container site-header__inner">
      <a href="{{ route('home') }}" class="brand" aria-label="Pitaquinho — página inicial">
        @include('partials.brand-mark')
        <span class="brand__name">Pitaquinho</span>
      </a>

      <nav class="site-nav" id="site-nav" aria-label="Navegação principal">
        <a href="{{ route('home') }}#como-funciona">Como funciona</a>
        <a href="{{ route('home') }}#planos">Planos</a>
        <a href="{{ route('home') }}#boloes">Bolões</a>
        <a href="{{ route('home') }}#competicoes">Competições</a>
        <a href="{{ route('home') }}#noticias">Notícias</a>
        <a href="{{ route('home') }}#sobre">Sobre</a>
        <a href="{{ route('home') }}#contato">Contato</a>
      </nav>

      <div class="header-actions">
        @auth
          <div class="user-menu" id="user-menu">
            <button
              type="button"
              class="user-menu__toggle"
              id="user-menu-toggle"
              aria-haspopup="true"
              aria-expanded="false"
              aria-controls="user-menu-dropdown"
            >
              <span class="user-menu__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
              <span class="user-menu__name">{{ auth()->user()->name }}</span>
              <i class="fa-solid fa-chevron-down user-menu__caret" aria-hidden="true"></i>
            </button>
            <div class="user-menu__dropdown" id="user-menu-dropdown" hidden>
              <a href="{{ route('dashboard') }}" class="user-menu__item">
                <i class="fa-solid fa-gauge-high" aria-hidden="true"></i> Painel
              </a>
              <a href="{{ route('bolao.show', 'copa') }}" class="user-menu__item">
                <i class="fa-solid fa-earth-americas" aria-hidden="true"></i> Bolão Copa 2026
              </a>
              <form method="POST" action="{{ route('logout') }}" class="user-menu__logout">
                @csrf
                <button type="submit" class="user-menu__item user-menu__item--danger">
                  <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Sair
                </button>
              </form>
            </div>
          </div>
        @else
          <a href="{{ route('login') }}" class="btn btn--ghost btn--sm">Entrar</a>
        @endauth
        <a href="{{ url('/criar-bolao') }}" class="btn btn--primary btn--sm">
          <i class="fa-solid fa-plus" aria-hidden="true"></i>
          <span class="btn__label">Criar bolão</span>
        </a>
        <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="site-nav">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

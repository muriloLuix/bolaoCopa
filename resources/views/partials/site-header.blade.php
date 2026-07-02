  {{-- Header da landing (Pitaquinho). Extraído verbatim de index.html. --}}
  <header class="site-header">
    <div class="container site-header__inner">
      <a href="{{ route('home') }}" class="brand" aria-label="Pitaquinho — página inicial">
        <span class="brand__mark"><i class="fa-solid fa-futbol"></i></span>
        Pitaquinho
      </a>

      <nav class="site-nav" id="site-nav" aria-label="Navegação principal">
        <a href="#como-funciona">Como funciona</a>
        <a href="#planos">Planos</a>
        <a href="#boloes">Bolões</a>
        <a href="#competicoes">Competições</a>
        <a href="#noticias">Notícias</a>
        <a href="#sobre">Sobre</a>
        <a href="#contato">Contato</a>
      </nav>

      <div class="header-actions">
        <a href="{{ url('/login') }}" class="btn btn--ghost btn--sm">Entrar</a>
        <a href="{{ url('/criar-bolao') }}" class="btn btn--primary btn--sm"><i class="fa-solid fa-plus"></i> Criar bolão</a>
        <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="site-nav">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

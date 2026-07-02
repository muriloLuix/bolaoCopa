  {{--
     Header minimalista das telas de autenticação (login, registro, senha, perfil).
     Reaproveita a mesma marca/estrutura de partials/site-header.blade.php
     (classes .site-header/.brand/.brand__mark), mas sem o menu de navegação
     completo da landing — só a marca, para não distrair durante o login/cadastro.
  --}}
  <header class="site-header auth-header">
    <div class="container site-header__inner auth-header__inner">
      <a href="{{ route('home') }}" class="brand" aria-label="Pitaquinho — página inicial">
        <span class="brand__mark"><i class="fa-solid fa-futbol"></i></span>
        Pitaquinho
      </a>
    </div>
  </header>

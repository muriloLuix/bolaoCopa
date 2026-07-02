{{--
  Layout split-screen para autenticação: formulário à esquerda (50%),
  painel visual verde à direita (50%) — slot vazio para conteúdo futuro.
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  @include('partials.auth-head')
  @yield('head')
</head>
<body class="auth-page">
  <a class="skip-link" href="#main">Pular para o conteúdo</a>

  <div class="auth-layout">
    <section class="auth-layout__form" aria-label="Formulário de autenticação">
      <main id="main" class="auth-form-pane">
        <header class="auth-form-top">
          <a href="{{ route('home') }}" class="brand auth-brand" aria-label="Pitaquinho — página inicial">
            @include('partials.brand-mark')
            Pitaquinho
          </a>
        </header>

        <div class="auth-form-body" id="auth-form-body">
          @yield('content')
        </div>

        <footer class="auth-form-foot">
          <a href="{{ route('home') }}" class="auth-back-home">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar ao início
          </a>
        </footer>
      </main>
    </section>

    <aside class="auth-layout__visual" aria-hidden="true">
      <div class="auth-visual__bg"></div>
      <div class="auth-visual__slot">
        @hasSection('visual')
          @yield('visual')
        @else
          @include('partials.auth-visual-brand')
        @endif
      </div>
    </aside>
  </div>
</body>
</html>

{{--
  Layout do painel autenticado: sidebar fixa + área principal.
  Separado da landing para dar cara de “centro de comando”, não de página pública.
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  @yield('head')
</head>
<body class="dash-body">
  <a class="skip-link" href="#main">Pular para o conteúdo</a>

  <div class="dash-app" id="dash-app">
    @include('partials.dashboard-sidebar')

    <div class="dash-main">
      @include('partials.dashboard-topbar')

      <main id="main" class="dash-content">
        @yield('content')
      </main>
    </div>

    <div class="dash-backdrop" id="dash-backdrop" hidden aria-hidden="true"></div>
  </div>

  @stack('scripts')
</body>
</html>

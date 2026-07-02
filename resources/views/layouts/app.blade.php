{{--
   | Layout base mínimo da migração.
   | Mantém <!DOCTYPE>, <html lang="pt-BR"> e as meta tags comuns (charset/viewport);
   | cada página injeta o resto do <head> (title, fontes, CSS, @vite) via @yield('head')
   | e o conteúdo via @yield('body'). As duas páginas legadas têm <head> distintos
   | (fontes/tema diferentes), por isso o layout não força uniformidade.
--}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
   @yield('head')
</head>
<body>
   @yield('body')
   @stack('scripts')
</body>
</html>

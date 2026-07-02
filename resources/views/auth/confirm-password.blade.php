@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Confirmar senha — Pitaquinho</title>
  <meta name="description" content="Confirme sua senha para continuar em uma área segura da sua conta Pitaquinho.">
  <link rel="icon" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/svgs/solid/futbol.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
  @vite(['resources/css/app-auth.css'])
@endsection

@section('body')
  <a class="skip-link" href="#main">Pular para o conteúdo</a>

  @include('partials.auth-header')

  <main id="main" class="auth-shell">
    <div class="card auth-card">
      <div class="auth-card__head">
        <h1>Confirmar senha</h1>
        <p>Esta é uma área segura da aplicação. Confirme sua senha antes de continuar.</p>
      </div>

      <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
          <x-input-label for="password" :value="__('Senha')" />
          <x-text-input id="password" type="password" name="password" required autocomplete="current-password" autofocus />
          <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="auth-actions auth-actions--end">
          <x-primary-button>Confirmar</x-primary-button>
        </div>
      </form>
    </div>
  </main>
@endsection

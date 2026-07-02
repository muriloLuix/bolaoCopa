@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Entrar — Pitaquinho</title>
  <meta name="description" content="Entre na sua conta Pitaquinho para acessar seus bolões, palpites e rankings.">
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
        <h1>Entrar</h1>
        <p>Acesse sua conta para participar dos seus bolões.</p>
      </div>

      <x-auth-session-status :status="session('status')" />

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
          <x-input-label for="email" :value="__('E-mail')" />
          <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
          <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="form-group">
          <x-input-label for="password" :value="__('Senha')" />
          <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
          <x-input-error :messages="$errors->get('password')" />
        </div>

        <label class="form-checkbox" for="remember_me">
          <input id="remember_me" type="checkbox" name="remember">
          <span>Lembrar-me</span>
        </label>

        <div class="auth-actions">
          @if (Route::has('password.request'))
            <a class="auth-link" href="{{ route('password.request') }}">Esqueceu a senha?</a>
          @endif

          <x-primary-button>Entrar</x-primary-button>
        </div>
      </form>

      <p class="auth-switch">Não tem conta? <a href="{{ route('register') }}">Cadastre-se</a></p>
    </div>
  </main>
@endsection

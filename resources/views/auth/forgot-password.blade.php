@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Esqueci minha senha — Pitaquinho</title>
  <meta name="description" content="Recupere o acesso à sua conta Pitaquinho enviando um link de redefinição de senha para seu e-mail.">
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
        <h1>Esqueceu a senha?</h1>
        <p>Sem problema. Informe seu e-mail e enviaremos um link para você escolher uma nova senha.</p>
      </div>

      <x-auth-session-status :status="session('status')" />

      <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
          <x-input-label for="email" :value="__('E-mail')" />
          <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
          <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-actions auth-actions--end">
          <x-primary-button>Enviar link de redefinição</x-primary-button>
        </div>
      </form>

      <p class="auth-switch">Lembrou a senha? <a href="{{ route('login') }}">Entrar</a></p>
    </div>
  </main>
@endsection

@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Redefinir senha — Pitaquinho</title>
  <meta name="description" content="Escolha uma nova senha para sua conta Pitaquinho.">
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
        <h1>Redefinir senha</h1>
        <p>Escolha uma nova senha para voltar a acessar sua conta.</p>
      </div>

      <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group">
          <x-input-label for="email" :value="__('E-mail')" />
          <x-text-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
          <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="form-group">
          <x-input-label for="password" :value="__('Nova senha')" />
          <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
          <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="form-group">
          <x-input-label for="password_confirmation" :value="__('Confirmar nova senha')" />
          <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
          <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="auth-actions auth-actions--end">
          <x-primary-button>Redefinir senha</x-primary-button>
        </div>
      </form>

      <p class="auth-switch">Lembrou a senha? <a href="{{ route('login') }}">Entrar</a></p>
    </div>
  </main>
@endsection

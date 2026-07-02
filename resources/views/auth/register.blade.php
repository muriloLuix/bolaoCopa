@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Criar conta — Pitaquinho</title>
  <meta name="description" content="Crie sua conta gratuita no Pitaquinho e comece a criar ou participar de bolões de futebol.">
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
        <h1>Criar conta</h1>
        <p>Cadastre-se para criar bolões, convidar amigos e acompanhar o ranking.</p>
      </div>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
          <x-input-label for="name" :value="__('Nome')" />
          <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
          <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="form-group">
          <x-input-label for="email" :value="__('E-mail')" />
          <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
          <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="form-group">
          <x-input-label for="password" :value="__('Senha')" />
          <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
          <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="form-group">
          <x-input-label for="password_confirmation" :value="__('Confirmar senha')" />
          <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
          <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="auth-actions auth-actions--end">
          <x-primary-button>Criar conta</x-primary-button>
        </div>
      </form>

      <p class="auth-switch">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
    </div>
  </main>
@endsection

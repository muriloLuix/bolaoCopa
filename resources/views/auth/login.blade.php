@extends('layouts.auth')

@section('head')
  <title>Entrar — Pitaquinho</title>
  <meta name="description" content="Entre na sua conta Pitaquinho para acessar seus bolões, palpites e rankings.">
@endsection

@section('content')
  <div class="auth-card__head">
    <span class="auth-eyebrow"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Acesso</span>
    <h1>Entrar na sua conta</h1>
    <p>Acesse seus bolões, palpites e rankings em um só lugar.</p>
  </div>

  <x-auth-session-status :status="session('status')" />

  <form method="POST" action="{{ route('login') }}" class="auth-form">
    @csrf
    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="auth-honeypot" aria-hidden="true">

    <div class="form-group">
      <x-input-label for="email" :value="__('E-mail')" />
      <div class="input-wrap">
        <i class="fa-solid fa-envelope input-wrap__icon" aria-hidden="true"></i>
        <x-text-input id="email" class="input--auth" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="voce@email.com" />
      </div>
      <x-input-error :messages="$errors->get('email')" />
    </div>

    <div class="form-group">
      <x-input-label for="password" :value="__('Senha')" />
      <x-password-input id="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
      <x-input-error :messages="$errors->get('password')" />
    </div>

    <div class="auth-form-row">
      <label class="form-checkbox" for="remember_me">
        <input id="remember_me" type="checkbox" name="remember">
        <span>Lembrar-me</span>
      </label>

      @if (Route::has('password.request'))
        <a class="auth-link" href="{{ route('password.request') }}">Esqueceu a senha?</a>
      @endif
    </div>

    <div class="auth-actions auth-actions--stack">
      <x-primary-button class="btn--block btn--lg">Entrar</x-primary-button>
    </div>
  </form>

  <p class="auth-switch">Não tem conta? <a href="{{ route('register') }}">Cadastre-se grátis</a></p>
@endsection

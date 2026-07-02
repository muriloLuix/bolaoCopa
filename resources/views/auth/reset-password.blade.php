@extends('layouts.auth')

@section('head')
  <title>Redefinir senha — Pitaquinho</title>
  <meta name="description" content="Escolha uma nova senha para sua conta Pitaquinho.">
@endsection

@section('content')
  <div class="auth-card__head">
    <span class="auth-eyebrow"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Segurança</span>
    <h1>Redefinir senha</h1>
    <p>Escolha uma nova senha segura para voltar a acessar sua conta.</p>
  </div>

  <form method="POST" action="{{ route('password.store') }}" class="auth-form">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="form-group">
      <x-input-label for="email" :value="__('E-mail')" />
      <div class="input-wrap">
        <i class="fa-solid fa-envelope input-wrap__icon" aria-hidden="true"></i>
        <x-text-input id="email" class="input--auth" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" placeholder="voce@email.com" />
      </div>
      <x-input-error :messages="$errors->get('email')" />
    </div>

    <div class="form-group">
      <x-input-label for="password" :value="__('Nova senha')" />
      <div class="input-wrap">
        <i class="fa-solid fa-lock input-wrap__icon" aria-hidden="true"></i>
        <x-text-input id="password" class="input--auth" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
      </div>
      <x-input-error :messages="$errors->get('password')" />
    </div>

    <div class="form-group">
      <x-input-label for="password_confirmation" :value="__('Confirmar nova senha')" />
      <div class="input-wrap">
        <i class="fa-solid fa-lock input-wrap__icon" aria-hidden="true"></i>
        <x-text-input id="password_confirmation" class="input--auth" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
      </div>
      <x-input-error :messages="$errors->get('password_confirmation')" />
    </div>

    <div class="auth-actions auth-actions--stack">
      <x-primary-button class="btn--block btn--lg">Redefinir senha</x-primary-button>
    </div>
  </form>

  <p class="auth-switch">Lembrou a senha? <a href="{{ route('login') }}">Voltar para entrar</a></p>
@endsection

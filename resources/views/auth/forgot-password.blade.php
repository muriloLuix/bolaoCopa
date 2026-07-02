@extends('layouts.auth')

@section('head')
  <title>Esqueci minha senha — Pitaquinho</title>
  <meta name="description" content="Recupere o acesso à sua conta Pitaquinho enviando um link de redefinição de senha para seu e-mail.">
@endsection

@section('content')
  <div class="auth-card__head">
    <span class="auth-eyebrow"><i class="fa-solid fa-key" aria-hidden="true"></i> Recuperação</span>
    <h1>Esqueceu a senha?</h1>
    <p>Sem problema. Informe seu e-mail e enviaremos um link para você escolher uma nova senha.</p>
  </div>

  <x-auth-session-status :status="session('status')" />

  <form method="POST" action="{{ route('password.email') }}" class="auth-form">
    @csrf

    <div class="form-group">
      <x-input-label for="email" :value="__('E-mail')" />
      <div class="input-wrap">
        <i class="fa-solid fa-envelope input-wrap__icon" aria-hidden="true"></i>
        <x-text-input id="email" class="input--auth" type="email" name="email" :value="old('email')" required autofocus placeholder="voce@email.com" />
      </div>
      <x-input-error :messages="$errors->get('email')" />
    </div>

    <div class="auth-actions auth-actions--stack">
      <x-primary-button class="btn--block btn--lg">Enviar link de redefinição</x-primary-button>
    </div>
  </form>

  <p class="auth-switch">Lembrou a senha? <a href="{{ route('login') }}">Voltar para entrar</a></p>
@endsection

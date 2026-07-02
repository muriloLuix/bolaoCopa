@extends('layouts.auth')

@section('head')
  <title>Criar conta — Pitaquinho</title>
  <meta name="description" content="Crie sua conta gratuita no Pitaquinho e comece a criar ou participar de bolões de futebol.">
@endsection

@section('content')
  @php
    $wizardStep = 1;
    if ($errors->has('email')) {
        $wizardStep = 2;
    }
    if ($errors->has('password') || $errors->has('password_confirmation')) {
        $wizardStep = 3;
    }
  @endphp

  <div class="auth-card__head">
    <span class="auth-eyebrow"><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Cadastro</span>
    <h1>Criar sua conta</h1>
    <p>Em poucos passos você já pode entrar nos bolões.</p>
  </div>

  <form
    method="POST"
    action="{{ route('register') }}"
    class="auth-form auth-form--wizard"
    id="register-wizard"
    data-initial-step="{{ $wizardStep }}"
  >
    @csrf
    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="auth-honeypot" aria-hidden="true">

    <div class="auth-wizard-progress-wrap" aria-hidden="true">
      <div class="auth-wizard-progress" data-wizard-progress style="--wizard-progress: 0%"></div>
    </div>

    <ol class="auth-wizard-steps" aria-label="Progresso do cadastro">
      <li class="auth-wizard-steps__item" data-step-indicator="1">
        <span class="auth-wizard-steps__num">1</span>
        <span class="auth-wizard-steps__label">Nome</span>
      </li>
      <li class="auth-wizard-steps__item" data-step-indicator="2">
        <span class="auth-wizard-steps__num">2</span>
        <span class="auth-wizard-steps__label">E-mail</span>
      </li>
      <li class="auth-wizard-steps__item" data-step-indicator="3">
        <span class="auth-wizard-steps__num">3</span>
        <span class="auth-wizard-steps__label">Senha</span>
      </li>
    </ol>

    <div class="auth-wizard-panels">
      <section class="auth-wizard-panel" data-wizard-step="1" @if($wizardStep !== 1) hidden @endif>
        <div class="auth-wizard-panel__head">
          <h2>Passo 1 — Seu nome</h2>
          <p>Como seus amigos vão te ver nos bolões?</p>
        </div>
        <div class="form-group">
          <x-input-label for="name" :value="__('Nome')" />
          <div class="input-wrap">
            <i class="fa-solid fa-user input-wrap__icon" aria-hidden="true"></i>
            <x-text-input id="name" class="input--auth" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Seu nome" minlength="2" />
          </div>
          <x-input-error :messages="$errors->get('name')" />
        </div>
      </section>

      <section class="auth-wizard-panel" data-wizard-step="2" @if($wizardStep !== 2) hidden @endif>
        <div class="auth-wizard-panel__head">
          <h2>Passo 2 — Seu e-mail</h2>
          <p>Usaremos para login e avisos importantes.</p>
        </div>
        <div class="form-group">
          <x-input-label for="email" :value="__('E-mail')" />
          <div class="input-wrap">
            <i class="fa-solid fa-envelope input-wrap__icon" aria-hidden="true"></i>
            <x-text-input id="email" class="input--auth" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="voce@email.com" />
          </div>
          <x-input-error :messages="$errors->get('email')" />
        </div>
      </section>

      <section class="auth-wizard-panel" data-wizard-step="3" @if($wizardStep !== 3) hidden @endif>
        <div class="auth-wizard-panel__head">
          <h2>Passo 3 — Sua senha</h2>
          <p>Escolha uma senha segura para proteger sua conta.</p>
        </div>
        <div class="form-group">
          <x-input-label for="password" :value="__('Senha')" />
          <x-password-input id="password" name="password" required autocomplete="new-password" placeholder="••••••••" data-password-rules-input />
          <ul class="password-rules" data-password-rules aria-live="polite">
            <li class="password-rules__item" data-rule="length">
              <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
              <span>Mínimo de 6 caracteres</span>
            </li>
            <li class="password-rules__item" data-rule="upper">
              <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
              <span>Uma letra maiúscula</span>
            </li>
            <li class="password-rules__item" data-rule="lower">
              <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
              <span>Uma letra minúscula</span>
            </li>
            <li class="password-rules__item" data-rule="special">
              <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
              <span>Um caractere especial</span>
            </li>
          </ul>
          <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="form-group">
          <x-input-label for="password_confirmation" :value="__('Confirmar senha')" />
          <x-password-input id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" data-password-confirm />
          <p class="password-match-hint" data-password-match hidden aria-live="polite">
            <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
            <span>As senhas não coincidem</span>
          </p>
          <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>
      </section>
    </div>

    <div class="auth-wizard-actions">
      <button type="button" class="btn btn--ghost btn--block btn--sm" data-wizard-back hidden>
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Voltar
      </button>
      <button type="button" class="btn btn--primary btn--block btn--lg" data-wizard-next>
        Continuar <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
      </button>
      <x-primary-button class="btn--block btn--lg" data-wizard-submit hidden>
        Criar conta
      </x-primary-button>
    </div>
  </form>

  <p class="auth-switch">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
@endsection

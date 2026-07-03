@extends('layouts.auth')

@section('head')
  <title>Entrar — {{ $bolao->bol_nome }}</title>
  <meta name="description" content="Entre no {{ $bolao->bol_nome }} informando seu nome — sem precisar criar conta.">
@endsection

@section('content')
  <div class="auth-card__head">
    <span class="auth-eyebrow"><i class="fa-solid fa-ticket" aria-hidden="true"></i> Convite</span>
    <h1>{{ $bolao->bol_nome }}</h1>
    <p>Informe seu nome para entrar no bolão. Se você já participa, usamos o mesmo cadastro — não criamos duplicata.</p>
  </div>

  <form method="POST" action="{{ route('bolao.entrar', $bolao->bol_slug) }}" class="auth-form">
    @csrf

    <div class="form-group">
      <x-input-label for="nome" value="Seu nome no bolão" />
      <div class="input-wrap">
        <i class="fa-solid fa-user input-wrap__icon" aria-hidden="true"></i>
        <input
          id="nome"
          name="nome"
          type="text"
          class="input input--auth"
          value="{{ old('nome') }}"
          required
          autofocus
          maxlength="80"
          placeholder="Ex.: Maria"
          autocomplete="nickname"
        >
      </div>
      <x-input-error :messages="$errors->get('nome')" />
    </div>

    <div class="auth-actions auth-actions--stack">
      <button type="submit" class="btn btn--primary btn--block btn--lg">
        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Entrar no bolão
      </button>
    </div>
  </form>

  <p class="auth-switch">
    @auth
      @if ($bolao->usuarioPodeGerir(auth()->user()))
        Você é o organizador.
        <a href="{{ route('bolao.show', $bolao->bol_slug) }}">Abrir bolão</a>
        ou
        <a href="{{ $bolao->urlEditar() }}">gerenciar configurações</a>.
      @else
        Tem conta? <a href="{{ route('dashboard') }}">Ir ao painel</a>
      @endif
    @else
      Tem conta? <a href="{{ route('login') }}">Fazer login</a>
    @endauth
  </p>
@endsection

@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Verifique seu e-mail — Pitaquinho</title>
  <meta name="description" content="Verifique seu endereço de e-mail para concluir seu cadastro no Pitaquinho.">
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
        <h1>Verifique seu e-mail</h1>
        <p>Obrigado por se cadastrar! Antes de começar, confirme seu endereço de e-mail clicando no link que acabamos de enviar. Se você não recebeu o e-mail, teremos prazer em enviar outro.</p>
      </div>

      @if (session('status') == 'verification-link-sent')
        <div class="form-status">
          Um novo link de verificação foi enviado para o e-mail informado no cadastro.
        </div>
      @endif

      <div class="auth-actions">
        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <x-primary-button>Reenviar e-mail de verificação</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="auth-link">Sair</button>
        </form>
      </div>
    </div>
  </main>
@endsection

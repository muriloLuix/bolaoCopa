@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Painel — Pitaquinho</title>
  <meta name="description" content="Seu painel Pitaquinho: bolões, palpites e rankings.">
  <link rel="icon" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/svgs/solid/futbol.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  @include('partials.auth-flash-script')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <x-vite-assets :assets="['resources/css/app-landing.css', 'resources/js/entry-landing.js']" />
@endsection

@section('body')
  <a class="skip-link" href="#main">Pular para o conteúdo</a>

  @include('partials.site-header')

  <main id="main" class="dashboard-page">
    <div class="container dashboard-page__inner">
      <header class="dashboard-hero">
        <span class="eyebrow"><i class="fa-solid fa-gauge-high"></i> Painel</span>
        <h1>Olá, {{ auth()->user()->name }}!</h1>
        <p>Bem-vindo ao seu espaço no Pitaquinho. Daqui você acessa bolões e acompanha tudo em um só lugar.</p>
      </header>

      <div class="dashboard-grid">
        <article class="card card--hover dashboard-card">
          <span class="dashboard-card__icon" style="--dash-color: var(--green-500)"><i class="fa-solid fa-earth-americas"></i></span>
          <h2>Bolão Copa 2026</h2>
          <p>O bolão que já está rolando — palpites, ranking e chaveamento ao vivo.</p>
          <a href="{{ route('bolao') }}" class="btn btn--primary btn--sm">Acessar bolão <i class="fa-solid fa-arrow-right"></i></a>
        </article>

        <article class="card card--hover dashboard-card">
          <span class="dashboard-card__icon" style="--dash-color: var(--gold-500)"><i class="fa-solid fa-trophy"></i></span>
          <h2>Criar bolão</h2>
          <p>Organize um novo bolão e convide seus amigos.</p>
          <a href="{{ url('/criar-bolao') }}" class="btn btn--secondary btn--sm">Em breve</a>
        </article>

        @if (auth()->user()->participante)
          <article class="card card--hover dashboard-card">
            <span class="dashboard-card__icon" style="--dash-color: var(--green-700)"><i class="fa-solid fa-user-check"></i></span>
            <h2>Seu perfil no bolão</h2>
            <p>Você está vinculado como participante <strong>{{ auth()->user()->participante->par_nome }}</strong>.</p>
          </article>
        @else
          <article class="card card--hover dashboard-card">
            <span class="dashboard-card__icon" style="--dash-color: var(--text-muted)"><i class="fa-solid fa-user"></i></span>
            <h2>Participante do bolão</h2>
            <p>Sua conta ainda não está vinculada a um participante do bolão da empresa.</p>
          </article>
        @endif
      </div>
    </div>
  </main>
@endsection

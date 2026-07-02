@extends('layouts.app')

@section('head')
  <meta name="theme-color" content="#073b2f">
  <title>Meu perfil — Pitaquinho</title>
  <meta name="description" content="Atualize suas informações de perfil, sua senha ou exclua sua conta Pitaquinho.">
  <link rel="icon" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/svgs/solid/futbol.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
  @vite(['resources/css/app-auth.css', 'resources/js/app.js'])
@endsection

@section('body')
  <a class="skip-link" href="#main">Pular para o conteúdo</a>

  @include('partials.auth-header')

  <main id="main" class="profile-shell">
    <div class="container container--narrow">
      <div class="section-head" style="margin-bottom: var(--space-6);">
        <span class="eyebrow"><i class="fa-solid fa-user"></i> Minha conta</span>
        <h1>Meu perfil</h1>
        <p>Atualize suas informações, sua senha ou exclua sua conta.</p>
      </div>

      <div class="card profile-card">
        @include('profile.partials.update-profile-information-form')
      </div>

      <div class="card profile-card">
        @include('profile.partials.update-password-form')
      </div>

      <div class="card profile-card">
        @include('profile.partials.delete-user-form')
      </div>
    </div>
  </main>
@endsection

@extends('layouts.app')

@section('head')
   <meta name="theme-color" content="#073b2f">
   <title>Bolão Copa 2026 — Pitaquinho</title>
   @include('partials.favicon')
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
   <x-vite-assets assets="resources/css/app-bolao.css" />
@endsection

@section('body')
   <div class="app-shell">
      <aside id="sidebar" class="sidebar" aria-label="Competições"></aside>

      <div class="app-main">
         <header class="header" id="site-header">
            <div class="header-shell">
               <div class="header-inner">
                  <div class="header-lead">
                     <p class="header-eyebrow"><span class="header-eyebrow-dot" aria-hidden="true"></span> Copa do Mundo 2026</p>
                     <h1 class="header-title">Bolão Copa 2026</h1>
                  </div>
                  <dl class="header-stats">
                     <div class="header-stat">
                        <dt><i class="fa-solid fa-bullseye" aria-hidden="true"></i> Pontuação</dt>
                        <dd>3 pts exato · 1 pt vencedor</dd>
                     </div>
                     <div class="header-stat header-stat--gold">
                        <dt><i class="fa-solid fa-trophy" aria-hidden="true"></i> Prêmio</dt>
                        <dd><strong>R$ 120</strong></dd>
                     </div>
                     <div class="header-stat">
                        <dt><i class="fa-solid fa-users" aria-hidden="true"></i> Participantes</dt>
                        <dd>8 jogadores</dd>
                     </div>
                  </dl>
               </div>
            </div>
         </header>

         <div id="competition-views">
            <div id="view-wc" class="competition-view">
               <main class="main">
                  <nav class="tabs tabs--top" role="tablist" aria-label="Navegação principal">
                     <button class="tab active" data-tab="A" role="tab" aria-selected="true">Chave A</button>
                     <button class="tab" data-tab="B" role="tab" aria-selected="false">Chave B</button>
                     <button class="tab" data-tab="ranking" role="tab" aria-selected="false">Ranking</button>
                     <button class="tab" data-tab="eliminados" role="tab" aria-selected="false">Eliminados</button>
                     <button class="tab" data-tab="chaveamento" role="tab" aria-selected="false">Chave</button>
                  </nav>

                  <section id="panel-A" class="panel active" role="tabpanel"></section>
                  <section id="panel-B" class="panel" role="tabpanel"></section>
                  <section id="panel-ranking" class="panel" role="tabpanel"></section>
                  <section id="panel-eliminados" class="panel" role="tabpanel"></section>
                  <section id="panel-chaveamento" class="panel" role="tabpanel"></section>
               </main>

               <nav class="tabs tabs--bottom" role="tablist" aria-label="Navegação inferior" hidden>
                  <button class="tab active" data-tab="A" role="tab" aria-selected="true" aria-label="Chave A">
                     <span class="tab-icon" aria-hidden="true">A</span>
                     <span class="tab-label">Chave A</span>
                  </button>
                  <button class="tab" data-tab="B" role="tab" aria-selected="false" aria-label="Chave B">
                     <span class="tab-icon" aria-hidden="true">B</span>
                     <span class="tab-label">Chave B</span>
                  </button>
                  <button class="tab" data-tab="ranking" role="tab" aria-selected="false" aria-label="Ranking">
                     <span class="tab-icon" aria-hidden="true"><i class="fa-solid fa-trophy"></i></span>
                     <span class="tab-label">Ranking</span>
                  </button>
                  <button class="tab" data-tab="eliminados" role="tab" aria-selected="false" aria-label="Eliminados">
                     <span class="tab-icon" aria-hidden="true"><i class="fa-solid fa-ban"></i></span>
                     <span class="tab-label">Fora</span>
                  </button>
                  <button class="tab" data-tab="chaveamento" role="tab" aria-selected="false" aria-label="Chaveamento">
                     <span class="tab-icon" aria-hidden="true"><i class="fa-solid fa-sitemap"></i></span>
                     <span class="tab-label">Chave</span>
                  </button>
               </nav>
            </div>
         </div>
      </div>
   </div>

   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <script src="https://cdn.jsdelivr.net/npm/animejs@3.2.2/lib/anime.min.js"></script>
   <script src="{{ route('bolao.data') }}"></script>
   <x-vite-assets assets="resources/js/entry-bolao.js" />
@endsection

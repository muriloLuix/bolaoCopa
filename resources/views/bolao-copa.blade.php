@extends('layouts.app')

@section('head')
   <meta name="theme-color" content="#047857">
   <title>Bolão Copa 2026</title>
   <link rel="icon" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/svgs/solid/futbol.svg" type="image/svg+xml">
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
   <x-vite-assets assets="resources/css/app-bolao.css" />
@endsection

@section('body')
   <div class="app-shell">
      <div id="sidebar-overlay" class="sidebar-overlay"></div>

      <aside id="sidebar" class="sidebar" aria-label="Competições"></aside>

      <div class="app-main">
         <header class="header" id="site-header">
            <div class="header-toolbar">
               <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Abrir menu de competições" aria-expanded="false" aria-controls="sidebar">
                  <i class="fa-solid fa-bars" aria-hidden="true"></i>
               </button>
            </div>
            @include('partials.top-alerts')
            <div class="header-inner">
               <h1 class="header-title">Bolão Copa 2026</h1>
               <div class="header-meta">
                  <span class="header-chip header-chip--rule"><i class="fa-solid fa-bullseye" aria-hidden="true"></i> 3 pts exato &middot; 1 pt vencedor</span>
                  <span class="header-chip header-chip--prize"><i class="fa-solid fa-trophy" aria-hidden="true"></i> Prêmio <strong>R$ 120</strong></span>
                  <span class="header-chip"><i class="fa-solid fa-users" aria-hidden="true"></i> 8 jogadores</span>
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

   {{-- Ordem preservada do bolao-copa.html: SweetAlert2 e anime.js via CDN (clássicos),
        depois os dados do bolão (agora servidos do banco em vez de data.js estático),
        e por fim o bundle Vite com alerts/competitions/api/competitions-ui/script. --}}
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <script src="https://cdn.jsdelivr.net/npm/animejs@3.2.2/lib/anime.min.js"></script>
   <script src="{{ route('bolao.data') }}"></script>
   <x-vite-assets assets="resources/js/entry-bolao.js" />
@endsection

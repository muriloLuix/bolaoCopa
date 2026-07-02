<?php

use App\Http\Controllers\BolaoController;
use App\Http\Controllers\BolaoSyncController;
use App\Http\Controllers\FootballdataController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
 | Rotas do Bolão (migração sem redesign). O site tem hoje duas páginas Blade:
 |  - a landing "Pitaquinho" (index)
 |  - o app do "Bolão Copa 2026" (bolao-copa)
 |
 | URLs canônicas são LIMPAS (sem .html) e servidas por Blade. Os caminhos ".html"
 | legados apenas redirecionam (301) para as novas rotas, evitando quebrar links/bookmarks
 | antigos — nada é mais servido em ".html".
 |
 | TODO: páginas ainda não migradas (/criar-bolao, /pool) não têm rota de propósito
 | — só serão criadas quando existirem de fato (nada de página fake).
 | Auth (login/registro/logout/recuperação de senha) via Laravel Breeze — ver routes/auth.php.
 | Integração de dados esportivos: Footballdata.io (proxy /api/footballdata, chave no servidor).
 */

// Landing (Pitaquinho).
Route::view('/', 'index')->name('home');

// App do Bolão Copa 2026. Rota pública — NÃO proteger com auth (decisão do usuário).
Route::view('/bolao-copa', 'bolao-copa')->name('bolao');

// Dados do bolão servidos do banco (substitui o data.js estático).
Route::get('/js/bolao-data.js', [BolaoController::class, 'data'])->name('bolao.data');

// Placares do bolão (formato legado). Dados vêm do banco, sincronizado com Footballdata.io.
Route::get('/resultados.json', [BolaoController::class, 'resultados'])->name('bolao.resultados');

// Sync manual de placares (protegido por token no .env). Ex.: /atualizar-api?token=SEU_SEGREDO
Route::get('/atualizar-api', BolaoSyncController::class)->name('bolao.sync.manual');

// Proxy da Footballdata.io (chave Bearer fica no servidor).
Route::get('/api/footballdata/{path?}', FootballdataController::class)
    ->where('path', '.*')
    ->name('api.footballdata');

// Redirecionamentos das URLs .html legadas para as rotas limpas (compatibilidade).
Route::redirect('/index.html', '/', 301);
Route::redirect('/bolao-copa.html', '/bolao-copa', 301);

// Pós-login/registro os usuários caem no app do bolão (não há tela "Dashboard" própria).
// Sem middleware `verified`: verificação de e-mail obrigatória não está habilitada (TODO fase futura).
Route::get('/dashboard', fn () => redirect()->route('bolao'))
    ->middleware(['auth'])
    ->name('dashboard');

// TODO (fase futura): ligar palpites/ranking ao user_id autenticado.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

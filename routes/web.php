<?php

use App\Http\Controllers\BolaoController;
use App\Http\Controllers\BolaoManageController;
use App\Http\Controllers\BolaoPlayController;
use App\Http\Controllers\BolaoSyncController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FootballdataController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');

// Bolão por slug: /bolao-copa, /bolao-actuary, etc.
Route::get('/bolao-{slug}', [BolaoPlayController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('bolao.show');

Route::post('/bolao-{slug}/entrar', [BolaoPlayController::class, 'entrar'])
    ->where('slug', '[a-z0-9-]+')
    ->name('bolao.entrar');

Route::get('/bolao-{slug}/palpites', [BolaoPlayController::class, 'palpitesConvidado'])
    ->where('slug', '[a-z0-9-]+')
    ->name('bolao.palpites-convidado');

Route::post('/bolao-{slug}/palpites', [BolaoPlayController::class, 'confirmarPalpitesConvidado'])
    ->where('slug', '[a-z0-9-]+')
    ->name('bolao.palpites-convidado.store');

Route::get('/bolao-{slug}/data.js', [BolaoController::class, 'data'])
    ->where('slug', '[a-z0-9-]+')
    ->name('bolao.data');

Route::get('/bolao-{slug}/resultados.json', [BolaoController::class, 'resultados'])
    ->where('slug', '[a-z0-9-]+')
    ->name('bolao.resultados');

Route::get('/js/bolao-data.js', fn () => redirect()->route('bolao.data', 'copa', 301))->name('bolao.data.legacy');
Route::get('/resultados.json', fn () => redirect()->route('bolao.resultados', 'copa', 301))->name('bolao.resultados.legacy');

Route::get('/atualizar-api', BolaoSyncController::class)->name('bolao.sync.manual');

Route::get('/api/footballdata/{path?}', FootballdataController::class)
    ->where('path', '.*')
    ->name('api.footballdata');

Route::redirect('/index.html', '/', 301);
Route::redirect('/bolao-copa.html', '/bolao-copa', 301);

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/boloes/{slug}/editar', [BolaoManageController::class, 'edit'])
        ->where('slug', '[a-z0-9-]+')
        ->name('bolao.manage.edit');
    Route::patch('/dashboard/boloes/{slug}', [BolaoManageController::class, 'update'])
        ->where('slug', '[a-z0-9-]+')
        ->name('bolao.manage.update');
    Route::patch('/dashboard/boloes/{slug}/jogos/{jogo}/pen-vencedor', [BolaoManageController::class, 'definirVencedorPenaltis'])
        ->where('slug', '[a-z0-9-]+')
        ->where('jogo', '[0-9]+')
        ->name('bolao.manage.jogos.pen-vencedor');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

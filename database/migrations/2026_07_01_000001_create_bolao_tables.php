<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 | Tabelas do Bolão da Copa 2026.
 |
 | Espelham os dados que antes ficavam hardcoded em data.js (participantes,
 | seleções, jogos e palpites) e em resultados.json (placares reais), tornando-os
 | dinâmicos e persistidos — SEM alterar o formato consumido pelo front nem a
 | lógica de pontuação. Usuários (auth) e participantes do bolão são entidades
 | distintas; o vínculo opcional é participantes.par_user_id → users.id.
 |
 | Convenção de nomes: toda coluna começa com o prefixo da tabela (par_, sel_,
 | jog_, pal_, res_), inclusive id/timestamps, para facilitar identificação.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Participantes do bolão (a "ordem" preserva a sequência de data.js).
        // par_user_id é opcional: nem todo participante tem conta; nem todo usuário é participante.
        Schema::create('participantes', function (Blueprint $table) {
            $table->id('par_id');
            $table->foreignId('par_user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('par_nome')->unique();
            $table->unsignedTinyInteger('par_ordem');
            $table->timestamp('par_created_at')->nullable();
            $table->timestamp('par_updated_at')->nullable();
        });

        // Seleções de cada chave (equivale ao array `times` de data.js).
        Schema::create('selecoes', function (Blueprint $table) {
            $table->id('sel_id');
            $table->char('sel_chave', 1);            // 'A' ou 'B'
            $table->string('sel_nome');
            $table->string('sel_bandeira');          // código de bandeira (ex.: 'br', 'gb-eng')
            $table->unsignedTinyInteger('sel_ordem');
            $table->timestamp('sel_created_at')->nullable();
            $table->timestamp('sel_updated_at')->nullable();
        });

        // Jogos do mata-mata. O placar real fica direto na linha do jogo.
        Schema::create('jogos', function (Blueprint $table) {
            $table->id('jog_id');
            $table->char('jog_chave', 1);                       // 'A' ou 'B'
            $table->string('jog_fase');                          // avos16 | oitavas | quartas | semifinais
            $table->unsignedTinyInteger('jog_ordem');            // índice do jogo dentro da fase
            $table->string('jog_time_casa')->nullable();
            $table->string('jog_time_fora')->nullable();
            $table->string('jog_data')->nullable();              // 'YYYY-MM-DD' (mesmo formato de data.js)
            $table->string('jog_horario')->nullable();           // ex.: '16h', '17h30', '00h'
            $table->unsignedTinyInteger('jog_resultado_casa')->nullable();
            $table->unsignedTinyInteger('jog_resultado_fora')->nullable();
            $table->string('jog_resultado_vencedor')->nullable(); // desempate por pênaltis (nome do time)
            $table->timestamp('jog_created_at')->nullable();
            $table->timestamp('jog_updated_at')->nullable();
            $table->unique(['jog_chave', 'jog_fase', 'jog_ordem']);
        });

        // Palpites por (jogo, participante). Equivale ao objeto `palpites` de cada jogo.
        Schema::create('palpites', function (Blueprint $table) {
            $table->id('pal_id');
            $table->foreignId('pal_jogo_id')->constrained('jogos', 'jog_id')->cascadeOnDelete();
            $table->foreignId('pal_participante_id')->constrained('participantes', 'par_id')->cascadeOnDelete();
            $table->unsignedTinyInteger('pal_casa')->nullable();
            $table->unsignedTinyInteger('pal_fora')->nullable();
            $table->timestamp('pal_created_at')->nullable();
            $table->timestamp('pal_updated_at')->nullable();
            $table->unique(['pal_jogo_id', 'pal_participante_id']);
        });

        // Placares de Final e 3º lugar (não ligados a uma chave). Preparado para o
        // fluxo de edição de resultados; hoje ainda sem placar (como resultados.json).
        Schema::create('resultados_especiais', function (Blueprint $table) {
            $table->id('res_id');
            $table->string('res_tipo')->unique();   // 'final' | 'terceiro-lugar'
            $table->unsignedTinyInteger('res_casa')->nullable();
            $table->unsignedTinyInteger('res_fora')->nullable();
            $table->string('res_vencedor')->nullable();
            $table->timestamp('res_created_at')->nullable();
            $table->timestamp('res_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultados_especiais');
        Schema::dropIfExists('palpites');
        Schema::dropIfExists('jogos');
        Schema::dropIfExists('selecoes');
        Schema::dropIfExists('participantes');
    }
};

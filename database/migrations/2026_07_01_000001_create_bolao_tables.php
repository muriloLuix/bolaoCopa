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
 | lógica de pontuação. Não há tabela de usuários/auth (fora de escopo).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Participantes do bolão (a "ordem" preserva a sequência de data.js).
        Schema::create('participantes', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->unique();
            $table->unsignedTinyInteger('ordem');
            $table->timestamps();
        });

        // Seleções de cada chave (equivale ao array `times` de data.js).
        Schema::create('selecoes', function (Blueprint $table) {
            $table->id();
            $table->char('chave', 1);            // 'A' ou 'B'
            $table->string('nome');
            $table->string('bandeira');          // código de bandeira (ex.: 'br', 'gb-eng')
            $table->unsignedTinyInteger('ordem');
            $table->timestamps();
        });

        // Jogos do mata-mata. O placar real fica direto na linha do jogo.
        Schema::create('jogos', function (Blueprint $table) {
            $table->id();
            $table->char('chave', 1);                       // 'A' ou 'B'
            $table->string('fase');                          // avos16 | oitavas | quartas | semifinais
            $table->unsignedTinyInteger('ordem');            // índice do jogo dentro da fase
            $table->string('time_casa')->nullable();
            $table->string('time_fora')->nullable();
            $table->string('data')->nullable();              // 'YYYY-MM-DD' (mesmo formato de data.js)
            $table->string('horario')->nullable();           // ex.: '16h', '17h30', '00h'
            $table->unsignedTinyInteger('resultado_casa')->nullable();
            $table->unsignedTinyInteger('resultado_fora')->nullable();
            $table->string('resultado_vencedor')->nullable(); // desempate por pênaltis (nome do time)
            $table->timestamps();
            $table->unique(['chave', 'fase', 'ordem']);
        });

        // Palpites por (jogo, participante). Equivale ao objeto `palpites` de cada jogo.
        Schema::create('palpites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jogo_id')->constrained('jogos')->cascadeOnDelete();
            $table->foreignId('participante_id')->constrained('participantes')->cascadeOnDelete();
            $table->unsignedTinyInteger('casa')->nullable();
            $table->unsignedTinyInteger('fora')->nullable();
            $table->timestamps();
            $table->unique(['jogo_id', 'participante_id']);
        });

        // Placares de Final e 3º lugar (não ligados a uma chave). Preparado para o
        // fluxo de edição de resultados; hoje ainda sem placar (como resultados.json).
        Schema::create('resultados_especiais', function (Blueprint $table) {
            $table->id();
            $table->string('tipo')->unique();   // 'final' | 'terceiro-lugar'
            $table->unsignedTinyInteger('casa')->nullable();
            $table->unsignedTinyInteger('fora')->nullable();
            $table->string('vencedor')->nullable();
            $table->timestamps();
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

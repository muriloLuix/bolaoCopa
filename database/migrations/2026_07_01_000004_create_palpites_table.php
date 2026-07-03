<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('palpites');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jogos', function (Blueprint $table) {
            $table->id('jog_id');
            $table->foreignId('jog_bol_id')->constrained('boloes', 'bol_id')->cascadeOnDelete();
            $table->char('jog_chave', 1);
            $table->string('jog_fase');
            $table->unsignedTinyInteger('jog_ordem');
            $table->string('jog_time_casa')->nullable();
            $table->string('jog_time_fora')->nullable();
            $table->string('jog_data')->nullable();
            $table->string('jog_horario')->nullable();
            $table->unsignedTinyInteger('jog_resultado_casa')->nullable();
            $table->unsignedTinyInteger('jog_resultado_fora')->nullable();
            $table->string('jog_resultado_vencedor')->nullable();
            $table->timestamp('jog_created_at')->nullable();
            $table->timestamp('jog_updated_at')->nullable();
            $table->unique(['jog_bol_id', 'jog_chave', 'jog_fase', 'jog_ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jogos');
    }
};

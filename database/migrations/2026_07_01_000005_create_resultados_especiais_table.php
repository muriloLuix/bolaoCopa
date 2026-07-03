<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultados_especiais', function (Blueprint $table) {
            $table->id('res_id');
            $table->foreignId('res_bol_id')->constrained('boloes', 'bol_id')->cascadeOnDelete();
            $table->string('res_tipo');
            $table->unsignedTinyInteger('res_casa')->nullable();
            $table->unsignedTinyInteger('res_fora')->nullable();
            $table->string('res_vencedor')->nullable();
            $table->timestamp('res_created_at')->nullable();
            $table->timestamp('res_updated_at')->nullable();
            $table->unique(['res_bol_id', 'res_tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultados_especiais');
    }
};

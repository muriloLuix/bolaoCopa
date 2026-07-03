<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('selecoes', function (Blueprint $table) {
            $table->id('sel_id');
            $table->foreignId('sel_bol_id')->constrained('boloes', 'bol_id')->cascadeOnDelete();
            $table->char('sel_chave', 1);
            $table->string('sel_nome');
            $table->string('sel_bandeira');
            $table->unsignedTinyInteger('sel_ordem');
            $table->timestamp('sel_created_at')->nullable();
            $table->timestamp('sel_updated_at')->nullable();
            $table->unique(['sel_bol_id', 'sel_chave', 'sel_ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('selecoes');
    }
};

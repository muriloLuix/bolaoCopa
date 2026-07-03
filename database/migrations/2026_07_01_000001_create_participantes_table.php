<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participantes', function (Blueprint $table) {
            $table->id('par_id');
            $table->foreignId('par_bol_id')->constrained('boloes', 'bol_id')->cascadeOnDelete();
            $table->foreignId('par_usu_id')->nullable()->constrained('usuarios', 'usu_id')->nullOnDelete();
            $table->string('par_nome');
            $table->unsignedTinyInteger('par_ordem')->default(0);
            $table->boolean('par_convidado')->default(false);
            $table->timestamp('par_created_at')->nullable();
            $table->timestamp('par_updated_at')->nullable();

            $table->unique(['par_bol_id', 'par_nome']);
            $table->unique(['par_bol_id', 'par_usu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participantes');
    }
};

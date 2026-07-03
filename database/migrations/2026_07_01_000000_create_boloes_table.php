<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 | Instância de bolão (pool). Cada bolão tem slug único na URL /bolao-{slug}.
 | Convenção: prefixo bol_ em todas as colunas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boloes', function (Blueprint $table) {
            $table->id('bol_id');
            $table->string('bol_slug', 64)->unique();
            $table->string('bol_nome');
            $table->text('bol_descricao')->nullable();
            $table->foreignId('bol_criador_id')->nullable()->constrained('usuarios', 'usu_id')->nullOnDelete();
            $table->string('bol_competicao', 32)->default('wc2026');
            $table->string('bol_premio', 64)->nullable();
            $table->unsignedTinyInteger('bol_pts_exato')->default(3);
            $table->unsignedTinyInteger('bol_pts_vencedor')->default(1);
            /**
             | empresa: visível no painel só para criador + bol_usuarios_permitidos;
             | link: qualquer pessoa com a URL pode entrar como convidado;
             | publico: listagem pública (futuro).
             */
            $table->string('bol_acesso', 16)->default('link');
            /** IDs de usuários que podem ver/gerir no dashboard (além do criador). */
            $table->json('bol_usuarios_permitidos')->nullable();
            /** Funcionalidades extras (sync manual, chaveamento, etc.). */
            $table->json('bol_config')->nullable();
            $table->boolean('bol_convidados_sem_conta')->default(true);
            $table->timestamp('bol_created_at')->nullable();
            $table->timestamp('bol_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boloes');
    }
};

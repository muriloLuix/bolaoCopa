<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 | Contas de autenticação (login, registro, perfil).
 | Convenção: prefixo usu_ em todas as colunas, inclusive PK e timestamps.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('usu_id');
            $table->string('usu_nome');
            $table->string('usu_email')->unique();
            $table->timestamp('usu_email_verificado_em')->nullable();
            $table->string('usu_senha');
            $table->string('usu_remember_token', 100)->nullable();
            $table->timestamp('usu_created_at')->nullable();
            $table->timestamp('usu_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;

/**
 | Migration legada — substituída pelas migrations separadas:
 |   2026_07_01_000000_create_boloes_table
 |   2026_07_01_000001_create_participantes_table
 |   2026_07_01_000002_create_selecoes_table
 |   …
 |
 | Mantida como no-op para ambientes que ainda tinham o arquivo antigo
 | (referenciava `users` / `par_user_id`). Não cria tabelas.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Intencionalmente vazio.
    }

    public function down(): void
    {
        // Intencionalmente vazio.
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 | Reserva o slot da migration padrão do Laravel (000000).
 |
 | Este projeto autentica em `usuarios` (000001), não em `users`.
 | Tabelas de infraestrutura ficam em 000002–000004 e em ensure_laravel_infra.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('users');
    }

    public function down(): void
    {
        // Nada a reverter — `users` não é usada pelo Pitaquinho.
    }
};

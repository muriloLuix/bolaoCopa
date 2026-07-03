<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 | Auditoria de logins (credential stuffing, viagem impossível, etc.).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('auth_login_events')) {
            return;
        }

        Schema::create('auth_login_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usu_id')->nullable()->constrained('usuarios', 'usu_id')->nullOnDelete();
            $table->string('email_attempted')->nullable();
            $table->string('ip_address', 45);
            $table->string('country_code', 2)->nullable();
            $table->string('user_agent_hash', 64);
            $table->boolean('success')->default(false);
            $table->string('failure_reason')->nullable();
            $table->boolean('suspicious')->default(false);
            $table->string('suspicious_reason')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['ip_address', 'created_at']);
            $table->index(['usu_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_login_events');
    }
};

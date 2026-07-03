<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 | Placar em dois modos: tempo regulamentar (90 min) e placar final (prorrogação/pênaltis).
 | O bolão escolhe qual usar via bol_config.placar_modo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jogos', function (Blueprint $table) {
            $table->unsignedTinyInteger('jog_rt_casa')->nullable()->after('jog_horario');
            $table->unsignedTinyInteger('jog_rt_fora')->nullable()->after('jog_rt_casa');
            $table->string('jog_rt_vencedor')->nullable()->after('jog_rt_fora');
            $table->unsignedTinyInteger('jog_final_casa')->nullable()->after('jog_rt_vencedor');
            $table->unsignedTinyInteger('jog_final_fora')->nullable()->after('jog_final_casa');
            $table->string('jog_final_vencedor')->nullable()->after('jog_final_fora');
        });

        // Dados legados: o que já estava em jog_resultado_* vira placar final até o próximo sync.
        DB::table('jogos')
            ->whereNotNull('jog_resultado_casa')
            ->whereNotNull('jog_resultado_fora')
            ->update([
                'jog_final_casa' => DB::raw('jog_resultado_casa'),
                'jog_final_fora' => DB::raw('jog_resultado_fora'),
                'jog_final_vencedor' => DB::raw('jog_resultado_vencedor'),
            ]);
    }

    public function down(): void
    {
        Schema::table('jogos', function (Blueprint $table) {
            $table->dropColumn([
                'jog_rt_casa',
                'jog_rt_fora',
                'jog_rt_vencedor',
                'jog_final_casa',
                'jog_final_fora',
                'jog_final_vencedor',
            ]);
        });
    }
};

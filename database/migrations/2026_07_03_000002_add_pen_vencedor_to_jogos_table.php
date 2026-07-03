<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
| Vencedor de pênaltis definido manualmente pelo admin do bolão, por jogo.
| Usado só quando a API não informa o resultado da disputa (fallback dinâmico,
| substitui o mapa fixo que existia em config/bolao.php).
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jogos', function (Blueprint $table) {
            $table->string('jog_pen_vencedor')->nullable()->after('jog_final_vencedor');
        });

        $this->corrigirVencedoresConhecidos();
    }

    public function down(): void
    {
        Schema::table('jogos', function (Blueprint $table) {
            $table->dropColumn('jog_pen_vencedor');
        });
    }

    /**
     * Repara os vencedores que o antigo config/bolao.php tinha invertidos, para
     * o chaveamento não continuar errado até o próximo sync com a API.
     */
    private function corrigirVencedoresConhecidos(): void
    {
        $pares = [
            ['Países Baixos', 'Marrocos', 'Marrocos'],
            ['Alemanha', 'Paraguai', 'Paraguai'],
        ];

        foreach ($pares as [$timeA, $timeB, $vencedor]) {
            $base = fn () => DB::table('jogos')->where(function ($q) use ($timeA, $timeB) {
                $q->where(function ($q2) use ($timeA, $timeB) {
                    $q2->where('jog_time_casa', $timeA)->where('jog_time_fora', $timeB);
                })->orWhere(function ($q2) use ($timeA, $timeB) {
                    $q2->where('jog_time_casa', $timeB)->where('jog_time_fora', $timeA);
                });
            });

            $base()->update(['jog_pen_vencedor' => $vencedor]);

            $base()->whereNotNull('jog_rt_casa')->whereColumn('jog_rt_casa', 'jog_rt_fora')
                ->update(['jog_rt_vencedor' => $vencedor]);

            $base()->whereNotNull('jog_final_casa')->whereColumn('jog_final_casa', 'jog_final_fora')
                ->update(['jog_final_vencedor' => $vencedor]);

            $base()->whereNotNull('jog_resultado_casa')->whereColumn('jog_resultado_casa', 'jog_resultado_fora')
                ->update(['jog_resultado_vencedor' => $vencedor]);
        }
    }
};

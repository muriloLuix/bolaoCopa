<?php

namespace App\Http\Controllers;

use App\Services\BolaoParticipanteService;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(BolaoParticipanteService $participantes): View
    {
        $usuario = auth()->user();
        $boloes = $participantes->boloesVisiveisNoPainel($usuario);
        $bolaoPrincipal = $boloes->first();

        $bolId = $bolaoPrincipal?->bol_id;

        return view('dashboard', [
            'boloes' => $boloes,
            'bolaoPrincipal' => $bolaoPrincipal,
            'stats' => [
                'participantes' => $bolId
                    ? DB::table('participantes')->where('par_bol_id', $bolId)->count()
                    : 0,
                'jogos_finalizados' => $bolId
                    ? DB::table('jogos')->where('jog_bol_id', $bolId)->whereNotNull('jog_resultado_casa')->count()
                    : 0,
                'jogos_total' => $bolId
                    ? DB::table('jogos')->where('jog_bol_id', $bolId)->whereNotNull('jog_time_casa')->count()
                    : 0,
                'premio' => $bolaoPrincipal?->bol_premio ?? '—',
            ],
            'participante' => $bolaoPrincipal
                ? $participantes->participanteAtual(request(), $bolaoPrincipal)
                : null,
        ]);
    }
}

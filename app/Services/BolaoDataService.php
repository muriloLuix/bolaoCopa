<?php

namespace App\Services;

use App\Models\Bolao;
use Illuminate\Support\Facades\DB;

/**
 | Monta os contratos legados (window.chaves / resultados.json) por bolão.
 */
class BolaoDataService
{
    private const FASES = ['avos16', 'oitavas', 'quartas', 'semifinais'];

    private const JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

    public function gerarScriptJs(Bolao $bolao): string
    {
        $participantes = DB::table('participantes')
            ->where('par_bol_id', $bolao->bol_id)
            ->orderBy('par_ordem')
            ->pluck('par_nome')
            ->all();

        $selecoes = DB::table('selecoes')->where('sel_bol_id', $bolao->bol_id)->orderBy('sel_ordem')->get();
        $jogos = DB::table('jogos')->where('jog_bol_id', $bolao->bol_id)->orderBy('jog_ordem')->get();

        $palpitesPorJogo = DB::table('palpites')
            ->join('participantes', 'participantes.par_id', '=', 'palpites.pal_participante_id')
            ->where('participantes.par_bol_id', $bolao->bol_id)
            ->select('palpites.pal_jogo_id', 'participantes.par_nome', 'palpites.pal_casa', 'palpites.pal_fora')
            ->get()
            ->groupBy('pal_jogo_id');

        $chaves = [];
        foreach (['A', 'B'] as $chaveId) {
            $times = $selecoes->where('sel_chave', $chaveId)->values()
                ->map(fn ($t) => ['nome' => $t->sel_nome, 'bandeira' => $t->sel_bandeira])
                ->all();

            $chave = ['times' => $times];

            foreach (self::FASES as $fase) {
                $lista = $jogos->where('jog_chave', $chaveId)->where('jog_fase', $fase)->sortBy('jog_ordem')->values();

                $chave[$fase] = $lista->map(function ($j) use ($participantes, $palpitesPorJogo) {
                    $byNome = ($palpitesPorJogo->get($j->jog_id) ?? collect())->keyBy('par_nome');

                    $palpites = [];
                    foreach ($participantes as $nome) {
                        $row = $byNome->get($nome);
                        $palpites[$nome] = [
                            'casa' => $row && $row->pal_casa !== null ? (int) $row->pal_casa : null,
                            'fora' => $row && $row->pal_fora !== null ? (int) $row->pal_fora : null,
                        ];
                    }

                    return [
                        'timeCasa' => $j->jog_time_casa,
                        'timeFora' => $j->jog_time_fora,
                        'data' => $j->jog_data,
                        'horario' => $j->jog_horario,
                        'palpites' => $palpites,
                    ];
                })->all();
            }

            $chaves[$chaveId] = $chave;
        }

        $config = [
            'slug' => $bolao->bol_slug,
            'nome' => $bolao->bol_nome,
            'premio' => $bolao->bol_premio,
            'ptsExato' => $bolao->bol_pts_exato,
            'ptsVencedor' => $bolao->bol_pts_vencedor,
            'placarModo' => $bolao->placarModo(),
            'dataUrl' => route('bolao.data', $bolao->bol_slug),
            'resultadosUrl' => route('bolao.resultados', $bolao->bol_slug),
        ];

        return 'window.BOLAO = '.json_encode($config, self::JSON_FLAGS).";\n"
            .'window.participantes = '.json_encode($participantes, self::JSON_FLAGS).";\n"
            .'window.chaves = '.json_encode($chaves, self::JSON_FLAGS).";\n";
    }

  /**
     * @return array<string, mixed>
     */
    public function montarResultados(Bolao $bolao): array
    {
        $jogos = DB::table('jogos')->where('jog_bol_id', $bolao->bol_id)->orderBy('jog_ordem')->get();

        $out = [];
        foreach (['A', 'B'] as $chaveId) {
            $chaveOut = [];
            foreach (self::FASES as $fase) {
                $lista = $jogos->where('jog_chave', $chaveId)->where('jog_fase', $fase)->sortBy('jog_ordem')->values();
                foreach ($lista as $index => $j) {
                    $key = ($j->jog_time_casa && $j->jog_time_fora) ? "{$j->jog_time_casa}-{$j->jog_time_fora}" : "{$fase}-{$index}";
                    $chaveOut[$key] = $this->placarParaBolao($j, $bolao);
                }
            }
            $out[$chaveId] = $chaveOut;
        }

        $especiais = DB::table('resultados_especiais')->where('res_bol_id', $bolao->bol_id)->get()->keyBy('res_tipo');
        foreach (['final' => 'final', 'terceiro-lugar' => 'terceiro-lugar'] as $chaveOutKey => $tipo) {
            $r = $especiais->get($tipo);
            $out[$chaveOutKey] = $r ? $this->placar($r->res_casa, $r->res_fora, $r->res_vencedor) : null;
        }

        return $out;
    }

    private function placarParaBolao(object $jogo, Bolao $bolao): ?array
    {
        if ($bolao->usaPlacarRegulamentar()) {
            $casa = $jogo->jog_rt_casa;
            $fora = $jogo->jog_rt_fora;
            $vencedor = $jogo->jog_rt_vencedor;
        } else {
            $casa = $jogo->jog_final_casa ?? $jogo->jog_resultado_casa;
            $fora = $jogo->jog_final_fora ?? $jogo->jog_resultado_fora;
            $vencedor = $jogo->jog_final_vencedor ?? $jogo->jog_resultado_vencedor;
        }

        return $this->placar($casa, $fora, $vencedor);
    }

    private function placar($casa, $fora, $vencedor): ?array
    {
        if ($casa === null || $fora === null) {
            return null;
        }

        $placar = ['casa' => (int) $casa, 'fora' => (int) $fora];
        if ($vencedor) {
            $placar['vencedor'] = $vencedor;
        }

        return $placar;
    }
}

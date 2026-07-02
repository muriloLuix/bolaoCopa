<?php

namespace App\Http\Controllers;

use App\Services\FootballdataService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 | Serve os dados do Bolão da Copa 2026 a partir do banco, preservando EXATAMENTE
 | os contratos que o front estático já consumia:
 |
 |  - data()       => substitui o antigo data.js. Devolve um <script> clássico que
 |                    define window.participantes e window.chaves com a MESMA estrutura
 |                    (chaves[A|B].times / .avos16 / .oitavas / .quartas / .semifinais,
 |                    cada jogo com timeCasa, timeFora, data, horario, palpites{nome:{casa,fora}}).
 |  - resultados() => JSON de placares lidos do banco, preenchido pela Footballdata.io.
 |
 | A lógica de pontuação/ranking/chaveamento continua 100% no front (script.js); aqui só
 | trocamos a FONTE dos dados (arquivos estáticos -> banco), sem mudar o formato.
 |
 | TODO: quando houver Models (Participante, Selecao, Jogo, Palpite, ResultadoEspecial),
 | trocar o Query Builder por Eloquent — sem alterar o formato de saída.
 */
class BolaoController extends Controller
{
    private const FASES = ['avos16', 'oitavas', 'quartas', 'semifinais'];

    private const JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

    /**
     | Antigo data.js, agora dinâmico. Carregado como <script> clássico ANTES do bundle
     | Vite, definindo as globais window.participantes e window.chaves (o mesmo contrato).
     */
    public function data()
    {
        $participantes = DB::table('participantes')->orderBy('par_ordem')->pluck('par_nome')->all();

        $selecoes = DB::table('selecoes')->orderBy('sel_ordem')->get();
        $jogos = DB::table('jogos')->orderBy('jog_ordem')->get();

        // Palpites indexados por jogo -> nome do participante, para montar o objeto palpites.
        $palpitesPorJogo = DB::table('palpites')
            ->join('participantes', 'participantes.par_id', '=', 'palpites.pal_participante_id')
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

        $js = 'window.participantes = '.json_encode($participantes, self::JSON_FLAGS).";\n"
            .'window.chaves = '.json_encode($chaves, self::JSON_FLAGS).";\n";

        return response($js)->header('Content-Type', 'application/javascript; charset=utf-8');
    }

    /**
     | Placares do bolão (formato legado resultados.json). Fonte: banco, alimentado pela API.
     | Sincroniza com a Footballdata.io no máximo 1x a cada 24h ao ser consultado.
     */
    public function resultados(FootballdataService $footballdata)
    {
        try {
            $this->syncSeNecessario($footballdata);
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json($this->montarResultados(), 200, [], self::JSON_FLAGS);
    }

    private function syncSeNecessario(FootballdataService $footballdata): void
    {
        if (! config('services.footballdata.key')) {
            return;
        }

        $cacheKey = 'bolao.ultimo_sync_placares';
        if (Cache::has($cacheKey)) {
            return;
        }

        $footballdata->syncBolaoResults();
        Cache::put($cacheKey, now()->toIso8601String(), now()->addDay());
    }

    private function montarResultados(): array
    {
        $jogos = DB::table('jogos')->orderBy('jog_ordem')->get();

        $out = [];
        foreach (['A', 'B'] as $chaveId) {
            $chaveOut = [];
            foreach (self::FASES as $fase) {
                $lista = $jogos->where('jog_chave', $chaveId)->where('jog_fase', $fase)->sortBy('jog_ordem')->values();
                foreach ($lista as $index => $j) {
                    $key = ($j->jog_time_casa && $j->jog_time_fora) ? "{$j->jog_time_casa}-{$j->jog_time_fora}" : "{$fase}-{$index}";
                    $chaveOut[$key] = $this->placar($j->jog_resultado_casa, $j->jog_resultado_fora, $j->jog_resultado_vencedor);
                }
            }
            $out[$chaveId] = $chaveOut;
        }

        $especiais = DB::table('resultados_especiais')->get()->keyBy('res_tipo');
        foreach (['final' => 'final', 'terceiro-lugar' => 'terceiro-lugar'] as $chaveOutKey => $tipo) {
            $r = $especiais->get($tipo);
            $out[$chaveOutKey] = $r ? $this->placar($r->res_casa, $r->res_fora, $r->res_vencedor) : null;
        }

        return $out;
    }

    /**
     | Normaliza um placar para o formato do front: null quando incompleto, senão
     | {casa, fora} e opcionalmente {vencedor} (desempate por pênaltis).
     */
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

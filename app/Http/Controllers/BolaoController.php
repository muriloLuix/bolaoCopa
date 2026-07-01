<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

/**
 | Serve os dados do Bolão da Copa 2026 a partir do banco, preservando EXATAMENTE
 | os contratos que o front estático já consumia:
 |
 |  - data()       => substitui o antigo data.js. Devolve um <script> clássico que
 |                    define window.participantes e window.chaves com a MESMA estrutura
 |                    (chaves[A|B].times / .avos16 / .oitavas / .quartas / .semifinais,
 |                    cada jogo com timeCasa, timeFora, data, horario, palpites{nome:{casa,fora}}).
 |  - resultados() => substitui o antigo resultados.json. Devolve o MESMO JSON de placares
 |                    (chaveado por "TimeCasa-TimeFora" ou "fase-index", + final / terceiro-lugar).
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
        $participantes = DB::table('participantes')->orderBy('ordem')->pluck('nome')->all();

        $selecoes = DB::table('selecoes')->orderBy('ordem')->get();
        $jogos = DB::table('jogos')->orderBy('ordem')->get();

        // Palpites indexados por jogo -> nome do participante, para montar o objeto palpites.
        $palpitesPorJogo = DB::table('palpites')
            ->join('participantes', 'participantes.id', '=', 'palpites.participante_id')
            ->select('palpites.jogo_id', 'participantes.nome', 'palpites.casa', 'palpites.fora')
            ->get()
            ->groupBy('jogo_id');

        $chaves = [];
        foreach (['A', 'B'] as $chaveId) {
            $times = $selecoes->where('chave', $chaveId)->values()
                ->map(fn ($t) => ['nome' => $t->nome, 'bandeira' => $t->bandeira])
                ->all();

            $chave = ['times' => $times];

            foreach (self::FASES as $fase) {
                $lista = $jogos->where('chave', $chaveId)->where('fase', $fase)->sortBy('ordem')->values();

                $chave[$fase] = $lista->map(function ($j) use ($participantes, $palpitesPorJogo) {
                    $byNome = ($palpitesPorJogo->get($j->id) ?? collect())->keyBy('nome');

                    $palpites = [];
                    foreach ($participantes as $nome) {
                        $row = $byNome->get($nome);
                        $palpites[$nome] = [
                            'casa' => $row && $row->casa !== null ? (int) $row->casa : null,
                            'fora' => $row && $row->fora !== null ? (int) $row->fora : null,
                        ];
                    }

                    return [
                        'timeCasa' => $j->time_casa,
                        'timeFora' => $j->time_fora,
                        'data' => $j->data,
                        'horario' => $j->horario,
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
     | Antigo resultados.json, agora dinâmico. Mesmo formato consumido por carregarResultados()
     | em script.js — inclusive a regra de chave (jogoResultadoKey) e as entradas null.
     */
    public function resultados()
    {
        $jogos = DB::table('jogos')->orderBy('ordem')->get();

        $out = [];
        foreach (['A', 'B'] as $chaveId) {
            $chaveOut = [];
            foreach (self::FASES as $fase) {
                $lista = $jogos->where('chave', $chaveId)->where('fase', $fase)->sortBy('ordem')->values();
                foreach ($lista as $index => $j) {
                    // Mesma regra do front: "TimeCasa-TimeFora" quando definidos, senão "fase-index".
                    $key = ($j->time_casa && $j->time_fora) ? "{$j->time_casa}-{$j->time_fora}" : "{$fase}-{$index}";
                    $chaveOut[$key] = $this->placar($j->resultado_casa, $j->resultado_fora, $j->resultado_vencedor);
                }
            }
            $out[$chaveId] = $chaveOut;
        }

        // Final e disputa de 3º lugar (não pertencem a uma chave).
        $especiais = DB::table('resultados_especiais')->get()->keyBy('tipo');
        foreach (['final' => 'final', 'terceiro-lugar' => 'terceiro-lugar'] as $chaveOutKey => $tipo) {
            $r = $especiais->get($tipo);
            $out[$chaveOutKey] = $r ? $this->placar($r->casa, $r->fora, $r->vencedor) : null;
        }

        return response()->json($out, 200, [], self::JSON_FLAGS);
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

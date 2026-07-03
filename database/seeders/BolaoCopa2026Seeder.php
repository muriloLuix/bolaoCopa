<?php

namespace Database\Seeders;

use App\Models\Bolao;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 | Popula o Bolão da Copa 2026 (instância em boloes + participantes, jogos, etc.).
 */
class BolaoCopa2026Seeder extends Seeder
{
    public function run(): void
    {
        DB::table('palpites')->delete();
        DB::table('jogos')->delete();
        DB::table('selecoes')->delete();
        DB::table('participantes')->delete();
        DB::table('resultados_especiais')->delete();
        DB::table('boloes')->delete();

        $now = now();
        $criadorId = Usuario::query()->where('usu_email', 'muriloluiz654@gmail.com')->value('usu_id');

        $bolId = DB::table('boloes')->insertGetId([
            'bol_slug' => 'copa',
            'bol_nome' => 'Bolão Copa 2026',
            'bol_descricao' => 'Bolão interno da empresa — Copa do Mundo 2026.',
            'bol_criador_id' => $criadorId,
            'bol_competicao' => 'wc2026',
            'bol_premio' => 'R$ 120',
            'bol_pts_exato' => 3,
            'bol_pts_vencedor' => 1,
            'bol_acesso' => Bolao::ACESSO_EMPRESA,
            'bol_usuarios_permitidos' => $criadorId ? json_encode([(int) $criadorId]) : null,
            'bol_config' => json_encode([
                'placar_modo' => 'regulamentar',
                'chaveamento_visual' => true,
                'sync_manual' => false,
                'relatorios' => false,
                'notificacoes' => false,
            ]),
            'bol_convidados_sem_conta' => true,
            'bol_created_at' => $now,
            'bol_updated_at' => $now,
        ], 'bol_id');

        $participantes = ['Luiz', 'Murilo', 'Cuca', 'Rodrigo', 'Matheus', 'Ademilson', 'Rennan', 'Gustavo'];
        $participanteId = [];
        foreach ($participantes as $i => $nome) {
            $participanteId[$nome] = DB::table('participantes')->insertGetId([
                'par_bol_id' => $bolId,
                'par_nome' => $nome,
                'par_ordem' => $i,
                'par_convidado' => false,
                'par_created_at' => $now,
                'par_updated_at' => $now,
            ], 'par_id');
        }

        $times = [
            'A' => [
                ['África do Sul', 'za'], ['Canadá', 'ca'], ['Alemanha', 'de'], ['Paraguai', 'py'],
                ['Países Baixos', 'nl'], ['Marrocos', 'ma'], ['França', 'fr'], ['Suécia', 'se'],
                ['Bélgica', 'be'], ['Senegal', 'sn'], ['Estados Unidos', 'us'], ['Bósnia e Herzegovina', 'ba'],
                ['Espanha', 'es'], ['Áustria', 'at'], ['Portugal', 'pt'], ['Croácia', 'hr'],
            ],
            'B' => [
                ['Brasil', 'br'], ['Japão', 'jp'], ['Costa do Marfim', 'ci'], ['Noruega', 'no'],
                ['México', 'mx'], ['Equador', 'ec'], ['Inglaterra', 'gb-eng'], ['RD Congo', 'cd'],
                ['Suíça', 'ch'], ['Argélia', 'dz'], ['Austrália', 'au'], ['Egito', 'eg'],
                ['Argentina', 'ar'], ['Cabo Verde', 'cv'], ['Colômbia', 'co'], ['Gana', 'gh'],
            ],
        ];
        foreach ($times as $chave => $lista) {
            foreach ($lista as $ordem => [$nome, $bandeira]) {
                DB::table('selecoes')->insert([
                    'sel_bol_id' => $bolId,
                    'sel_chave' => $chave,
                    'sel_nome' => $nome,
                    'sel_bandeira' => $bandeira,
                    'sel_ordem' => $ordem,
                    'sel_created_at' => $now,
                    'sel_updated_at' => $now,
                ]);
            }
        }

        $jogos = [
            'A' => [
                'avos16' => [
                    ['África do Sul', 'Canadá', '2026-06-28', '16h', null, null],
                    ['Países Baixos', 'Marrocos', '2026-06-29', '22h', [2, 2, 2, 2, 3, 2, 2, 1], [1, 2, 2, 1, 1, 1, 1, 1]],
                    ['Alemanha', 'Paraguai', '2026-06-29', '17h30', [1, 6, 2, 3, 3, 4, 3, 3], [0, 0, 0, 0, 0, 0, 1, 0]],
                    ['França', 'Suécia', '2026-06-30', '18h', [2, 4, 2, 3, 2, 3, 4, 3], [0, 1, 0, 0, 0, 0, 0, 0]],
                    ['Bélgica', 'Senegal', '2026-07-01', '17h', [0, 1, 1, 0, 2, 3, 1, 1], [1, 3, 2, 2, 0, 2, 2, 2]],
                    ['Estados Unidos', 'Bósnia e Herzegovina', '2026-07-01', '21h', [1, 2, 2, 2, 2, 1, 2, 1], [1, 1, 1, 0, 1, 0, 1, 0]],
                    ['Espanha', 'Áustria', '2026-07-02', '16h', [3, 4, 1, 1, 3, 2, 3, 3], [0, 0, 0, 0, 0, 0, 1, 0]],
                    ['Portugal', 'Croácia', '2026-07-02', '20h', [1, 2, 1, 1, 2, 2, 2, 2], [0, 1, 0, 2, 1, 1, 1, 2]],
                ],
                'oitavas' => [
                    [null, null, '2026-07-04', '14h', null, null],
                    [null, null, '2026-07-04', '18h', null, null],
                    [null, null, '2026-07-06', '16h', null, null],
                    [null, null, '2026-07-06', '21h', null, null],
                ],
                'quartas' => [
                    [null, null, '2026-07-09', '17h', null, null],
                    [null, null, '2026-07-10', '16h', null, null],
                ],
                'semifinais' => [
                    [null, null, '2026-07-14', '16h', null, null],
                ],
            ],
            'B' => [
                'avos16' => [
                    ['Brasil', 'Japão', '2026-06-29', '14h', [2, 3, 1, 1, 5, 3, 3, 2], [1, 1, 2, 0, 1, 1, 2, 0]],
                    ['Costa do Marfim', 'Noruega', '2026-06-30', '14h', [0, 2, 1, 3, 1, 0, 1, 1], [2, 4, 3, 0, 2, 3, 2, 2]],
                    ['México', 'Equador', '2026-06-30', '22h', [0, 1, 2, 2, 1, 2, 1, 1], [0, 3, 1, 1, 0, 1, 2, 2]],
                    ['Inglaterra', 'RD Congo', '2026-07-01', '13h', [1, 4, 3, 1, 2, 4, 3, 3], [0, 1, 1, 0, 0, 0, 0, 0]],
                    ['Suíça', 'Argélia', '2026-07-03', '00h', [0, 2, 2, 0, 2, 1, 2, 2], [0, 0, 1, 1, 0, 0, 0, 1]],
                    ['Colômbia', 'Gana', '2026-07-03', '22h30', [1, 3, 2, 3, 2, 1, 3, 2], [0, 2, 1, 2, 0, 1, 1, 1]],
                    ['Austrália', 'Egito', '2026-07-03', '15h', [0, 0, 1, 1, 1, 2, 0, 1], [1, 1, 1, 0, 3, 1, 1, 2]],
                    ['Argentina', 'Cabo Verde', '2026-07-03', '19h', [2, 4, 1, 2, 4, 4, 4, 3], [0, 0, 1, 0, 0, 0, 0, 1]],
                ],
                'oitavas' => [
                    [null, null, '2026-07-05', '17h', null, null],
                    [null, null, '2026-07-05', '21h', null, null],
                    [null, null, '2026-07-07', '13h', null, null],
                    [null, null, '2026-07-07', '17h', null, null],
                ],
                'quartas' => [
                    [null, null, '2026-07-11', '18h', null, null],
                    [null, null, '2026-07-11', '22h', null, null],
                ],
                'semifinais' => [
                    [null, null, '2026-07-15', '16h', null, null],
                ],
            ],
        ];

        foreach ($jogos as $chave => $fases) {
            foreach ($fases as $fase => $lista) {
                foreach ($lista as $ordem => $j) {
                    [$timeCasa, $timeFora, $data, $horario, $casa, $fora] = $j;

                    $jogoId = DB::table('jogos')->insertGetId([
                        'jog_bol_id' => $bolId,
                        'jog_chave' => $chave,
                        'jog_fase' => $fase,
                        'jog_ordem' => $ordem,
                        'jog_time_casa' => $timeCasa,
                        'jog_time_fora' => $timeFora,
                        'jog_data' => $data,
                        'jog_horario' => $horario,
                        'jog_resultado_casa' => null,
                        'jog_resultado_fora' => null,
                        'jog_resultado_vencedor' => null,
                        'jog_created_at' => $now,
                        'jog_updated_at' => $now,
                    ], 'jog_id');

                    if (is_array($casa)) {
                        foreach ($participantes as $i => $nome) {
                            DB::table('palpites')->insert([
                                'pal_jogo_id' => $jogoId,
                                'pal_participante_id' => $participanteId[$nome],
                                'pal_casa' => $casa[$i],
                                'pal_fora' => $fora[$i],
                                'pal_created_at' => $now,
                                'pal_updated_at' => $now,
                            ]);
                        }
                    }
                }
            }
        }

        foreach (['final', 'terceiro-lugar'] as $tipo) {
            DB::table('resultados_especiais')->insert([
                'res_bol_id' => $bolId,
                'res_tipo' => $tipo,
                'res_casa' => null,
                'res_fora' => null,
                'res_vencedor' => null,
                'res_created_at' => $now,
                'res_updated_at' => $now,
            ]);
        }

        if (config('services.footballdata.key')) {
            app(\App\Services\FootballdataService::class)->syncBolaoResults($bolId);
        }
    }
}

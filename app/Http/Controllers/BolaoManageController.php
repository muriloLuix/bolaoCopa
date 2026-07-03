<?php

namespace App\Http\Controllers;

use App\Models\Bolao;
use App\Models\Jogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BolaoManageController extends Controller
{
    public function edit(string $slug, Request $request): View
    {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        abort_unless($bolao->usuarioPodeGerir($request->user()), 403);

        return view('bolao.edit', [
            'bolao' => $bolao,
            'funcionalidades' => $this->funcionalidadesDisponiveis(),
            'jogosPendentesPenaltis' => $this->jogosPendentesPenaltis($bolao),
        ]);
    }

    /**
     * Define (ou corrige) o vencedor de uma disputa de pênaltis para um jogo
     * específico. Só é usado como fallback: se a API passar a informar o
     * resultado, ela tem prioridade e sobrescreve este valor no próximo sync.
     */
    public function definirVencedorPenaltis(string $slug, int $jogo, Request $request): RedirectResponse
    {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        abort_unless($bolao->usuarioPodeGerir($request->user()), 403);

        $jogoModel = Jogo::query()
            ->where('jog_id', $jogo)
            ->where('jog_bol_id', $bolao->bol_id)
            ->firstOrFail();

        $validated = $request->validate([
            'jog_pen_vencedor' => [
                'required',
                'string',
                Rule::in(array_values(array_filter([
                    $jogoModel->jog_time_casa,
                    $jogoModel->jog_time_fora,
                ]))),
            ],
        ]);

        $jogoModel->update(['jog_pen_vencedor' => $validated['jog_pen_vencedor']]);

        return redirect()
            ->route('bolao.manage.edit', $bolao->bol_slug)
            ->with('status', 'pen-vencedor-updated');
    }

    /** @return \Illuminate\Support\Collection<int, object> */
    private function jogosPendentesPenaltis(Bolao $bolao)
    {
        return DB::table('jogos')
            ->where('jog_bol_id', $bolao->bol_id)
            ->whereNotNull('jog_time_casa')
            ->whereNotNull('jog_time_fora')
            ->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->whereColumn('jog_rt_casa', 'jog_rt_fora')
                        ->whereNotNull('jog_rt_casa')
                        ->whereNull('jog_rt_vencedor');
                })->orWhere(function ($q2) {
                    $q2->whereColumn('jog_final_casa', 'jog_final_fora')
                        ->whereNotNull('jog_final_casa')
                        ->whereNull('jog_final_vencedor');
                });
            })
            ->orderBy('jog_ordem')
            ->get();
    }

    public function update(string $slug, Request $request): RedirectResponse
    {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        abort_unless($bolao->usuarioPodeGerir($request->user()), 403);

        $validated = $request->validate([
            'bol_nome' => ['required', 'string', 'max:120'],
            'bol_descricao' => ['nullable', 'string', 'max:500'],
            'bol_premio' => ['nullable', 'string', 'max:64'],
            'bol_pts_exato' => ['required', 'integer', 'min:1', 'max:20'],
            'bol_pts_vencedor' => ['required', 'integer', 'min:0', 'max:20'],
            'bol_acesso' => ['required', 'in:empresa,link,publico'],
            'bol_convidados_sem_conta' => ['sometimes', 'boolean'],
            'bol_usuarios_permitidos' => ['nullable', 'string'],
            'bol_placar_modo' => ['required', 'in:regulamentar,final'],
            'func_sync_manual' => ['sometimes', 'boolean'],
            'func_chaveamento' => ['sometimes', 'boolean'],
            'func_relatorios' => ['sometimes', 'boolean'],
            'func_notificacoes' => ['sometimes', 'boolean'],
        ]);

        $idsRaw = $validated['bol_usuarios_permitidos'] ?? '';
        $ids = array_values(array_filter(array_map('intval', preg_split('/[\s,;]+/', $idsRaw) ?: [])));

        $config = $bolao->bol_config ?? [];
        $config['placar_modo'] = $validated['bol_placar_modo'];
        $config['sync_manual'] = $request->boolean('func_sync_manual');
        $config['chaveamento_visual'] = $request->boolean('func_chaveamento', true);
        $config['relatorios'] = $request->boolean('func_relatorios');
        $config['notificacoes'] = $request->boolean('func_notificacoes');

        $bolao->update([
            'bol_nome' => $validated['bol_nome'],
            'bol_descricao' => $validated['bol_descricao'] ?? null,
            'bol_premio' => $validated['bol_premio'] ?? null,
            'bol_pts_exato' => $validated['bol_pts_exato'],
            'bol_pts_vencedor' => $validated['bol_pts_vencedor'],
            'bol_acesso' => $validated['bol_acesso'],
            'bol_convidados_sem_conta' => $request->boolean('bol_convidados_sem_conta', true),
            'bol_usuarios_permitidos' => $ids ?: null,
            'bol_config' => $config,
        ]);

        return redirect()
            ->route('bolao.manage.edit', $bolao->bol_slug)
            ->with('status', 'bolao-updated');
    }

    /** @return array<string, array{label: string, desc: string, extra: bool}> */
    private function funcionalidadesDisponiveis(): array
    {
        return [
            'sync_manual' => [
                'label' => 'Atualizar placares na hora',
                'desc' => 'Sincronização manual com a API (extra; o plano grátis atualiza 1× por dia).',
                'extra' => true,
            ],
            'chaveamento_visual' => [
                'label' => 'Chaveamento visual',
                'desc' => 'Árvore do mata-mata interativa no bolão.',
                'extra' => false,
            ],
            'relatorios' => [
                'label' => 'Relatórios exportáveis',
                'desc' => 'Exportar ranking e palpites em PDF/planilha.',
                'extra' => true,
            ],
            'notificacoes' => [
                'label' => 'Notificações por e-mail',
                'desc' => 'Avisos de novos resultados e rodadas.',
                'extra' => true,
            ],
        ];
    }
}

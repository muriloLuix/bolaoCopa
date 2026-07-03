<?php

namespace App\Services;

use App\Models\Bolao;
use App\Models\Participante;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BolaoParticipanteService
{
    public function sessionKey(Bolao $bolao): string
    {
        return 'bolao.participante.'.$bolao->bol_id;
    }

    public function pendingGuestKey(Bolao $bolao): string
    {
        return 'bolao.pending_guest.'.$bolao->bol_id;
    }

    public function getPendingGuestNome(Request $request, Bolao $bolao): ?string
    {
        $nome = $request->session()->get($this->pendingGuestKey($bolao));

        return is_string($nome) && trim($nome) !== '' ? trim($nome) : null;
    }

    public function setPendingGuestNome(Request $request, Bolao $bolao, string $nome): void
    {
        $request->session()->put($this->pendingGuestKey($bolao), trim($nome));
    }

    public function clearPendingGuest(Request $request, Bolao $bolao): void
    {
        $request->session()->forget($this->pendingGuestKey($bolao));
    }

    public function precisaCompletarPalpitesConvidado(Request $request, Bolao $bolao): bool
    {
        return $this->getPendingGuestNome($request, $bolao) !== null;
    }

    public function findParticipantePorNome(Bolao $bolao, string $nome): ?Participante
    {
        $nome = trim($nome);
        if ($nome === '') {
            return null;
        }

        return Participante::query()
            ->where('par_bol_id', $bolao->bol_id)
            ->whereRaw('LOWER(par_nome) = ?', [mb_strtolower($nome)])
            ->first();
    }

    public function vincularSessaoParticipante(Request $request, Bolao $bolao, Participante $participante): void
    {
        $this->clearPendingGuest($request, $bolao);
        $request->session()->put($this->sessionKey($bolao), $participante->par_id);
    }

    /** Nome já cadastrado pode ser retomado sem criar novo registro (exceto se vinculado a conta). */
    public function podeRetomarParticipantePorNome(Participante $participante): bool
    {
        return $participante->par_usu_id === null;
    }

    public function participanteAtual(Request $request, Bolao $bolao): ?Participante
    {
        $parId = $request->session()->get($this->sessionKey($bolao));

        if ($parId) {
            $p = Participante::query()
                ->where('par_bol_id', $bolao->bol_id)
                ->where('par_id', $parId)
                ->first();

            if ($p) {
                return $p;
            }

            $request->session()->forget($this->sessionKey($bolao));
        }

        $usuario = $request->user();
        if ($usuario) {
            return Participante::query()
                ->where('par_bol_id', $bolao->bol_id)
                ->where('par_usu_id', $usuario->usu_id)
                ->first();
        }

        return null;
    }

    public function precisaEntrarComoConvidado(Request $request, Bolao $bolao): bool
    {
        if (! $bolao->bol_convidados_sem_conta) {
            return $request->user() === null;
        }

        $usuario = $request->user();
        if ($usuario && $bolao->usuarioPodeGerir($usuario)) {
            return false;
        }

        return $this->participanteAtual($request, $bolao) === null;
    }

    /**
     * Valida o nome e inicia entrada: convidado existente entra direto; nome novo vai para palpites.
     *
     * @return Participante|null participante existente, ou null se deve ir para palpites
     *
     * @throws ValidationException
     */
    public function iniciarEntradaConvidado(Request $request, Bolao $bolao, string $nome): ?Participante
    {
        if (! $bolao->bol_convidados_sem_conta) {
            throw ValidationException::withMessages([
                'nome' => 'Este bolão exige login para participar.',
            ]);
        }

        $nome = trim($nome);
        if ($nome === '') {
            throw ValidationException::withMessages(['nome' => 'Informe seu nome para entrar.']);
        }

        $existente = $this->findParticipantePorNome($bolao, $nome);

        if ($existente) {
            if (! $this->podeRetomarParticipantePorNome($existente)) {
                throw ValidationException::withMessages([
                    'nome' => 'Este nome já pertence a um participante com conta. Faça login ou escolha outro nome.',
                ]);
            }

            $this->vincularSessaoParticipante($request, $bolao, $existente);

            return $existente;
        }

        $this->setPendingGuestNome($request, $bolao, $nome);

        return null;
    }

    /**
     * Cria participante convidado e salva palpites apenas dos jogos ainda abertos.
     *
     * @param  array<int, array{casa: int, fora: int}>  $palpitesPorJogoId
     *
     * @throws ValidationException
     */
    /**
     * @return array{participante: Participante, retomada: bool}
     */
    public function confirmarConvidadoComPalpites(
        Request $request,
        Bolao $bolao,
        BolaoJogoService $jogos,
        array $palpitesPorJogoId
    ): array {
        $nome = $this->getPendingGuestNome($request, $bolao);
        if ($nome === null) {
            throw ValidationException::withMessages([
                'nome' => 'Sessão expirada. Informe seu nome novamente.',
            ]);
        }

        $abertos = $jogos->jogosAbertosParaPalpite($bolao);
        $idsAbertos = $abertos->pluck('jog_id')->map(fn ($id) => (int) $id)->all();

        foreach ($idsAbertos as $jogId) {
            if (! isset($palpitesPorJogoId[$jogId])) {
                throw ValidationException::withMessages([
                    "palpites.{$jogId}.casa" => 'Informe seu palpite para todos os jogos disponíveis.',
                ]);
            }
        }

        foreach ($palpitesPorJogoId as $jogId => $palpite) {
            if (! in_array((int) $jogId, $idsAbertos, true)) {
                throw ValidationException::withMessages([
                    "palpites.{$jogId}.casa" => 'Este jogo já começou ou está encerrado.',
                ]);
            }
        }

        return DB::transaction(function () use ($request, $bolao, $nome, $palpitesPorJogoId) {
            $existente = Participante::query()
                ->where('par_bol_id', $bolao->bol_id)
                ->whereRaw('LOWER(par_nome) = ?', [mb_strtolower($nome)])
                ->lockForUpdate()
                ->first();

            if ($existente) {
                if (! $this->podeRetomarParticipantePorNome($existente)) {
                    throw ValidationException::withMessages([
                        'nome' => 'Este nome já pertence a um participante com conta. Faça login ou escolha outro nome.',
                    ]);
                }

                $this->salvarPalpitesAbertos($existente->par_id, $palpitesPorJogoId);
                $this->vincularSessaoParticipante($request, $bolao, $existente);

                return ['participante' => $existente, 'retomada' => true];
            }

            $ordem = (int) Participante::query()->where('par_bol_id', $bolao->bol_id)->max('par_ordem') + 1;

            $participante = Participante::create([
                'par_bol_id' => $bolao->bol_id,
                'par_usu_id' => null,
                'par_nome' => $nome,
                'par_ordem' => $ordem,
                'par_convidado' => true,
            ]);

            $this->salvarPalpitesAbertos($participante->par_id, $palpitesPorJogoId);
            $this->vincularSessaoParticipante($request, $bolao, $participante);

            return ['participante' => $participante, 'retomada' => false];
        });
    }

    /**
     * @param  array<int, array{casa: int, fora: int}>  $palpitesPorJogoId
     */
    private function salvarPalpitesAbertos(int $participanteId, array $palpitesPorJogoId): void
    {
        $now = now();

        foreach ($palpitesPorJogoId as $jogId => $palpite) {
            $jogId = (int) $jogId;
            $dados = [
                'pal_casa' => (int) $palpite['casa'],
                'pal_fora' => (int) $palpite['fora'],
                'pal_updated_at' => $now,
            ];

            $atualizado = DB::table('palpites')
                ->where('pal_jogo_id', $jogId)
                ->where('pal_participante_id', $participanteId)
                ->update($dados);

            if (! $atualizado) {
                DB::table('palpites')->insert([
                    'pal_jogo_id' => $jogId,
                    'pal_participante_id' => $participanteId,
                    'pal_casa' => $dados['pal_casa'],
                    'pal_fora' => $dados['pal_fora'],
                    'pal_created_at' => $now,
                    'pal_updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * @throws ValidationException
     * @deprecated Use iniciarEntradaConvidado + confirmarConvidadoComPalpites
     */
    public function entrarComoConvidado(Request $request, Bolao $bolao, string $nome): Participante
    {
        $existente = $this->iniciarEntradaConvidado($request, $bolao, $nome);
        if ($existente) {
            return $existente;
        }

        return $this->confirmarConvidadoComPalpites($request, $bolao, app(BolaoJogoService::class), [])['participante'];
    }

    public function vincularUsuarioAutenticado(Request $request, Usuario $usuario, Bolao $bolao): void
    {
        $vinculado = Participante::query()
            ->where('par_bol_id', $bolao->bol_id)
            ->where('par_usu_id', $usuario->usu_id)
            ->first();

        if ($vinculado) {
            $request->session()->put($this->sessionKey($bolao), $vinculado->par_id);

            return;
        }

        if (! $bolao->usuarioPodeGerir($usuario)) {
            return;
        }

        $porNome = Participante::query()
            ->where('par_bol_id', $bolao->bol_id)
            ->where('par_nome', $usuario->name)
            ->first();

        if ($porNome && $porNome->par_usu_id === null) {
            $porNome->update(['par_usu_id' => $usuario->usu_id, 'par_convidado' => false]);
            $request->session()->put($this->sessionKey($bolao), $porNome->par_id);

            return;
        }

        $ordem = (int) Participante::query()->where('par_bol_id', $bolao->bol_id)->max('par_ordem') + 1;

        $participante = Participante::create([
            'par_bol_id' => $bolao->bol_id,
            'par_usu_id' => $usuario->usu_id,
            'par_nome' => $usuario->name,
            'par_ordem' => $ordem,
            'par_convidado' => false,
        ]);

        $request->session()->put($this->sessionKey($bolao), $participante->par_id);
    }

    /** @deprecated Use vincularUsuarioAutenticado() */
    public function vincularUsuarioSeCriador(Usuario $usuario, Bolao $bolao): void
    {
        $this->vincularUsuarioAutenticado(request(), $usuario, $bolao);
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, Bolao> */
    public function boloesVisiveisNoPainel(?Usuario $usuario)
    {
        if (! $usuario) {
            return collect();
        }

        return Bolao::query()
            ->orderBy('bol_nome')
            ->get()
            ->filter(fn (Bolao $bolao) => $bolao->usuarioVeNoPainel($usuario))
            ->values();
    }
}

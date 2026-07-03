<?php

namespace App\Http\Controllers;

use App\Models\Bolao;
use App\Services\BolaoJogoService;
use App\Services\BolaoParticipanteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BolaoPlayController extends Controller
{
    public function show(string $slug, Request $request, BolaoParticipanteService $participantes): View|RedirectResponse
    {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        if ($usuario = $request->user()) {
            $participantes->vincularUsuarioAutenticado($request, $usuario, $bolao);
        }

        if ($participantes->precisaCompletarPalpitesConvidado($request, $bolao)) {
            return redirect()->route('bolao.palpites-convidado', $bolao->bol_slug);
        }

        if ($participantes->precisaEntrarComoConvidado($request, $bolao)) {
            return view('bolao.entrar', [
                'bolao' => $bolao,
            ]);
        }

        $participante = $participantes->participanteAtual($request, $bolao);
        $totalParticipantes = $bolao->participantes()->count();

        return view('bolao.show', [
            'bolao' => $bolao,
            'participante' => $participante,
            'totalParticipantes' => $totalParticipantes,
        ]);
    }

    public function entrar(string $slug, Request $request, BolaoParticipanteService $participantes): RedirectResponse
    {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        $request->validate([
            'nome' => ['required', 'string', 'min:2', 'max:80'],
        ]);

        $existente = $participantes->iniciarEntradaConvidado(
            $request,
            $bolao,
            $request->string('nome')->toString()
        );

        if ($existente) {
            return redirect()->route('bolao.show', $bolao->bol_slug)
                ->with('auth_flash', [
                    'type' => 'success',
                    'title' => 'Bem-vindo de volta!',
                    'text' => 'Você entrou no bolão como '.$existente->par_nome.'.',
                ]);
        }

        return redirect()->route('bolao.palpites-convidado', $bolao->bol_slug);
    }

    public function palpitesConvidado(
        string $slug,
        Request $request,
        BolaoParticipanteService $participantes,
        BolaoJogoService $jogos
    ): View|RedirectResponse {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        $nome = $participantes->getPendingGuestNome($request, $bolao);
        if ($nome === null) {
            return redirect()->route('bolao.show', $bolao->bol_slug);
        }

        $existente = $participantes->findParticipantePorNome($bolao, $nome);
        if ($existente && $participantes->podeRetomarParticipantePorNome($existente)) {
            $participantes->vincularSessaoParticipante($request, $bolao, $existente);

            return redirect()->route('bolao.show', $bolao->bol_slug)
                ->with('auth_flash', [
                    'type' => 'success',
                    'title' => 'Bem-vindo de volta!',
                    'text' => 'Você entrou no bolão como '.$existente->par_nome.'.',
                ]);
        }

        $jogosAbertos = $jogos->jogosAbertosParaPalpite($bolao);

        return view('bolao.palpites-convidado', [
            'bolao' => $bolao,
            'nome' => $nome,
            'jogosAbertos' => $jogosAbertos,
            'jogos' => $jogos,
        ]);
    }

    public function confirmarPalpitesConvidado(
        string $slug,
        Request $request,
        BolaoParticipanteService $participantes,
        BolaoJogoService $jogos
    ): RedirectResponse {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        $abertos = $jogos->jogosAbertosParaPalpite($bolao);
        $rules = [];
        foreach ($abertos as $jogo) {
            $id = $jogo->jog_id;
            $rules["palpites.{$id}.casa"] = ['required', 'integer', 'min:0', 'max:20'];
            $rules["palpites.{$id}.fora"] = ['required', 'integer', 'min:0', 'max:20'];
        }

        $validated = $request->validate($rules);
        $palpites = $validated['palpites'] ?? [];

        if ($abertos->isEmpty()) {
            $resultado = $participantes->confirmarConvidadoComPalpites($request, $bolao, $jogos, []);
        } else {
            $resultado = $participantes->confirmarConvidadoComPalpites($request, $bolao, $jogos, $palpites);
        }

        if ($resultado['retomada']) {
            return redirect()->route('bolao.show', $bolao->bol_slug)
                ->with('auth_flash', [
                    'type' => 'success',
                    'title' => 'Bem-vindo de volta!',
                    'text' => 'Você entrou no bolão como '.$resultado['participante']->par_nome.'.',
                ]);
        }

        return redirect()->route('bolao.show', $bolao->bol_slug)
            ->with('auth_flash', [
                'type' => 'success',
                'title' => 'Pronto!',
                'text' => 'Seus palpites foram registrados. Boa sorte!',
            ]);
    }
}

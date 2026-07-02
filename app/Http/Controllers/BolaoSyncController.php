<?php

namespace App\Http\Controllers;

use App\Services\FootballdataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Sync manual dos placares (rota “secreta” para uso antes das 24h do agendamento).
 */
class BolaoSyncController extends Controller
{
    public function __invoke(Request $request, FootballdataService $footballdata)
    {
        $secret = config('services.footballdata.sync_secret');
        if (! $secret) {
            return response()->json([
                'ok' => false,
                'mensagem' => 'Sync manual desativado. Defina FOOTBALLDATA_SYNC_SECRET no .env.',
            ], 503);
        }

        $token = (string) $request->query('token', '');
        if (! hash_equals($secret, $token)) {
            return response()->json(['ok' => false, 'mensagem' => 'Token inválido.'], 403);
        }

        if (! config('services.footballdata.key')) {
            return response()->json([
                'ok' => false,
                'mensagem' => 'FOOTBALLDATA_KEY não configurada.',
            ], 503);
        }

        $atualizados = $footballdata->syncBolaoResults();

        // Reseta o timer de 24h para alinhar com o agendamento automático.
        Cache::put('bolao.ultimo_sync_placares', now()->toIso8601String(), now()->addDay());

        return response()->json([
            'ok' => true,
            'atualizados' => $atualizados,
            'mensagem' => $atualizados > 0
                ? "{$atualizados} jogo(s) atualizado(s)."
                : 'Nenhum placar novo encontrado na API.',
            'proximo_sync_automatico' => 'em até 24h (ou acesse esta rota de novo)',
        ]);
    }
}

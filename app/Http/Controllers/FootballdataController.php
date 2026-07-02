<?php

namespace App\Http\Controllers;

use App\Services\FootballdataService;
use Illuminate\Http\Request;

/**
 * Proxy da Footballdata.io (https://footballdata.io/documentation).
 *
 * Contrato:
 *   GET /api/footballdata/leagues
 *   GET /api/footballdata/fixtures/results
 *   GET /api/footballdata/account/usage
 *
 * Auth upstream: Authorization: Bearer FOOTBALLDATA_KEY (só no servidor).
 * Resposta: { success, data, meta } conforme a API.
 */
class FootballdataController extends Controller
{
    /** Prefixos de path liberados (somente leitura). */
    private const ALLOWED_PREFIXES = [
        'leagues',
        'seasons',
        'teams',
        'players',
        'matches',
        'fixtures',
        'fifa-rankings',
        'countries',
        'account',
        'meta',
        'search',
    ];

    public function __invoke(Request $request, FootballdataService $service, ?string $path = '')
    {
        $path = ltrim((string) $path, '/');

        if ($path === '') {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'path_ausente',
                    'message' => 'Informe um endpoint. Ex.: leagues, fixtures/results, account/usage.',
                ],
            ], 400);
        }

        if (! $this->pathPermitido($path)) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'path_invalido',
                    'message' => 'Endpoint não permitido neste proxy.',
                ],
            ], 400);
        }

        $json = $service->get($path, $request->query());

        $status = ($json['success'] ?? false) ? 200 : (
            ($json['error']['code'] ?? '') === 'chave_ausente' ? 503 : 502
        );

        return response()->json($json, $status)
            ->header('Cache-Control', 'public, s-maxage=45, stale-while-revalidate=120');
    }

    private function pathPermitido(string $path): bool
    {
        $root = explode('/', $path, 2)[0];

        return in_array($root, self::ALLOWED_PREFIXES, true);
    }
}

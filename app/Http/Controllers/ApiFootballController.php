<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 | Proxy da API-Football v3 (https://www.api-football.com/documentation-v3).
 |
 | Por que existe:
 |  - Segurança: a chave fica SÓ no servidor (config services.api_football.key, vinda de
 |    API_FOOTBALL_KEY no .env), nunca no navegador.
 |  - CORS: chamadas diretas do browser expõem a chave; o proxy resolve.
 |
 | Contrato (GET-only, como a própria API):
 |   GET /api/football?endpoint=fixtures&league=39&season=2025
 |   GET /api/football?endpoint=standings&league=71&season=2025
 |   GET /api/football?endpoint=fixtures&live=all
 |   GET /api/football?endpoint=status
 |
 | Base: https://v3.football.api-sports.io/<endpoint>?<filtros>, header x-apisports-key.
 | A resposta é repassada como veio (envelope { get, parameters, errors, results, paging, response }).
 */
class ApiFootballController extends Controller
{
    // Endpoints de LEITURA liberados (a API é GET-only; isto evita repasse arbitrário).
    private const ALLOWED_ENDPOINTS = [
        'status', 'timezone', 'countries', 'seasons',
        'leagues', 'teams', 'teams/statistics', 'teams/seasons', 'teams/countries',
        'venues', 'standings',
        'fixtures', 'fixtures/rounds', 'fixtures/headtohead', 'fixtures/events',
        'fixtures/lineups', 'fixtures/statistics', 'fixtures/players',
        'players', 'players/squads', 'players/topscorers', 'players/topassists',
        'predictions', 'injuries', 'coachs', 'trophies', 'sidelined', 'transfers',
        'odds', 'odds/live',
    ];

    public function __invoke(Request $request)
    {
        $key = config('services.api_football.key');
        if (! $key) {
            return response()->json([
                'error' => 'chave_ausente',
                'message' => 'Configure API_FOOTBALL_KEY no .env (veja .env.example).',
            ], 503);
        }

        $endpoint = ltrim(trim((string) $request->query('endpoint', '')), '/');
        if (! in_array($endpoint, self::ALLOWED_ENDPOINTS, true)) {
            return response()->json([
                'error' => 'endpoint_invalido',
                'message' => 'Endpoint não permitido. Ex.: fixtures, standings, leagues, teams, status.',
            ], 400);
        }

        // Repassa todos os filtros da query, exceto o seletor "endpoint".
        $filtros = collect($request->query())->except('endpoint')->all();

        $base = rtrim((string) config('services.api_football.base_url'), '/');

        try {
            $upstream = Http::withHeaders([
                'x-apisports-key' => $key,
                'Accept' => 'application/json',
            ])->timeout(10)->get("{$base}/{$endpoint}", $filtros);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'falha_upstream',
                'message' => 'Não foi possível consultar a API-Football.',
                'detail' => $e->getMessage(),
            ], 502);
        }

        // Cache de borda curto: alivia o limite do plano grátis (~100 req/dia).
        return response($upstream->body(), $upstream->status())
            ->header('Content-Type', 'application/json; charset=utf-8')
            ->header('Cache-Control', 'public, s-maxage=60, stale-while-revalidate=300');
    }
}

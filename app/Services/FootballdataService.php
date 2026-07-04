<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Cliente e sincronizador da Footballdata.io (https://footballdata.io/documentation).
 */
class FootballdataService
{
    /** Cache de eventos por partida durante um sync (evita chamadas duplicadas). */
    private array $eventsCache = [];

    /** Nomes da API → nomes do bolão (PT). */
    private const TEAM_ALIASES = [
        'south africa' => 'África do Sul',
        'canada' => 'Canadá',
        'germany' => 'Alemanha',
        'paraguay' => 'Paraguai',
        'netherlands' => 'Países Baixos',
        'morocco' => 'Marrocos',
        'france' => 'França',
        'sweden' => 'Suécia',
        'belgium' => 'Bélgica',
        'senegal' => 'Senegal',
        'united states' => 'Estados Unidos',
        'usmnt' => 'Estados Unidos',
        'usa' => 'Estados Unidos',
        'bosnia and herzegovina' => 'Bósnia e Herzegovina',
        'bosnia-herzegovina' => 'Bósnia e Herzegovina',
        'bosnia e herzegovina' => 'Bósnia e Herzegovina',
        'spain' => 'Espanha',
        'austria' => 'Áustria',
        'portugal' => 'Portugal',
        'croatia' => 'Croácia',
        'brazil' => 'Brasil',
        'japan' => 'Japão',
        'ivory coast' => 'Costa do Marfim',
        'cote divoire' => 'Costa do Marfim',
        'norway' => 'Noruega',
        'mexico' => 'México',
        'ecuador' => 'Equador',
        'england' => 'Inglaterra',
        'dr congo' => 'RD Congo',
        'congo dr' => 'RD Congo',
        'democratic republic of the congo' => 'RD Congo',
        'switzerland' => 'Suíça',
        'algeria' => 'Argélia',
        'australia' => 'Austrália',
        'egypt' => 'Egito',
        'argentina' => 'Argentina',
        'cabo verde' => 'Cabo Verde',
        'cape verde' => 'Cabo Verde',
        'cape verde islands' => 'Cabo Verde',
        'colombia' => 'Colômbia',
        'ghana' => 'Gana',
    ];

    public function get(string $path, array $query = []): array
    {
        $key = config('services.footballdata.key');
        if (! $key) {
            return [
                'success' => false,
                'error' => ['code' => 'chave_ausente', 'message' => 'Configure FOOTBALLDATA_KEY no .env.'],
            ];
        }

        $base = rtrim((string) config('services.footballdata.base_url'), '/');
        $path = ltrim($path, '/');

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$key}",
                'Accept' => 'application/json',
            ])->timeout(12)->get("{$base}/{$path}", $query);
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => ['code' => 'falha_upstream', 'message' => $e->getMessage()],
            ];
        }

        $json = $response->json();
        if (! is_array($json)) {
            return [
                'success' => false,
                'error' => ['code' => 'resposta_invalida', 'message' => 'Resposta não-JSON da Footballdata.io.'],
            ];
        }

        if (! $response->successful()) {
            return $json + ['success' => false];
        }

        return $json + ['success' => $json['success'] ?? true];
    }

    /**
     * Busca partidas finalizadas e atualiza jog_resultado_* no banco.
     */
    public function syncBolaoResults(?int $bolId = null): int
    {
        $this->eventsCache = [];

        $partidas = $this->fetchFinishedMatches($bolId);
        if ($partidas === []) {
            return 0;
        }

        $jogosQuery = DB::table('jogos')
            ->whereNotNull('jog_time_casa')
            ->whereNotNull('jog_time_fora');

        if ($bolId !== null) {
            $jogosQuery->where('jog_bol_id', $bolId);
        }

        $jogos = $jogosQuery->get();

        $atualizados = 0;

        foreach ($jogos as $jogo) {
            $partida = $this->findMatchForGame($partidas, $jogo->jog_time_casa, $jogo->jog_time_fora);
            if (! $partida) {
                continue;
            }

            $swapped = ! empty($partida['_bolao_swapped']);

            $rt = $this->extractRegularTimeScore($partida);
            $final = $this->extractFinalScore($partida);

            if ($rt) {
                $rt = $this->normalizePlacarParaJogo($rt, $jogo, $swapped, $jogo->jog_rt_vencedor ?? $jogo->jog_resultado_vencedor);
                $rt = $this->aplicarVencedorManual($rt, $jogo);
            }
            if ($final) {
                $final = $this->normalizePlacarParaJogo($final, $jogo, $swapped, $jogo->jog_final_vencedor ?? $jogo->jog_resultado_vencedor);
                $final = $this->aplicarVencedorManual($final, $jogo);
            }

            if (! $rt && ! $final) {
                continue;
            }

            $payload = ['jog_updated_at' => now()];

            if ($rt) {
                $payload['jog_rt_casa'] = $rt['casa'];
                $payload['jog_rt_fora'] = $rt['fora'];
                $payload['jog_rt_vencedor'] = $rt['vencedor'] ?? null;
            }

            if ($final) {
                $payload['jog_final_casa'] = $final['casa'];
                $payload['jog_final_fora'] = $final['fora'];
                $payload['jog_final_vencedor'] = $final['vencedor'] ?? null;

                // Legado: espelha placar final nas colunas antigas.
                $payload['jog_resultado_casa'] = $final['casa'];
                $payload['jog_resultado_fora'] = $final['fora'];
                $payload['jog_resultado_vencedor'] = $final['vencedor'] ?? null;
            }

            $mudou = ($rt && (
                $jogo->jog_rt_casa !== $rt['casa']
                || $jogo->jog_rt_fora !== $rt['fora']
                || $jogo->jog_rt_vencedor !== ($rt['vencedor'] ?? null)
            )) || ($final && (
                $jogo->jog_final_casa !== $final['casa']
                || $jogo->jog_final_fora !== $final['fora']
                || $jogo->jog_final_vencedor !== ($final['vencedor'] ?? null)
            ));

            if (! $mudou) {
                continue;
            }

            DB::table('jogos')->where('jog_id', $jogo->jog_id)->update($payload);

            $atualizados++;
        }

        return $atualizados;
    }

    /**
     * Estratégia econômica: 1 chamada a fixtures/results + 1 por data de jogo pendente (máx. 5).
     */
    private function fetchFinishedMatches(?int $bolId = null): array
    {
        $matches = [];

        $results = $this->get('fixtures/results');
        $matches = array_merge($matches, $this->extractMatchList($results));

        $datasQuery = DB::table('jogos')
            ->whereNotNull('jog_time_casa')
            ->whereNotNull('jog_time_fora')
            ->where(function ($q) {
                $q->whereNull('jog_resultado_casa')->orWhereNull('jog_resultado_fora')
                    ->orWhereNull('jog_rt_casa');
            })
            ->whereDate('jog_data', '<=', now()->toDateString());

        if ($bolId !== null) {
            $datasQuery->where('jog_bol_id', $bolId);
        }

        $datas = $datasQuery
            ->distinct()
            ->orderByDesc('jog_data')
            ->limit(5)
            ->pluck('jog_data');

        foreach ($datas as $data) {
            $dia = Carbon::parse($data)->format('Y-m-d');
            $porData = $this->get("matches/date/{$dia}");
            $matches = array_merge($matches, $this->extractMatchList($porData));
        }

        return $this->dedupeMatches($matches);
    }

    private function extractMatchList(array $response): array
    {
        if (! ($response['success'] ?? false)) {
            return [];
        }

        $data = $response['data'] ?? [];

        if (isset($data['matches']) && is_array($data['matches'])) {
            return $data['matches'];
        }
        if (isset($data['fixtures']) && is_array($data['fixtures'])) {
            return $data['fixtures'];
        }
        if (is_array($data) && array_is_list($data)) {
            return $data;
        }

        return [];
    }

    private function dedupeMatches(array $matches): array
    {
        $seen = [];
        $out = [];

        foreach ($matches as $match) {
            if (! is_array($match)) {
                continue;
            }
            $id = $match['match_id'] ?? $match['id'] ?? null;
            $key = $id ? "id:{$id}" : md5(json_encode([
                $this->teamName($match, 'home'),
                $this->teamName($match, 'away'),
                $match['match_date'] ?? $match['date'] ?? '',
            ]));
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $out[] = $match;
        }

        return $out;
    }

    private function findMatchForGame(array $partidas, string $casaBolao, string $foraBolao): ?array
    {
        foreach ($partidas as $partida) {
            if (! $this->isFinished($partida)) {
                continue;
            }

            $home = $this->normalizeTeamName($this->teamName($partida, 'home'));
            $away = $this->normalizeTeamName($this->teamName($partida, 'away'));
            $casa = $this->normalizeTeamName($casaBolao);
            $fora = $this->normalizeTeamName($foraBolao);

            if ($home === $casa && $away === $fora) {
                $partida['_bolao_swapped'] = false;

                return $partida;
            }
            if ($home === $fora && $away === $casa) {
                $partida['_bolao_swapped'] = true;

                return $partida;
            }
        }

        return null;
    }

    private function isFinished(array $match): bool
    {
        $status = $this->matchStatus($match);

        if ($this->isNotStarted($status)) {
            return false;
        }

        $explicitamenteFinalizado = in_array($status, [
            'finished', 'complete', 'completed', 'ft', 'ended', 'full_time', 'aet', 'pen',
        ], true) || str_contains($status, 'finish');

        if (! $explicitamenteFinalizado) {
            return false;
        }

        return $this->hasReliableFinalScore($match);
    }

    private function matchStatus(array $match): string
    {
        return Str::lower(trim((string) (
            $match['status']
            ?? $match['status_localized']
            ?? $match['state']
            ?? ''
        )));
    }

    private function isNotStarted(string $status): bool
    {
        if ($status === '') {
            return true;
        }

        $naoIniciados = [
            'scheduled', 'not started', 'not_started', 'ns', 'tbd', 'timedefined',
            'upcoming', 'postponed', 'cancelled', 'canceled', 'suspended', 'delayed',
            'abandoned', 'pre', 'preview',
        ];

        foreach ($naoIniciados as $s) {
            if ($status === $s || str_contains($status, $s)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Só aceita placar quando há evidência de jogo encerrado — 0×0 sozinho não basta.
     */
    private function hasReliableFinalScore(array $match): bool
    {
        $home = $this->scoreSide($match, 'home');
        $away = $this->scoreSide($match, 'away');

        if ($home === null || $away === null) {
            return false;
        }

        if ($home !== 0 || $away !== 0) {
            return true;
        }

        return $this->hasProofOfPlayedMatch($match);
    }

    private function hasProofOfPlayedMatch(array $match): bool
    {
        if (! empty($match['winner_text'])) {
            return true;
        }

        if (! empty($match['stats']) && is_array($match['stats'])) {
            return true;
        }

        $score = $match['score'] ?? [];
        if (isset($score['halftime']) || isset($score['second_half']) || isset($score['total_goals'])) {
            return true;
        }

        if (! empty($match['last_updated']) && ! empty($match['match_date'])) {
            try {
                $kickoff = Carbon::parse($match['match_date']);
                $updated = Carbon::parse($match['last_updated']);

                return $updated->greaterThan($kickoff->copy()->addMinutes(90));
            } catch (\Throwable) {
                // ignora datas inválidas
            }
        }

        return false;
    }

    /**
     * @param  array{casa: int, fora: int, vencedor?: string}  $placar
     * @return array{casa: int, fora: int, vencedor?: string}
     */
    private function normalizePlacarParaJogo(array $placar, object $jogo, bool $swapped, ?string $vencedorAnterior): array
    {
        if ($swapped) {
            [$placar['casa'], $placar['fora']] = [$placar['fora'], $placar['casa']];
        }

        if (! empty($placar['vencedor'])) {
            $normV = $this->normalizeTeamName($placar['vencedor']);
            if ($normV === $this->normalizeTeamName($jogo->jog_time_fora)) {
                $placar['vencedor'] = $jogo->jog_time_fora;
            } elseif ($normV === $this->normalizeTeamName($jogo->jog_time_casa)) {
                $placar['vencedor'] = $jogo->jog_time_casa;
            }
        } elseif (
            ($placar['casa'] ?? null) === ($placar['fora'] ?? null)
            && $placar['casa'] !== null
            && empty($placar['vencedor'])
            && $vencedorAnterior
        ) {
            $placar['vencedor'] = $vencedorAnterior;
        }

        return $placar;
    }

    /** Placar dos 90 minutos (sem fallback para placar final). */
    private function extractRegularTimeScore(array $match): ?array
    {
        $enriched = $this->enrichMatchWithDetail($match);

        $fromPeriods = $this->regularTimeScoreFromPeriods($enriched);
        $periodsConfiavel = $fromPeriods !== null
            && ! $this->periodsScoreMayIncludeExtraTime($enriched, $fromPeriods);

        $matchId = $enriched['match_id'] ?? $enriched['id'] ?? $match['match_id'] ?? $match['id'] ?? null;
        if ($matchId) {
            $rt = $this->regularTimeScoreFromEvents((int) $matchId, $enriched);
            if ($rt !== null) {
                if ($periodsConfiavel && (
                    $rt['casa'] !== $fromPeriods['casa'] || $rt['fora'] !== $fromPeriods['fora']
                )) {
                    // Só corrige eventos inflados (ex.: own goal duplicado). Se eventos < períodos,
                    // períodos provavelmente inclui prorrogação — mantém eventos.
                    $rtGols = $rt['casa'] + $rt['fora'];
                    $periodGols = $fromPeriods['casa'] + $fromPeriods['fora'];
                    if ($rtGols > $periodGols
                        || $rt['casa'] > $fromPeriods['casa']
                        || $rt['fora'] > $fromPeriods['fora']) {
                        $rt = $fromPeriods;
                    }
                }

                return $this->attachVencedorMataMata($enriched, $rt);
            }
        }

        if ($periodsConfiavel) {
            return $this->attachVencedorMataMata($enriched, $fromPeriods);
        }

        return null;
    }

    /** Placar final da partida (inclui prorrogação, quando a API informar). */
    private function extractFinalScore(array $match): ?array
    {
        $home = $this->scoreSide($match, 'home');
        $away = $this->scoreSide($match, 'away');

        if ($home === null || $away === null) {
            return null;
        }

        $placar = ['casa' => (int) $home, 'fora' => (int) $away];

        if ($home === $away) {
            $placar = $this->attachVencedorMataMata($match, $placar);
        }

        return $placar;
    }

    /**
     * @param  array{casa: int, fora: int}  $placar
     * @return array{casa: int, fora: int, vencedor?: string}
     */
    private function attachVencedorMataMata(array $match, array $placar): array
    {
        if ($placar['casa'] !== $placar['fora']) {
            return $placar;
        }

        $finalHome = $this->scoreSide($match, 'home');
        $finalAway = $this->scoreSide($match, 'away');

        if ($finalHome !== null && $finalAway !== null
            && ((int) $finalHome !== (int) $placar['casa'] || (int) $finalAway !== (int) $placar['fora'])) {
            if ((int) $finalHome > (int) $finalAway) {
                $placar['vencedor'] = $this->mapTeamToBolao($this->teamName($match, 'home'));
            } elseif ((int) $finalAway > (int) $finalHome) {
                $placar['vencedor'] = $this->mapTeamToBolao($this->teamName($match, 'away'));
            }

            if (! empty($placar['vencedor'])) {
                return $placar;
            }
        }

        $winner = $this->penaltyWinnerForDraw($match, $placar);
        if (! $winner) {
            $winner = $this->penaltyWinner($match);
        }
        if ($winner) {
            $placar['vencedor'] = $this->mapTeamToBolao($winner);
        }

        return $placar;
    }

    /**
     * Fallback quando a API não informa o vencedor de uma disputa de pênaltis:
     * usa o vencedor cadastrado manualmente pelo admin para este jogo específico
     * (jog_pen_vencedor), em vez de um mapa fixo por nome de time.
     *
     * @param  array{casa: int, fora: int, vencedor?: string}  $placar
     * @return array{casa: int, fora: int, vencedor?: string}
     */
    private function aplicarVencedorManual(array $placar, object $jogo): array
    {
        if (($placar['casa'] ?? null) !== ($placar['fora'] ?? null) || ! empty($placar['vencedor'])) {
            return $placar;
        }

        if (! empty($jogo->jog_pen_vencedor)) {
            $placar['vencedor'] = $jogo->jog_pen_vencedor;
        }

        return $placar;
    }

    /** @deprecated Use extractRegularTimeScore() ou extractFinalScore() */
    private function extractScore(array $match): ?array
    {
        return $this->extractRegularTimeScore($match) ?? $this->extractFinalScore($match);
    }

    /**
     * Placar do tempo regulamentar (90 min) via intervalo + 2º tempo da API.
     * Fallback quando eventos não estão disponíveis — pode incluir prorrogação em partidas com ET.
     */
    private function regularTimeScoreFromPeriods(array $match): ?array
    {
        $score = $match['score'] ?? null;
        if (! is_array($score)) {
            return null;
        }

        if (isset($score['halftime']['home'], $score['halftime']['away'], $score['second_half']['home'], $score['second_half']['away'])) {
            $casa = (int) $score['halftime']['home'] + (int) $score['second_half']['home'];
            $fora = (int) $score['halftime']['away'] + (int) $score['second_half']['away'];

            return ['casa' => $casa, 'fora' => $fora];
        }

        if (! isset(
            $score['halftime_home'],
            $score['halftime_away'],
            $score['second_half_home'],
            $score['second_half_away']
        )) {
            return null;
        }

        $casa = (int) $score['halftime_home'] + (int) $score['second_half_home'];
        $fora = (int) $score['halftime_away'] + (int) $score['second_half_away'];

        return ['casa' => $casa, 'fora' => $fora];
    }

    private function enrichMatchWithDetail(array $match): array
    {
        $score = $match['score'] ?? [];
        if (is_array($score) && (
            isset($score['halftime']['home'])
            || isset($score['halftime_home'])
        )) {
            return $match;
        }

        $matchId = $match['match_id'] ?? $match['id'] ?? null;
        if (! $matchId) {
            return $match;
        }

        $detailRes = $this->get("matches/{$matchId}");
        if (! ($detailRes['success'] ?? false)) {
            return $match;
        }

        $detail = $detailRes['data'] ?? [];
        if (! is_array($detail)) {
            return $match;
        }

        return array_replace_recursive($match, $detail);
    }

    /**
     * Placar dos 90 minutos via /matches/{id}/events (gols com minuto <= 90).
     * Gols sem minuto na API são tratados como RT, exceto quando indicam prorrogação.
     */
    private function regularTimeScoreFromEvents(int $matchId, array $match): ?array
    {
        $events = $this->fetchMatchEvents($matchId);
        if ($events === null) {
            return null;
        }

        $timed = ['home' => 0, 'away' => 0];
        $untimed = ['home' => 0, 'away' => 0];
        $vistos = [];

        foreach ($events as $evento) {
            if (($evento['event_type'] ?? '') !== 'goal') {
                continue;
            }

            $lado = $evento['team_side'] ?? '';
            if ($lado !== 'home' && $lado !== 'away') {
                continue;
            }

            $minuto = $evento['minute'] ?? null;
            $temMinuto = $minuto !== null && $minuto !== '' && is_numeric($minuto);

            $playerId = $evento['player']['player_id'] ?? $evento['player']['player_name'] ?? '';
            $ownGoal = $this->isOwnGoalEvent($evento);
            // API duplica o mesmo gol; own goals vêm com team_side casa e fora no mesmo minuto.
            $chave = $temMinuto
                ? ($ownGoal
                    ? ((int) $minuto).'|og|'.$playerId
                    : ((int) $minuto).'|'.$lado)
                : 'u|'.$lado.'|'.$playerId;
            if (isset($vistos[$chave])) {
                continue;
            }
            $vistos[$chave] = true;

            if ($temMinuto && $this->isRegularTimeGoal($evento)) {
                $timed[$lado]++;
            } elseif (! $temMinuto) {
                $untimed[$lado]++;
            }
        }

        $casa = $timed['home'];
        $fora = $timed['away'];

        if ($untimed['home'] + $untimed['away'] > 0) {
            $maxMin = $this->maxTimedGoalMinute($events);
            // Empate com gols nos acréscimos do 2º tempo: gol sem minuto na API = prorrogação.
            $untimedEhProrrogacao = $casa === $fora && $maxMin >= 80;

            if (! $untimedEhProrrogacao) {
                $casa += $untimed['home'];
                $fora += $untimed['away'];
            }
        }

        return ['casa' => $casa, 'fora' => $fora];
    }

    private function isOwnGoalEvent(array $evento): bool
    {
        $detail = Str::lower((string) (
            $evento['detail']
            ?? $evento['raw']['type']
            ?? $evento['raw']['event_type']
            ?? ''
        ));

        return str_contains($detail, 'own goal') || str_contains($detail, 'own_goal');
    }

    /**
     * A API às vezes soma gols da prorrogação em score.second_half.
     * Nesse caso, intervalo+2º tempo == placar final, mas não é o RT de 90 min.
     */
    private function periodsScoreMayIncludeExtraTime(array $match, array $periodRt): bool
    {
        $finalHome = $this->scoreSide($match, 'home');
        $finalAway = $this->scoreSide($match, 'away');

        if ($finalHome === null || $finalAway === null) {
            return false;
        }

        if ((int) $finalHome !== (int) $periodRt['casa'] || (int) $finalAway !== (int) $periodRt['fora']) {
            return false;
        }

        $status = $this->matchStatus($match);
        if (in_array($status, ['aet', 'pen', 'after extra time', 'after_penalties'], true)
            || str_contains($status, 'extra')
            || str_contains($status, 'penalt')) {
            return true;
        }

        $matchId = $match['match_id'] ?? $match['id'] ?? null;

        return $matchId && $this->hasExtraTimeGoalsInEvents((int) $matchId);
    }

    private function hasExtraTimeGoalsInEvents(int $matchId): bool
    {
        $events = $this->fetchMatchEvents($matchId);
        if ($events === null) {
            return false;
        }

        $maxTimed = 0;
        $hasUntimedGoal = false;

        foreach ($events as $evento) {
            if (($evento['event_type'] ?? '') !== 'goal') {
                continue;
            }

            $minuto = $evento['minute'] ?? null;
            if ($minuto !== null && $minuto !== '' && is_numeric($minuto)) {
                if ((int) $minuto > 90) {
                    return true;
                }
                $maxTimed = max($maxTimed, (int) $minuto);
            } else {
                $hasUntimedGoal = true;
            }
        }

        // Gol sem minuto após lances perto dos 90' costuma ser prorrogação (API omite o minuto).
        return $hasUntimedGoal && $maxTimed >= 80;
    }

    /** @param  list<array<string, mixed>>  $events */
    private function maxTimedGoalMinute(array $events): int
    {
        $max = 0;
        foreach ($events as $evento) {
            if (($evento['event_type'] ?? '') !== 'goal') {
                continue;
            }
            $minuto = $evento['minute'] ?? null;
            if ($minuto === null || $minuto === '' || ! is_numeric($minuto)) {
                continue;
            }
            if (! $this->isRegularTimeGoal($evento)) {
                continue;
            }
            $max = max($max, (int) $minuto);
        }

        return $max;
    }

    private function fetchMatchEvents(int $matchId): ?array
    {
        if (array_key_exists($matchId, $this->eventsCache)) {
            return $this->eventsCache[$matchId];
        }

        $res = $this->get("matches/{$matchId}/events");
        if (! ($res['success'] ?? false)) {
            return null;
        }

        $events = $res['data']['events'] ?? [];
        $this->eventsCache[$matchId] = is_array($events) ? $events : [];

        return $this->eventsCache[$matchId];
    }

    /** Gol válido no tempo regulamentar (minuto 1–90, acréscimos inclusos). */
    private function isRegularTimeGoal(array $evento): bool
    {
        $minuto = $evento['minute'] ?? null;
        if ($minuto === null || $minuto === '') {
            return false;
        }

        if (! is_numeric($minuto)) {
            return false;
        }

        $min = (int) $minuto;
        $acrescimo = isset($evento['extra_minute']) && is_numeric($evento['extra_minute'])
            ? (int) $evento['extra_minute']
            : 0;

        // Minuto efetivo no 2º tempo: 90+3 → ainda é tempo regulamentar.
        if ($min <= 45) {
            return $min + $acrescimo <= 45 + 15; // tolerância 1º tempo
        }

        return $min < 90 || ($min === 90 && $acrescimo <= 15);
    }

    /**
     * Vencedor por pênaltis quando o RT empatou e o placar final não mudou na prorrogação.
     */
    private function penaltyWinnerForDraw(array $match, array $rtPlacar): ?string
    {
        $finalHome = $this->scoreSide($match, 'home');
        $finalAway = $this->scoreSide($match, 'away');

        if ($finalHome === null || $finalAway === null) {
            return $this->penaltyWinnerFromEnrichedMatch($match);
        }

        if ((int) $finalHome === (int) $rtPlacar['casa'] && (int) $finalAway === (int) $rtPlacar['fora']) {
            $winner = $this->penaltyWinner($match);
            if ($winner) {
                return $winner;
            }

            return $this->penaltyWinnerFromEnrichedMatch($match);
        }

        return null;
    }

    private function scoreSide(array $match, string $side): ?int
    {
        if (isset($match['score']) && is_array($match['score'])) {
            $nested = $match['score'][$side] ?? null;
            if (is_numeric($nested)) {
                return (int) $nested;
            }
        }

        $keys = $side === 'home'
            ? ['home_score', 'home_goals']
            : ['away_score', 'away_goals'];

        foreach ($keys as $key) {
            if (isset($match[$key]) && is_numeric($match[$key])) {
                return (int) $match[$key];
            }
        }

        $teamKey = $side === 'home' ? 'home_team' : 'away_team';
        if (isset($match[$teamKey]) && is_array($match[$teamKey])) {
            $nested = $match[$teamKey]['score'] ?? $match[$teamKey]['goals'] ?? null;
            if (is_numeric($nested)) {
                return (int) $nested;
            }
        }

        return null;
    }

    private function penaltyWinner(array $match): ?string
    {
        if (isset($match['score']['winner']) && is_string($match['score']['winner'])) {
            $w = Str::lower($match['score']['winner']);
            if ($w === 'home') {
                return $this->teamName($match, 'home');
            }
            if ($w === 'away') {
                return $this->teamName($match, 'away');
            }
        }

        $winnerText = $match['winner_text'] ?? '';
        if (is_string($winnerText) && $winnerText !== '' && ! str_contains(Str::lower($winnerText), 'draw')) {
            $home = $this->teamName($match, 'home');
            $away = $this->teamName($match, 'away');
            if (stripos($winnerText, $home) !== false) {
                return $home;
            }
            if (stripos($winnerText, $away) !== false) {
                return $away;
            }
        }

        $matchId = $match['match_id'] ?? $match['id'] ?? null;
        if ($matchId) {
            $fromEvents = $this->penaltyWinnerFromEvents((int) $matchId, $match);
            if ($fromEvents) {
                return $fromEvents;
            }

            $fromScore = $this->penaltyWinnerFromScore($match);
            if ($fromScore) {
                return $fromScore;
            }
        }

        return null;
    }

    /**
     * Busca detalhes completos da partida e tenta resolver o vencedor do empate.
     */
    private function penaltyWinnerFromEnrichedMatch(array $match): ?string
    {
        $matchId = $match['match_id'] ?? $match['id'] ?? null;
        if (! $matchId) {
            return null;
        }

        $detailRes = $this->get("matches/{$matchId}");
        if (! ($detailRes['success'] ?? false)) {
            return null;
        }

        $detail = $detailRes['data'] ?? [];
        if (! is_array($detail)) {
            return null;
        }

        $merged = array_replace_recursive($match, $detail);

        $winner = $this->penaltyWinner($merged);
        if ($winner) {
            return $winner;
        }

        $fromScore = $this->penaltyWinnerFromScore($merged);
        if ($fromScore) {
            return $fromScore;
        }

        return $this->penaltyWinnerFromEvents((int) $matchId, $merged);
    }

    /**
     * Placar da disputa de pênaltis em campos comuns da API.
     */
    private function penaltyWinnerFromScore(array $match): ?string
    {
        $score = $match['score'] ?? [];
        if (! is_array($score)) {
            return null;
        }

        $pairs = [
            ['penalties_home', 'penalties_away'],
            ['penalty_home', 'penalty_away'],
            ['shootout_home', 'shootout_away'],
            ['pen_home', 'pen_away'],
        ];

        foreach ($pairs as [$homeKey, $awayKey]) {
            $homePen = $score[$homeKey] ?? null;
            $awayPen = $score[$awayKey] ?? null;
            if (is_numeric($homePen) && is_numeric($awayPen) && (int) $homePen !== (int) $awayPen) {
                return $this->teamName($match, (int) $homePen > (int) $awayPen ? 'home' : 'away');
            }
        }

        return null;
    }

    /**
     * Tenta inferir vencedor da disputa de pênaltis pelos eventos da partida.
     */
    private function penaltyWinnerFromEvents(int $matchId, array $match): ?string
    {
        $events = $this->fetchMatchEvents($matchId);
        if ($events === null || $events === []) {
            return null;
        }

        $homePen = 0;
        $awayPen = 0;

        foreach ($events as $evento) {
            $type = Str::lower((string) ($evento['event_type'] ?? $evento['type'] ?? ''));
            $detail = Str::lower((string) ($evento['detail'] ?? $evento['raw']['type'] ?? ''));

            $isPenaltyEvent = str_contains($type, 'penalt')
                || str_contains($type, 'shootout')
                || str_contains($detail, 'penalt')
                || str_contains($detail, 'shootout');

            if (! $isPenaltyEvent) {
                continue;
            }

            $lado = $evento['team_side'] ?? '';
            $scored = ! str_contains($detail, 'miss') && ! str_contains($type, 'miss');

            if ($lado === 'home' && $scored) {
                $homePen++;
            } elseif ($lado === 'away' && $scored) {
                $awayPen++;
            }
        }

        if ($homePen === $awayPen) {
            return null;
        }

        $winnerSide = $homePen > $awayPen ? 'home' : 'away';

        return $this->teamName($match, $winnerSide);
    }

    private function teamName(array $match, string $side): string
    {
        $teamKey = $side === 'home' ? 'home_team' : 'away_team';
        $team = $match[$teamKey] ?? $match["{$side}_team"] ?? null;

        if (is_array($team)) {
            return (string) ($team['team_name'] ?? $team['name'] ?? $team['short_name'] ?? '');
        }

        $flat = $side === 'home'
            ? ($match['home_team_name'] ?? $match['home_name'] ?? null)
            : ($match['away_team_name'] ?? $match['away_name'] ?? null);

        return is_string($flat) ? $flat : '';
    }

    private function mapTeamToBolao(string $apiName): string
    {
        return self::TEAM_ALIASES[$this->teamAsciiKey($apiName)] ?? $apiName;
    }

    private function normalizeTeamName(string $name): string
    {
        $ascii = $this->teamAsciiKey($name);

        if (isset(self::TEAM_ALIASES[$ascii])) {
            return Str::ascii(Str::lower(self::TEAM_ALIASES[$ascii]));
        }

        return $ascii;
    }

    /** Chave normalizada para aliases (API pode usar sufixos como "Islands" ou "National Team"). */
    private function teamAsciiKey(string $name): string
    {
        $ascii = Str::ascii(Str::lower(trim($name)));
        $ascii = preg_replace('/\s+national team$/', '', $ascii) ?? $ascii;
        $ascii = preg_replace('/\s+islands$/', '', $ascii) ?? $ascii;

        return $ascii;
    }
}

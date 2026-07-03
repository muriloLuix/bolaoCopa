<?php

namespace App\Services;

use App\Models\Bolao;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BolaoJogoService
{
    private const FASES_LABEL = [
    'avos16' => 'Oitavas de final',
    'oitavas' => 'Oitavas',
    'quartas' => 'Quartas de final',
    'semifinais' => 'Semifinal',
  ];

  /** @return Collection<int, object> */
  public function jogosAbertosParaPalpite(Bolao $bolao): Collection
  {
    return DB::table('jogos')
      ->where('jog_bol_id', $bolao->bol_id)
      ->whereNotNull('jog_time_casa')
      ->whereNotNull('jog_time_fora')
      ->orderBy('jog_data')
      ->orderBy('jog_ordem')
      ->get()
      ->filter(fn ($jogo) => $this->jogoDisponivelParaPalpite($jogo))
      ->values();
  }

  public function jogoDisponivelParaPalpite(object $jogo): bool
  {
    if (! $jogo->jog_time_casa || ! $jogo->jog_time_fora) {
      return false;
    }

    if ($this->jogoTemResultado($jogo)) {
      return false;
    }

    $kickoff = $this->kickoffEm($jogo);
    if ($kickoff === null) {
      return false;
    }

    return now()->lt($kickoff);
  }

  public function jogoTemResultado(object $jogo): bool
  {
    $casa = $jogo->jog_final_casa ?? $jogo->jog_resultado_casa ?? $jogo->jog_rt_casa;
    $fora = $jogo->jog_final_fora ?? $jogo->jog_resultado_fora ?? $jogo->jog_rt_fora;

    return $casa !== null && $fora !== null;
  }

  public function kickoffEm(object $jogo): ?Carbon
  {
    if (! $jogo->jog_data) {
      return null;
    }

    try {
      $data = Carbon::parse($jogo->jog_data, config('app.timezone'));
    } catch (\Throwable) {
      return null;
    }

    $horario = $jogo->jog_horario;
    if (! $horario || $horario === 'A confirmar') {
      return $data->copy()->endOfDay();
    }

    if (preg_match('/^(\d+)h(\d+)?$/', $horario, $m)) {
      return $data->copy()->setTime((int) $m[1], isset($m[2]) ? (int) $m[2] : 0, 0);
    }

    return $data->copy()->endOfDay();
  }

  public function labelFase(string $fase): string
  {
    return self::FASES_LABEL[$fase] ?? ucfirst($fase);
  }

  public function formatarAgenda(object $jogo): string
  {
    if (! $jogo->jog_data) {
      return '';
    }

    try {
      $data = Carbon::parse($jogo->jog_data)->locale('pt_BR');
    } catch (\Throwable) {
      return '';
    }

    $horario = $jogo->jog_horario && $jogo->jog_horario !== 'A confirmar'
      ? ' · '.$jogo->jog_horario
      : '';

    if ($data->isToday()) {
      return 'Hoje'.$horario;
    }

    return $data->translatedFormat('d M').$horario;
  }
}

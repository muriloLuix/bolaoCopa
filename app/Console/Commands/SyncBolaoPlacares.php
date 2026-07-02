<?php

namespace App\Console\Commands;

use App\Services\FootballdataService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SyncBolaoPlacares extends Command
{
    protected $signature = 'bolao:sync-placares {--force : Ignora o intervalo de 24h}';

    protected $description = 'Sincroniza placares do bolão via Footballdata.io (no máximo 1x a cada 24h).';

    public function handle(FootballdataService $footballdata): int
    {
        $cacheKey = 'bolao.ultimo_sync_placares';

        if (! $this->option('force') && Cache::has($cacheKey)) {
            $this->info('Sync ignorado — última execução há menos de 24h. Use --force para forçar.');

            return self::SUCCESS;
        }

        if (! config('services.footballdata.key')) {
            $this->error('FOOTBALLDATA_KEY não configurada no .env.');

            return self::FAILURE;
        }

        $this->info('Consultando Footballdata.io…');
        $atualizados = $footballdata->syncBolaoResults();

        Cache::put($cacheKey, now()->toIso8601String(), now()->addDay());

        $this->info("Concluído: {$atualizados} jogo(s) atualizado(s).");

        return self::SUCCESS;
    }
}

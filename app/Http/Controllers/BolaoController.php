<?php

namespace App\Http\Controllers;

use App\Models\Bolao;
use App\Services\BolaoDataService;
use App\Services\FootballdataService;
use Illuminate\Support\Facades\Cache;

class BolaoController extends Controller
{
    public function data(string $slug, BolaoDataService $data)
    {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();
        $js = $data->gerarScriptJs($bolao);

        return response($js)->header('Content-Type', 'application/javascript; charset=utf-8');
    }

    public function resultados(string $slug, FootballdataService $footballdata, BolaoDataService $data)
    {
        $bolao = Bolao::query()->where('bol_slug', $slug)->firstOrFail();

        try {
            $this->syncSeNecessario($footballdata, $bolao);
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json($data->montarResultados($bolao), 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function syncSeNecessario(FootballdataService $footballdata, Bolao $bolao): void
    {
        if (! config('services.footballdata.key')) {
            return;
        }

        $cacheKey = 'bolao.ultimo_sync_placares.'.$bolao->bol_id;
        if (Cache::has($cacheKey)) {
            return;
        }

        $footballdata->syncBolaoResults($bolao->bol_id);
        Cache::put($cacheKey, now()->toIso8601String(), now()->addDay());
    }
}

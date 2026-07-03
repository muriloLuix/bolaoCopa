<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jogo extends Model
{
    public const CREATED_AT = 'jog_created_at';

    public const UPDATED_AT = 'jog_updated_at';

    protected $table = 'jogos';

    protected $primaryKey = 'jog_id';

    protected $fillable = [
        'jog_bol_id',
        'jog_chave',
        'jog_fase',
        'jog_ordem',
        'jog_time_casa',
        'jog_time_fora',
        'jog_data',
        'jog_horario',
        'jog_resultado_casa',
        'jog_resultado_fora',
        'jog_resultado_vencedor',
        'jog_rt_casa',
        'jog_rt_fora',
        'jog_rt_vencedor',
        'jog_final_casa',
        'jog_final_fora',
        'jog_final_vencedor',
        'jog_pen_vencedor',
    ];

    public function bolao(): BelongsTo
    {
        return $this->belongsTo(Bolao::class, 'jog_bol_id', 'bol_id');
    }
}

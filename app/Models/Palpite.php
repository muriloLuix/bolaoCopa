<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Palpite extends Model
{
    public const CREATED_AT = 'pal_created_at';

    public const UPDATED_AT = 'pal_updated_at';

    protected $table = 'palpites';

    protected $primaryKey = 'pal_id';

    protected $fillable = [
        'pal_jogo_id',
        'pal_participante_id',
        'pal_casa',
        'pal_fora',
    ];

    public function jogo(): BelongsTo
    {
        return $this->belongsTo(Jogo::class, 'pal_jogo_id', 'jog_id');
    }

    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class, 'pal_participante_id', 'par_id');
    }
}

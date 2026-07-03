<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participante extends Model
{
    public const CREATED_AT = 'par_created_at';

    public const UPDATED_AT = 'par_updated_at';

    protected $table = 'participantes';

    protected $primaryKey = 'par_id';

    protected $fillable = [
        'par_bol_id',
        'par_usu_id',
        'par_nome',
        'par_ordem',
        'par_convidado',
    ];

    protected function casts(): array
    {
        return [
            'par_convidado' => 'boolean',
        ];
    }

    public function bolao(): BelongsTo
    {
        return $this->belongsTo(Bolao::class, 'par_bol_id', 'bol_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'par_usu_id', 'usu_id');
    }

    public function palpites(): HasMany
    {
        return $this->hasMany(Palpite::class, 'pal_participante_id', 'par_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participante extends Model
{
    public const CREATED_AT = 'par_created_at';

    public const UPDATED_AT = 'par_updated_at';

    protected $table = 'participantes';

    protected $primaryKey = 'par_id';

    protected $fillable = [
        'par_user_id',
        'par_nome',
        'par_ordem',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'par_user_id');
    }
}

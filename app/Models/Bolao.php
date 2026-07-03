<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bolao extends Model
{
    public const CREATED_AT = 'bol_created_at';

    public const UPDATED_AT = 'bol_updated_at';

    public const ACESSO_EMPRESA = 'empresa';

    public const ACESSO_LINK = 'link';

    public const ACESSO_PUBLICO = 'publico';

    public const PLACAR_REGULAMENTAR = 'regulamentar';

    public const PLACAR_FINAL = 'final';

    protected $table = 'boloes';

    protected $primaryKey = 'bol_id';

    protected $fillable = [
        'bol_slug',
        'bol_nome',
        'bol_descricao',
        'bol_criador_id',
        'bol_competicao',
        'bol_premio',
        'bol_pts_exato',
        'bol_pts_vencedor',
        'bol_acesso',
        'bol_usuarios_permitidos',
        'bol_config',
        'bol_convidados_sem_conta',
    ];

    protected function casts(): array
    {
        return [
            'bol_usuarios_permitidos' => 'array',
            'bol_config' => 'array',
            'bol_convidados_sem_conta' => 'boolean',
            'bol_pts_exato' => 'integer',
            'bol_pts_vencedor' => 'integer',
        ];
    }

    public function criador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'bol_criador_id', 'usu_id');
    }

    public function participantes(): HasMany
    {
        return $this->hasMany(Participante::class, 'par_bol_id', 'bol_id');
    }

    public function getRouteKeyName(): string
    {
        return 'bol_slug';
    }

    public function urlJogar(): string
    {
        return url('/bolao-'.$this->bol_slug);
    }

    public function urlEditar(): string
    {
        return route('bolao.manage.edit', $this->bol_slug);
    }

    /** @return list<int> */
    public function usuariosPermitidosIds(): array
    {
        $ids = $this->bol_usuarios_permitidos ?? [];

        return array_values(array_unique(array_map('intval', $ids)));
    }

    public function usuarioPodeGerir(?Usuario $usuario): bool
    {
        if (! $usuario) {
            return false;
        }

        if ((int) $this->bol_criador_id === (int) $usuario->usu_id) {
            return true;
        }

        return in_array((int) $usuario->usu_id, $this->usuariosPermitidosIds(), true);
    }

    public function usuarioVeNoPainel(?Usuario $usuario): bool
    {
        if ($this->bol_acesso === self::ACESSO_PUBLICO) {
            return true;
        }

        return $this->usuarioPodeGerir($usuario);
    }

    public function funcionalidadeAtiva(string $chave, bool $default = false): bool
    {
        $config = $this->bol_config ?? [];

        return (bool) ($config[$chave] ?? $default);
    }

    public function placarModo(): string
    {
        $modo = $this->bol_config['placar_modo'] ?? self::PLACAR_REGULAMENTAR;

        return in_array($modo, [self::PLACAR_REGULAMENTAR, self::PLACAR_FINAL], true)
            ? $modo
            : self::PLACAR_REGULAMENTAR;
    }

    public function usaPlacarRegulamentar(): bool
    {
        return $this->placarModo() === self::PLACAR_REGULAMENTAR;
    }
}

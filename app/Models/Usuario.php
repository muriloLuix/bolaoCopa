<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['usu_nome', 'usu_email', 'usu_senha'])]
#[Hidden(['usu_senha', 'usu_remember_token'])]
class Usuario extends Authenticatable
{
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory, Notifiable;

    public const CREATED_AT = 'usu_created_at';

    public const UPDATED_AT = 'usu_updated_at';

    protected $table = 'usuarios';

    protected $primaryKey = 'usu_id';

    protected function casts(): array
    {
        return [
            'usu_email_verificado_em' => 'datetime',
            'usu_senha' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'usu_senha';
    }

    public function getRememberTokenName(): string
    {
        return 'usu_remember_token';
    }

    public function getEmailForPasswordReset(): string
    {
        return (string) $this->usu_email;
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->usu_email_verificado_em !== null;
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'usu_email_verificado_em' => $this->freshTimestamp(),
        ])->save();
    }

    /** @param  \Illuminate\Database\Eloquent\Builder<static>  $query */
    public function scopeWhereEmail($query, string $email): void
    {
        $query->where('usu_email', $email);
    }

    /**
     * Participante do bolão vinculado a esta conta (opcional).
     */
    public function participante(): HasOne
    {
        return $this->hasOne(Participante::class, 'par_usu_id', 'usu_id');
    }

    public function participantes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Participante::class, 'par_usu_id', 'usu_id');
    }

    public function boloesCriados(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Bolao::class, 'bol_criador_id', 'usu_id');
    }

    /**
     * Aliases para compatibilidade com Breeze/views (name, email, password…).
     */
    protected function id(): Attribute
    {
        return Attribute::get(fn () => $this->usu_id);
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->usu_nome);
    }

    protected function email(): Attribute
    {
        return Attribute::get(fn () => $this->usu_email);
    }

    protected function password(): Attribute
    {
        return Attribute::get(fn () => $this->usu_senha);
    }

    protected function emailVerifiedAt(): Attribute
    {
        return Attribute::get(fn () => $this->usu_email_verificado_em);
    }

    protected function rememberToken(): Attribute
    {
        return Attribute::get(fn () => $this->usu_remember_token);
    }
}

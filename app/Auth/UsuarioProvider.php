<?php

namespace App\Auth;

use App\Models\Usuario;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Hashing\Hasher;

/**
 | Provider Eloquent que mapeia credenciais padrão do Laravel (email/password)
 | para as colunas pt-br da tabela usuarios (usu_email / usu_senha).
 */
class UsuarioProvider extends EloquentUserProvider
{
    public function __construct(Hasher $hasher)
    {
        parent::__construct($hasher, Usuario::class);
    }

    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        return parent::retrieveByCredentials($this->mapCredentials($credentials));
    }

    /**
     * @param  array<string, mixed>  $credentials
     * @return array<string, mixed>
     */
    private function mapCredentials(array $credentials): array
    {
        if (array_key_exists('email', $credentials)) {
            $credentials['usu_email'] = $credentials['email'];
            unset($credentials['email']);
        }

        return $credentials;
    }
}

<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'usu_nome' => fake()->name(),
            'usu_email' => fake()->unique()->safeEmail(),
            'usu_email_verificado_em' => now(),
            'usu_senha' => static::$password ??= Hash::make('password'),
            'usu_remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'usu_email_verificado_em' => null,
        ]);
    }
}

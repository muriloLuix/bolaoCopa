<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     | Popula o Bolão da Copa 2026 e um usuário de demonstração (opcional).
     | Participantes do bolão e usuários de auth são entidades separadas;
     | o vínculo par_user_id é opcional e não é feito automaticamente no seed.
     */
    public function run(): void
    {
        $this->call(BolaoCopa2026Seeder::class);

        User::firstOrCreate(
            ['email' => 'demo@pitaquinho.test'],
            [
                'name' => 'Usuário Demo',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );
    }
}

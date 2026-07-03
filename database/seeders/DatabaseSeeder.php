<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Usuario::firstOrCreate(
            ['usu_email' => 'demo@pitaquinho.test'],
            [
                'usu_nome' => 'Usuário Demo',
                'usu_senha' => 'password',
                'usu_email_verificado_em' => now(),
            ]
        );

        $this->call(BolaoCopa2026Seeder::class);
    }
}

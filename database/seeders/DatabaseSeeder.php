<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     | Nesta fase da migração não há tabela de usuários/auth (fora de escopo), então o
     | seed padrão do Laravel (User::factory) foi removido. Apenas populamos o Bolão da
     | Copa 2026 (participantes, jogos, palpites). Placares vêm da Footballdata.io no seed.
     |
     | TODO: quando entrar Auth (Breeze/Fortify/Sanctum), reativar o seed de usuários.
     */
    public function run(): void
    {
        $this->call(BolaoCopa2026Seeder::class);
    }
}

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
            ['usu_email' => 'muriloluiz654@gmail.com'],
            [
                'usu_nome' => 'Murilo Luiz',
                'usu_senha' => 'Mury1204*',
                'usu_email_verificado_em' => now(),
            ]
        );

        $this->call(BolaoCopa2026Seeder::class);
    }
}

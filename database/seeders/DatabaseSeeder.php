<?php

namespace Database\Seeders;

use App\Models\Estabelecimento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            ConfigurationSeeder::class,
        ]);

        Estabelecimento::firstOrCreate(
            ['chave' => 'principal'],
            [
                'nome_fantasia' => config('app.name'),
                'ativo' => true,
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Inicializa os catalogos do Sistema APR.
     */
    public function run(): void
    {
        $this->call([
            CatalogoRiscoSeeder::class,
            CatalogoRiscoAmbientesSenaiSeeder::class,
            CatalogoRiscoComplementarSenaiSeeder::class,
        ]);
    }
}

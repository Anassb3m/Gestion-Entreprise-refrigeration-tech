<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\EmployeSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\ClientSeeder;
use Database\Seeders\TachePlanningSeeder;
use Database\Seeders\FactureSeeder;
use Database\Seeders\FournisseurSeeder;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\ChequeSeeder;
use Database\Seeders\GazoilSeeder;
use Database\Seeders\OperationCaisseSeeder;
use Database\Seeders\TrimestreSeeder;
use Database\Seeders\EncaissementClientSeeder;
use Database\Seeders\RapportSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ClientSeeder::class,
            TrimestreSeeder::class,
            EmployeSeeder::class,
            UserSeeder::class,
            TachePlanningSeeder::class,
            FactureSeeder::class,
            FournisseurSeeder::class,
            ArticleSeeder::class,
            ChequeSeeder::class,
            GazoilSeeder::class,
            OperationCaisseSeeder::class,
            TrimestreSeeder::class, // keep for legacy, but already called above
            EncaissementClientSeeder::class,
            RapportSeeder::class,
        ]);
    }
}

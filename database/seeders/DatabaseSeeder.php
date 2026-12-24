<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Support\CurrentOrganization;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo seeders must not be run in production.');
        }

        $organization = Organization::firstOrCreate(
            ['slug' => 'demo-refrigeration'],
            ['name' => 'Demo Refrigeration']
        );
        app(CurrentOrganization::class)->set($organization);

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

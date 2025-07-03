<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trimestre;

class TrimestreSeeder extends Seeder
{
    public function run(): void
    {
        // Only add if table is empty
        if (Trimestre::count() === 0) {
            Trimestre::create(['nom' => 'T1', 'annee' => 2025, 'numero' => 1]);
            Trimestre::create(['nom' => 'T2', 'annee' => 2025, 'numero' => 2]);
            Trimestre::create(['nom' => 'T3', 'annee' => 2025, 'numero' => 3]);
            Trimestre::create(['nom' => 'T4', 'annee' => 2025, 'numero' => 4]);
        }
    }
}

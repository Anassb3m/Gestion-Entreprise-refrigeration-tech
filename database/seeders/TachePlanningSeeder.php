<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TachePlanning;
use App\Models\Employe;
use Illuminate\Support\Arr;

class TachePlanningSeeder extends Seeder
{
    public function run(): void
    {
        $employes = Employe::all();
        foreach ($employes as $employe) {
            TachePlanning::create([
                'date' => now()->addDays(rand(1, 30)),
                'client' => 'Client ' . rand(1, 5),
                'lieu' => 'Lieu ' . rand(1, 3),
                'technicien' => $employe->nom,
                'tache' => Arr::random(['Installation', 'Maintenance', 'Réparation']),
                'statut' => Arr::random(['En cours', 'Terminé']),
                'employe_id' => $employe->id,
            ]);
        }
    }
}

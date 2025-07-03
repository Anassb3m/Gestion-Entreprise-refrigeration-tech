<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gazoil;
use App\Models\Employe;

class GazoilSeeder extends Seeder
{
    public function run(): void
    {
        $employes = Employe::all();
        foreach ($employes as $employe) {
            Gazoil::create([
                'employe_id' => $employe->id,
                'quantite' => 50,
                'date' => now()->subDays(rand(1, 10)),
                'prix' => 15.5,
                'type' => 'Gasoil 10ppm',
                'vehicule' => 'Vehicule ' . $employe->id,
            ]);
            Gazoil::create([
                'employe_id' => $employe->id,
                'quantite' => 30,
                'date' => now()->subDays(rand(11, 20)),
                'prix' => 16.0,
                'type' => 'Gasoil 50ppm',
                'vehicule' => 'Vehicule ' . ($employe->id + 1),
            ]);
        }
    }
}

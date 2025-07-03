<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rapport;
use App\Models\Employe;

class RapportSeeder extends Seeder
{
    public function run(): void
    {
        $employes = Employe::all();
        foreach ($employes as $employe) {
            $rapports = Rapport::factory()->count(2)->create(['employe_id' => $employe->id]);
            foreach ($rapports as $rapport) {
                $rapport->technicians()->attach($employe->id);
            }
        }
    }
}

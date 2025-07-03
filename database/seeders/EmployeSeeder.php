<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employe;

class EmployeSeeder extends Seeder
{
    public function run(): void
    {
        Employe::create([
            'nom' => 'Ali Ben',
            'fonction' => 'Technicien',
            'salaire' => 5000,
            'salaire_jour' => 200,
            'voiture' => 'Peugeot 208',
            'gazoil' => 0,
            'ropa' => 0,
            'charge_directe' => 0,
            'total' => 0,
        ]);
        Employe::create([
            'nom' => 'Sara El',
            'fonction' => 'Technicien',
            'salaire' => 5200,
            'salaire_jour' => 210,
            'voiture' => 'Renault Clio',
            'gazoil' => 0,
            'ropa' => 0,
            'charge_directe' => 0,
            'total' => 0,
        ]);
        Employe::create([
            'nom' => 'Yassine K',
            'fonction' => 'Technicien',
            'salaire' => 4800,
            'salaire_jour' => 190,
            'voiture' => 'Dacia Logan',
            'gazoil' => 0,
            'ropa' => 0,
            'charge_directe' => 0,
            'total' => 0,
        ]);
        Employe::create([
            'nom' => 'Meryem F',
            'fonction' => 'Technicien',
            'salaire' => 5100,
            'salaire_jour' => 205,
            'voiture' => 'Citroen C3',
            'gazoil' => 0,
            'ropa' => 0,
            'charge_directe' => 0,
            'total' => 0,
        ]);
        Employe::create([
            'nom' => 'Omar T',
            'fonction' => 'Technicien',
            'salaire' => 4950,
            'salaire_jour' => 198,
            'voiture' => 'Ford Fiesta',
            'gazoil' => 0,
            'ropa' => 0,
            'charge_directe' => 0,
            'total' => 0,
        ]);
    }
}

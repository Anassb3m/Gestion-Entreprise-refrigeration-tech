<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fournisseur;

class FournisseurSeeder extends Seeder
{
    public function run(): void
    {
        Fournisseur::create([
            'nom' => 'Fournisseur 1',
            'adresse' => 'Casablanca',
            'telephone' => '0700000001',
        ]);
        Fournisseur::create([
            'nom' => 'Fournisseur 2',
            'adresse' => 'Rabat',
            'telephone' => '0700000002',
        ]);
        Fournisseur::create([
            'nom' => 'Fournisseur 3',
            'adresse' => 'Fès',
            'telephone' => '0700000003',
        ]);
        Fournisseur::create([
            'nom' => 'Fournisseur 4',
            'adresse' => 'Tanger',
            'telephone' => '0700000004',
        ]);
        Fournisseur::create([
            'nom' => 'Fournisseur 5',
            'adresse' => 'Agadir',
            'telephone' => '0700000005',
        ]);
    }
}

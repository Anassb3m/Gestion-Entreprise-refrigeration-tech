<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::create([
            'nom' => 'Société Alpha',
            'adresse' => 'Casablanca',
            'telephone' => '0600000001',
        ]);
        Client::create([
            'nom' => 'Entreprise Beta',
            'adresse' => 'Rabat',
            'telephone' => '0600000002',
        ]);
        Client::create([
            'nom' => 'SARL Gamma',
            'adresse' => 'Fès',
            'telephone' => '0600000003',
        ]);
        Client::create([
            'nom' => 'Client Delta',
            'adresse' => 'Tanger',
            'telephone' => '0600000004',
        ]);
        Client::create([
            'nom' => 'EURL Epsilon',
            'adresse' => 'Agadir',
            'telephone' => '0600000005',
        ]);
    }
}

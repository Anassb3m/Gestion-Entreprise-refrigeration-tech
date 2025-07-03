<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cheque;
use App\Models\Client;

class ChequeSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();
        foreach ($clients as $client) {
            Cheque::create([
                'client_id' => $client->id,
                'montant_debit' => 2000,
                'date' => now()->subDays(rand(1, 10)),
                'banque' => 'BMCE',
                'numero' => 'CHQ' . $client->id . 'A',
                'status' => 'en_attente',
            ]);
            Cheque::create([
                'client_id' => $client->id,
                'montant_debit' => 3500,
                'date' => now()->subDays(rand(11, 20)),
                'banque' => 'CIH',
                'numero' => 'CHQ' . $client->id . 'B',
                'status' => 'payée',
            ]);
        }
    }
}

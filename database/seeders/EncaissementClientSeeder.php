<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EncaissementClient;
use App\Models\Client;

class EncaissementClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();
        foreach ($clients as $client) {
            EncaissementClient::factory()->count(2)->create(['client_id' => $client->id]);
        }
    }
}

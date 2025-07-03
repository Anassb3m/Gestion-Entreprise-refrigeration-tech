<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OperationCaisse;

class OperationCaisseSeeder extends Seeder
{
    public function run(): void
    {
        OperationCaisse::factory()->count(5)->create();
    }
}

<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facture;
use App\Models\Trimestre;
use App\Models\FactureProduct;

class FactureSeeder extends Seeder
{
    public function run(): void
    {
        $trimestres = Trimestre::all();
        foreach (range(1, 10) as $i) {
            $facture = Facture::factory()->create([
                'trimestre_id' => $trimestres->random()->id,
            ]);
            $total = 0;
            foreach (range(1, rand(2, 5)) as $j) {
                $product = FactureProduct::factory()->make();
                $product->facture_id = $facture->id;
                $product->save();
                $total += $product->quantite * $product->prix_unitaire;
            }
            $facture->update(['total' => $total]);
        }
    }
}

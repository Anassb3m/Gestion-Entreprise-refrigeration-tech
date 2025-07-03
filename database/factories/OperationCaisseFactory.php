<?php
namespace Database\Factories;

use App\Models\OperationCaisse;
use Illuminate\Database\Eloquent\Factories\Factory;

class OperationCaisseFactory extends Factory
{
    protected $model = OperationCaisse::class;

    public function definition(): array
    {
        return [
            'date' => $this->faker->date(),
            'montant' => $this->faker->randomFloat(2, 100, 10000),
            'type' => $this->faker->randomElement(['credit', 'debit']),
            'description' => $this->faker->sentence(),
            'mode_paiement' => $this->faker->randomElement(['Espèce', 'Chèque', 'Virement']),
            'categorie' => $this->faker->word(),
            'responsable' => $this->faker->name(),
        ];
    }
}

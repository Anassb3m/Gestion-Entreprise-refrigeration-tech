<?php
namespace Database\Factories;

use App\Models\BonCommandeProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

class BonCommandeProductFactory extends Factory
{
    protected $model = BonCommandeProduct::class;

    public function definition(): array
    {
        return [
            'reference' => $this->faker->bothify('REF-####'),
            'designation' => $this->faker->words(3, true),
            'unite' => $this->faker->randomElement(['U', 'Kg', 'L']),
            'quantite' => $this->faker->numberBetween(1, 10),
            'prix_unitaire' => $this->faker->randomFloat(2, 100, 1000),
        ];
    }
}

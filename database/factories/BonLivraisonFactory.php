<?php
namespace Database\Factories;

use App\Models\BonLivraison;
use Illuminate\Database\Eloquent\Factories\Factory;

class BonLivraisonFactory extends Factory
{
    protected $model = BonLivraison::class;

    public function definition(): array
    {
        return [
            'trimestre_id' => 1, // Should be set in seeder
            'date' => $this->faker->date(),
            'nom_client' => $this->faker->company(),
            'adresse_client' => $this->faker->address(),
            'ice_client' => $this->faker->numerify('00###########'),
            'total' => $this->faker->randomFloat(2, 1000, 5000),
            'numero' => 'BL' . $this->faker->unique()->numerify('2025####'),
        ];
    }
}

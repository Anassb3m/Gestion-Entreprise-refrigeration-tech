<?php
namespace Database\Factories;

use App\Models\Devis;
use Illuminate\Database\Eloquent\Factories\Factory;

class DevisFactory extends Factory
{
    protected $model = Devis::class;

    public function definition(): array
    {
        return [
            'trimestre_id' => 1, // Should be set in seeder
            'date' => $this->faker->date(),
            'nom_client' => $this->faker->company(),
            'adresse_client' => $this->faker->address(),
            'ice_client' => $this->faker->numerify('00###########'),
            'total' => $this->faker->randomFloat(2, 1000, 5000),
            'numero' => 'D' . $this->faker->unique()->numerify('2025####'),
        ];
    }
}

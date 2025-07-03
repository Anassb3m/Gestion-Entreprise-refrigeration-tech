<?php
namespace Database\Factories;

use App\Models\Rapport;
use Illuminate\Database\Eloquent\Factories\Factory;

class RapportFactory extends Factory
{
    protected $model = Rapport::class;

    public function definition(): array
    {
        return [
            'start_date' => $this->faker->dateTime(),
            'reason' => $this->faker->sentence(),
            'description' => $this->faker->sentence(),
            'employe_id' => 1,
            'client_id' => \App\Models\Client::query()->inRandomOrder()->first()?->id ?? 1,
            'created_by' => 1,
        ];
    }
}

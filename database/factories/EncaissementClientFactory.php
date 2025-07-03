<?php
namespace Database\Factories;

use App\Models\EncaissementClient;
use Illuminate\Database\Eloquent\Factories\Factory;

class EncaissementClientFactory extends Factory
{
    protected $model = EncaissementClient::class;

    public function definition(): array
    {
        return [
            'categorie_tier' => $this->faker->word(),
            'numero_cheque' => $this->faker->bothify('CHQ####'),
            'date' => $this->faker->date(),
            'description' => $this->faker->sentence(),
            'facture_associee' => $this->faker->bothify('FAC###'),
            'montant_debit' => $this->faker->randomFloat(2, 100, 10000),
            'encaisse_par' => $this->faker->name(),
            'regle' => $this->faker->boolean(),
            'client_id' => \App\Models\Client::query()->inRandomOrder()->first()?->id ?? 1,
        ];
    }
}

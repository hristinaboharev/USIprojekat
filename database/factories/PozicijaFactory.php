<?php

namespace Database\Factories;

use App\Models\Pozicija;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class PozicijaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Pozicija::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'NazivPozicije' => fake()->word(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Gost;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class GostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Gost::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Ime' => fake()->word(),
            'Prezime' => fake()->word(),
            'Email' => fake()->word(),
        ];
    }
}

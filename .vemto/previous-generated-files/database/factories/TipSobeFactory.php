<?php

namespace Database\Factories;

use App\Models\TipSobe;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class TipSobeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = TipSobe::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'TipSobe' => fake()->word(),
        ];
    }
}

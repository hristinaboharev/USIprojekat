<?php

namespace Database\Factories;

use App\Models\Soba;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class SobaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Soba::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Cena' => fake()->word(),
            'tip_sobe_id' => \App\Models\TipSobe::factory(),
        ];
    }
}

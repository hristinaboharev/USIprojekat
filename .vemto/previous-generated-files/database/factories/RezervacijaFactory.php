<?php

namespace Database\Factories;

use App\Models\Rezervacija;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class RezervacijaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Rezervacija::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'DatumPrijave' => fake()->word(),
            'DatumOdjave' => fake()->word(),
            'Status' => fake()->word(),
            'gost_id' => \App\Models\Gost::factory(),
            'soba_id' => \App\Models\Soba::factory(),
            'zaposleni_id' => \App\Models\Zaposleni::factory(),
        ];
    }
}

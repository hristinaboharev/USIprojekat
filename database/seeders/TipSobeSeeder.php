<?php

namespace Database\Seeders;

use App\Models\TipSobe;
use Illuminate\Database\Seeder;

class TipSobeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipSobe::factory()
            ->count(5)
            ->create();
    }
}

<?php

namespace Database\Seeders;

use App\Models\Pozicija;
use Illuminate\Database\Seeder;

class PozicijaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pozicija::factory()
            ->count(5)
            ->create();
    }
}

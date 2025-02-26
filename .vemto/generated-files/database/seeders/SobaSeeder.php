<?php

namespace Database\Seeders;

use App\Models\Soba;
use Illuminate\Database\Seeder;

class SobaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Soba::factory()
            ->count(5)
            ->create();
    }
}

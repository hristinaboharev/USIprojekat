<?php

namespace Database\Seeders;

use App\Models\Gost;
use Illuminate\Database\Seeder;

class GostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gost::factory()
            ->count(5)
            ->create();
    }
}

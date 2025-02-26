<?php

namespace Database\Seeders;

use App\Models\Soba;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SobaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Soba::factory()
        //     ->count(5)
        //     ->create();

        DB::table('Soba')->insert([
            ['Cena' => 101, 'tip_sobe_id' => 1],
            ['Cena' => 102, 'tip_sobe_id' => 1],
            ['Cena' => 103, 'tip_sobe_id' => 1],
            ['Cena' => 104, 'tip_sobe_id' => 1],
            ['Cena' => 202, 'tip_sobe_id' => 2],
            ['Cena' => 301, 'tip_sobe_id' => 3],
            ['Cena' => 302, 'tip_sobe_id' => 3],
            ['Cena' => 303, 'tip_sobe_id' => 3],
            ['Cena' => 401, 'tip_sobe_id' => 4],
        ]);
    }
}

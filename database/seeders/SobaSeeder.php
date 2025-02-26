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
            ['SobaId' => 101,'Cena'=> 5300.00, 'tip_sobe_id' => 1],
            ['SobaId' => 102,'Cena'=> 5300.00, 'tip_sobe_id' => 1],
            ['SobaId' => 103, 'Cena'=> 5300.00,'tip_sobe_id' => 1],
            ['SobaId' => 104, 'Cena'=> 5300.00,'tip_sobe_id' => 1],
            ['SobaId' => 202, 'Cena'=> 4500.00,'tip_sobe_id' => 2],
            ['SobaId' => 301, 'Cena'=> 3000.00,'tip_sobe_id' => 3],
            ['SobaId' => 302, 'Cena'=> 3000.00,'tip_sobe_id' => 3],
            ['SobaId' => 303, 'Cena'=> 3000.00,'tip_sobe_id' => 3],
            ['SobaId' => 401,'Cena'=> 6000.00, 'tip_sobe_id' => 4],
        ]);
    }
}

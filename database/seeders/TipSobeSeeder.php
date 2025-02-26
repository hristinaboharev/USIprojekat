<?php

namespace Database\Seeders;

use App\Models\TipSobe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipSobeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // TipSobe::factory()
        //     ->count(5)
        //     ->create();

        DB::table('TipSobe')->insert([
            ['TipSobe' => 'Jednokrevetna'],
            ['TipSobe' => 'Dvokrevetna'],
            ['TipSobe' => 'Trokrevetna'],
            ['TipSobe' => 'Apartman'],
        ]);
    }
}

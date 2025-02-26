<?php

namespace Database\Seeders;

use App\Models\Pozicija;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PozicijaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('Pozicija')->insert([
            ['NazivPozicije' => 'Recepcioner'],
            ['NazivPozicije' => 'Administrator'],
        ]);
    }
}

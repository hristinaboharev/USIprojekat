<?php

namespace Database\Seeders;

use App\Models\Zaposleni;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZaposleniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Zaposleni::factory()
        //     ->count(5)
        //     ->create();

        DB::table('Zaposleni')->insert([
            ['Ime' => 'Ana', 'Prezime' => 'Petrović', 'pozicija_id' => 1],
            ['Ime' => 'Marko', 'Prezime' => 'Jovanović', 'pozicija_id' => 1],
            ['Ime' => 'Ivana', 'Prezime' => 'Nikolić', 'pozicija_id' => 1],
            ['Ime' => 'Nikola', 'Prezime' => 'Radovanović', 'pozicija_id' => 2],
        ]);
    }
}

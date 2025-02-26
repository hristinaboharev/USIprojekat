<?php

namespace Database\Seeders;

use App\Models\Soba;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZaposleniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Soba::factory()
        //     ->count(5)
        //     ->create();

        DB::table('Zaposleni')->insert([
            ['Ime' => 'Ana', 'Prezime' => 'Petrović','Password'=> '12345', 'pozicija_id' => 1],
            ['Ime' => 'Marko', 'Prezime' => 'Jovanović','Password'=> '12345', 'pozicija_id' => 1],
            ['Ime' => 'Ivana', 'Prezime' => 'Nikolić', 'Password'=> '12345','pozicija_id' => 1],
            ['Ime' => 'Nikola', 'Prezime' => 'Radovanović','Password'=> '12345', 'pozicija_id' => 1],
        ]);
    }
}

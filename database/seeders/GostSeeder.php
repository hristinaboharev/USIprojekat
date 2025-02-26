<?php

namespace Database\Seeders;

use App\Models\Gost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gost::factory()
        //     ->count(5)
        //     ->create();
        DB::table('Gost')->insert([
            ['Ime' => 'Jovana', 'Prezime' => 'Mitić', 'Email' => 'jovana.mitic@email.com'],
            ['Ime' => 'Nikola', 'Prezime' => 'Marković', 'Email' => 'nikola.markovic@email.com'],
            ['Ime' => 'Maja', 'Prezime' => 'Jovanović', 'Email' => 'maja.jovanovic@email.com'],
            ['Ime' => 'Luka', 'Prezime' => 'Stefanović', 'Email' => 'luka.stefanovic@email.com'],
            ['Ime' => 'Milica', 'Prezime' => 'Petrović', 'Email' => 'sara.petrovic@email.com'],
        ]);
        
    }
}

<?php

namespace Database\Seeders;

use App\Models\Rezervacija;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RezervacijaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('Rezervacija')->insert([
            [
                'DatumPrijave' => '2025-03-01 14:00:00', // 1. mart 2025. u 14:00
                'DatumOdjave' => '2025-03-05 12:00:00', // 5. mart 2025. u 12:00
                // 'Status' => 1,
                'gost_id' => 1,
                'soba_id' => 101,
                'zaposleni_id' => 3
            ],
            [
                'DatumPrijave' => '2025-03-02 15:00:00', // 2. mart 2025. u 15:00
                'DatumOdjave' => '2025-03-06 11:00:00', // 6. mart 2025. u 11:00
                // 'Status' => 1,
                'gost_id' => 2,
                'soba_id' => 101,
                'zaposleni_id' => 2
            ],
            [
                'DatumPrijave' => '2025-03-03 16:00:00', // 3. mart 2025. u 16:00
                'DatumOdjave' => '2025-03-07 10:00:00', // 7. mart 2025. u 10:00
                // 'Status' => 2,
                'gost_id' => 3,
                'soba_id' => 202,
                'zaposleni_id' => 2
            ],
            [
                'DatumPrijave' => '2025-03-04 12:00:00', // 4. mart 2025. u 12:00
                'DatumOdjave' => '2025-03-08 09:00:00', // 8. mart 2025. u 09:00
                // 'Status' => 1,
                'gost_id' => 4,
                'soba_id' => 202,
                'zaposleni_id' => 1
            ],
            [
                'DatumPrijave' => '2025-03-05 13:00:00', // 5. mart 2025. u 13:00
                'DatumOdjave' => '2025-03-09 15:00:00', // 9. mart 2025. u 15:00
                // 'Status' => 1,
                'gost_id' => 5,
                'soba_id' => 401,
                'zaposleni_id' => 1
            ]
        ]);
    }
}

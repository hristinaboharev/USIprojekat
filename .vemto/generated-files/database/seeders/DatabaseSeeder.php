<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()
            ->count(1)
            ->create([
                'email' => 'admin@admin.com',
                'password' => \Hash::make('admin'),
            ]);

        $this->call(ZaposleniSeeder::class);
        $this->call(ZaposleniSeeder::class);
        $this->call(PozicijaSeeder::class);
        $this->call(TipSobeSeeder::class);
        $this->call(SobaSeeder::class);
        $this->call(GostSeeder::class);
        $this->call(RezervacijaSeeder::class);
    }
}

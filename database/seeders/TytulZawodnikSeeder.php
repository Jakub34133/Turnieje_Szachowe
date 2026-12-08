<?php

namespace Database\Seeders;

use App\Models\Tytul;
use App\Models\TytulZawodnik;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TytulZawodnikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $zawodnikId = User::query()
            ->where('email', 'kuba@turnieje.pl')
            ->firstOrFail()
            ->getKey();

        $piataKatId = Tytul::query()
            ->where('oznaczenie', 'V')
            ->firstOrFail()
            ->getKey();

        $czwartaKatId = Tytul::query()
            ->where('oznaczenie', 'IV')
            ->firstOrFail()
            ->getKey();

        $trzeciaKatId = Tytul::query()
            ->where('oznaczenie', 'III')
            ->firstOrFail()
            ->getKey();


        TytulZawodnik::create([
            'zawodnik_id' => $zawodnikId,
            'tytul_id' => $piataKatId,
            'data_nadania' => '2024-01-01'
        ]);

        TytulZawodnik::create([
            'zawodnik_id' => $zawodnikId,
            'tytul_id' => $czwartaKatId,
            'data_nadania' => '2025-01-01'
        ]);

        TytulZawodnik::create([
            'zawodnik_id' => $zawodnikId,
            'tytul_id' => $trzeciaKatId,
            'data_nadania' => '2026-01-01'
        ]);
    }
}

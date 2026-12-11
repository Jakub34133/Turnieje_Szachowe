<?php

namespace Database\Seeders;

use App\Enums\TytulTypEnum;
use App\Models\Tytul;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TytulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategoria V
        Tytul::create(
            [
                'nazwa' => 'kategoria piąta',
                'oznaczenie' => 'V',
                'typ' => TytulTypEnum::KategoriaOkregowa,
                'norma_kobiet' => 1100,
                'norma_mezczyzn' => 1200
            ]
        );

        // Kategoria IV
        Tytul::create(
            [
                'nazwa' => 'kategoria czwarta',
                'oznaczenie' => 'IV',
                'typ' => TytulTypEnum::KategoriaOkregowa,
                'norma_kobiet' => 1250,
                'norma_mezczyzn' => 1400
            ]
        );

        // Kategoria III
        Tytul::create(
            [
                'nazwa' => 'kategoria trzecia',
                'oznaczenie' => 'III',
                'typ' => TytulTypEnum::KategoriaOkregowa,
                'norma_kobiet' => 1400,
                'norma_mezczyzn' => 1600
            ]
        );

        // Kategoria II
        Tytul::create(
            [
                'nazwa' => 'kategoria druga',
                'oznaczenie' => 'II',
                'typ' => TytulTypEnum::KategoriaOkregowa,
                'norma_kobiet' => 1600,
                'norma_mezczyzn' => 1800
            ]
        );

        // Kategoria I
        Tytul::create(
            [
                'nazwa' => 'kategoria pierwsza',
                'oznaczenie' => 'I',
                'typ' => TytulTypEnum::KategoriaCentralna,
                'norma_kobiet' => 1800,
                'norma_mezczyzn' => 2000
            ]
        );

        // Kategoria k
        Tytul::create(
            [
                'nazwa' => 'kandydat na mistrza krajowego',
                'oznaczenie' => 'k',
                'typ' => TytulTypEnum::KategoriaCentralna,
                'norma_kobiet' => 2000,
                'norma_mezczyzn' => 2200
            ]
        );

        // Kategoria m
        Tytul::create(
            [
                'nazwa' => 'mistrz krajowy',
                'oznaczenie' => 'm',
                'typ' => TytulTypEnum::KategoriaCentralna,
                'norma_kobiet' => 2200,
                'norma_mezczyzn' => 2400
            ]
        );

        // Tytul WCM
        Tytul::create(
            [
                'nazwa' => 'kandydatka na mistrzynię FIDE',
                'oznaczenie' => 'WCM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => 2000,
                'norma_mezczyzn' => null
            ]
        );

        // Tytul CM
        Tytul::create(
            [
                'nazwa' => 'kandydat na mistrza FIDE',
                'oznaczenie' => 'CM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => null,
                'norma_mezczyzn' => 2200
            ]
        );

        // Tytul WFM
        Tytul::create(
            [
                'nazwa' => 'mistrzyni FIDE',
                'oznaczenie' => 'WFM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => 2100,
                'norma_mezczyzn' => null
            ]
        );

        // Tytul FM
        Tytul::create(
            [
                'nazwa' => 'mistrz FIDE',
                'oznaczenie' => 'FM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => null,
                'norma_mezczyzn' => 2300
            ]
        );

        // Tytul WIM
        Tytul::create(
            [
                'nazwa' => 'mistrzyni międzynarodowa',
                'oznaczenie' => 'WIM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => 2200,
                'norma_mezczyzn' => null
            ]
        );

        // Tytul IM
        Tytul::create(
            [
                'nazwa' => 'mistrz międzynarodowy',
                'oznaczenie' => 'IM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => null,
                'norma_mezczyzn' => 2400
            ]
        );

        // Tytul WGM
        Tytul::create(
            [
                'nazwa' => 'arcymistrzyni',
                'oznaczenie' => 'WGM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => 2300,
                'norma_mezczyzn' => null
            ]
        );

        // Tytul GM
        Tytul::create(
            [
                'nazwa' => 'arcymistrz',
                'oznaczenie' => 'GM',
                'typ' => TytulTypEnum::TytulMiedzynarodowy,
                'norma_kobiet' => null,
                'norma_mezczyzn' => 2500
            ]
        );
    }
}

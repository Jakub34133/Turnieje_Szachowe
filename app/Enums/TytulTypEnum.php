<?php

namespace App\Enums;

enum TytulTypEnum: string
{
    case KategoriaOkregowa = 'Kategoria okręgowa';
    case KategoriaCentralna = 'Kategoria centralna';
    case TytulMiedzynarodowy = 'Tytuł międzynarodowy';

    public function label(): string
    {
        return match ($this) {
            self::KategoriaOkregowa => 'Kategoria okręgowa',
            self::KategoriaCentralna => 'Kategoria centralna',
            self::TytulMiedzynarodowy => 'Tytuł międzynarodowy',
        };
    }
}

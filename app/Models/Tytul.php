<?php

namespace App\Models;

use App\Enums\TytulTypEnum;
use Illuminate\Database\Eloquent\Model;

class Tytul extends Model
{
    protected $table = "tytuly";
    protected $fillable = [
        'nazwa',
        'oznaczenie',
        'typ',
        'norma_kobiet',
        'norma_mezczyzn'
    ];

    protected function casts(): array
    {
        return [
            'typ' => TytulTypEnum::class,
        ];
    }

    public function zawodnicy()
    {
        return $this->belongsToMany(User::class, 'tytul_zawodnik', 'tytul_id', 'zawodnik_id')
            ->using(TytulZawodnik::class)
            ->withPivot('data_nadania')
            ->withTimestamps();
    }
}

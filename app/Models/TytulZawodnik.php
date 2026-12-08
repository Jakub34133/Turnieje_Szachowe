<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TytulZawodnik extends Pivot
{
    protected $table = "tytul_zawodnik";
    public $incrementing = true;

    protected $fillable = [
        'zawodnik_id',
        'tytul_id',
        'data_nadania',
    ];

    protected function casts(): array
    {
        return [
            'data_nadania' => 'date',
        ];
    }

    public function zawodnik()
    {
        return $this->belongsTo(User::class, 'zawodnik_id');
    }

    public function tytul() {
        return $this->belongsTo(Tytul::class, 'tytul_id');
    }
    
}

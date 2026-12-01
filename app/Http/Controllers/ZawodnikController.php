<?php

namespace App\Http\Controllers;

use App\Enums\RundaStatus;
use App\Models\Runda;
use App\Models\Turniej;
use App\Models\TurniejZawodnik;
use App\Models\TurniejZawodnikHistoria;
use App\Models\Tytul;
use App\Models\User;
use Illuminate\Http\Request;

class ZawodnikController extends Controller
{

    /**
     * Widok publicznych danych zawodnika (Profil)
     */
    public function show(Request $request, User $zawodnik)
    {

        $tytul_top = Tytul::where('zawodnik_id', $zawodnik->id)
            ->orderBy('data_nadania', 'desc')->first();

        return view('zawodnicy.show', [
            'zawodnik' => $zawodnik,
            'tytul_top' => $tytul_top,
        ]);
    }
}

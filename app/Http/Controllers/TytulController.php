<?php

namespace App\Http\Controllers;

use App\Models\Tytul;
use App\Models\User;
use Illuminate\Http\Request;

class TytulController extends Controller
{
    /**
     * Widok poszczególnych tytułów zawodnika
     */
    public function index(User $zawodnik)
    {
        $tytuly = $zawodnik->tytuly()
            ->orderByPivot('data_nadania', 'desc')
            ->get();

        return view('tytuly.index', [
            'tytuly' => $tytuly,
            'zawodnik' => $zawodnik
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Tytul $tytul)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tytul $tytul)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tytul $tytul)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tytul $tytul)
    {
        //
    }
}

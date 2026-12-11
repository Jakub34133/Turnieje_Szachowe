<?php

namespace App\Http\Controllers;

use App\Enums\RodzajSzachow;
use App\Enums\RundaStatus;
use App\Models\Runda;
use App\Models\Turniej;
use App\Models\TurniejStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TurniejController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $turnieje = Turniej::query()
            ->when($request->filled('nazwa'), function ($query) use ($request) {
                $query->where('nazwa', 'like', '%'.$request->input('nazwa').'%');
            })
            ->when($request->filled('status_id'), function ($query) use ($request) {
                $query->where('status_id', $request->input('status_id'));
            })
            ->orderBy('data_rozpoczecia', 'desc')
            ->get();

        $turniej_statusy = TurniejStatus::all();

        return view('turnieje.index', [
            'turnieje' => $turnieje,
            'turniej_statusy' => $turniej_statusy,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Turniej::class);

        $turniej_statusy = TurniejStatus::all();

        return view('turnieje.create', [
            'turniej_statusy' => $turniej_statusy,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Turniej::class);

        // dodanie danych z formularza
        $validatedData = $request->validate([
            'nazwa' => 'required|string|max:255',
            'miejsce' => 'required|string|max:255',
            'data_rozpoczecia' => 'required|date',
            'data_zakonczenia' => 'required|date|after_or_equal:data_rozpoczecia',
            'liczba_rund' => 'required|integer|min:1',
            'limit_zawodnikow' => 'required|integer|min:1',
            'tempo_gry' => 'required|string|max:50',
            'rodzaj_szachow' => ['required', Rule::enum(RodzajSzachow::class)],
            'status_id' => 'required|integer|exists:turniej_statusy,id',
            'limit_plec' => 'nullable|in:M,K',
            'limit_wiek_od' => [
                'nullable',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    $limitWiekDo = $request->input('limit_wiek_do');
                    if ($value !== null && $limitWiekDo !== null && (int) $value > (int) $limitWiekDo) {
                        $fail('Minimalny wiek nie może być większy od maksymalnego.');
                    }
                },
            ],
            'limit_wiek_do' => 'nullable|integer|min:1',
            'limit_ranking_od' => [
                'nullable',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    $limitRankingDo = $request->input('limit_ranking_do');
                    if ($value !== null && $limitRankingDo !== null && (int) $value > (int) $limitRankingDo) {
                        $fail('Ranking minimalny nie może być większy od rankingu maksymalnego.');
                    }
                },
            ],
            'limit_ranking_do' => 'nullable|integer|min:0',
            'limit_klub' => 'required|boolean',
            'zgloszony_do_pzszach' => 'required|boolean',
            'zgloszony_do_fide' => 'required|boolean',
            'opis' => 'nullable|string',
            'komunikat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        unset($validatedData['komunikat']);

        if ($request->hasFile('komunikat')) {
            $file = $request->file('komunikat');
            $originalName = $file->getClientOriginalName();
            $safeName = Str::uuid().'_'.Str::slug(pathinfo($originalName, PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $filePath = $file->storeAs('komunikaty', $safeName, 'public');

            if ($filePath === false) {
                throw new \RuntimeException('Nie udało się zapisać komunikatu turnieju.');
            }

            $validatedData['komunikat_path'] = $filePath;
        }

        // dodanie pozostałych danych autoamtycznie
        $validatedData['organizator_id'] = auth()->id();
        // $validatedData['status_id'] = 1; // domyślnie ustawiamy status na "Planowany"
        $validatedData['liczba_zawodnikow'] = 0; // na początku nie ma zawodników

        $turniej = DB::transaction(function () use ($validatedData) {
            $turniej = Turniej::create($validatedData);

            for ($numer = 1; $numer <= $turniej->liczba_rund; $numer++) {
                $turniej->rundy()->create([
                    'numer' => $numer,
                    'status' => RundaStatus::NieRozpoczeta,
                ]);
            }

            return $turniej;
        });

        return redirect()->route('turnieje.index')->with('success', 'Turniej został utworzony pomyślnie.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Turniej $turniej)
    {
        $limit_plec = $turniej->limit_plec == null || $turniej->limit_plec == auth()->user()?->plec;
        $limit_klub = $turniej->limit_klub == auth()->user()?->klubowicz;
        
        // Wiek rocznikowy - okreslany na 1 stycznia roku którego odbywa się turniej
        $limit_wiek = false;
        $dataUrodzenia = auth()->user()?->data_urodzenia;
        $wiekRocznikowy = $dataUrodzenia ? $turniej->data_rozpoczecia->year - $dataUrodzenia->year : null;
        $min = $turniej->limit_wiek_od;
        $max = $turniej->limit_wiek_do;
        $spelniaMin = $min == null || ($min != null && $wiekRocznikowy >= $min);
        $spelniaMax = $max == null || ($max != null && $wiekRocznikowy <= $max);
        if($spelniaMin && $spelniaMax) 
        {
            $limit_wiek = true;
        }
        
        $limit_ranking = false;
        $min = $turniej->limit_ranking_od;
        $max = $turniej->limit_ranking_do;
        if(!$turniej->zgloszony_do_fide) {
            $spelniaMin = $min == null || ($min != null && auth()->user()?->pzszach_ranking >= $min);
            $spelniaMax = $max == null || ($max != null && auth()->user()?->pzszach_ranking <= $max);
            if($spelniaMin && $spelniaMax) 
            {
                $limit_ranking = true;
            }
        } else if($turniej->rodzaj_szachow === RodzajSzachow::Klasyczne) {
            $spelniaMin = $min == null || ($min != null && auth()->user()?->fide_ranking_klasyczny >= $min);
            $spelniaMax = $max == null || ($max != null && auth()->user()?->fide_ranking_klasyczny <= $max);
            if($spelniaMin && $spelniaMax) 
            {
                $limit_ranking = true;
            }
        } else if($turniej->rodzaj_szachow === RodzajSzachow::Szybkie) {
            $spelniaMin = $min == null || ($min != null && auth()->user()?->fide_ranking_szybkie >= $min);
            $spelniaMax = $max == null || ($max != null && auth()->user()?->fide_ranking_szybkie <= $max);
            if($spelniaMin && $spelniaMax) 
            {
                $limit_ranking = true;
            }
        } else if($turniej->rodzaj_szachow === RodzajSzachow::Błyskawiczne) {
            $spelniaMin = $min == null || ($min != null && auth()->user()?->fide_ranking_blyskawiczne >= $min);
            $spelniaMax = $max == null || ($max != null && auth()->user()?->fide_ranking_blyskawiczne <= $max);
            if($spelniaMin && $spelniaMax) 
            {
                $limit_ranking = true;
            }
        }

        $limit_zawodnikow = $turniej->liczba_zawodnikow < $turniej->limit_zawodnikow;


        $ograniczenia = [
            'limit_plec' => $limit_plec,
            'limit_klub' => $limit_klub,
            'limit_ranking' => $limit_ranking,
            'limit_wiek' => $limit_wiek,
            'limit_zawodnikow' => $limit_zawodnikow
        ];

        $ograniczeniaTrue = true;
        foreach($ograniczenia as $ograniczenie) {
            if(!$ograniczenie) {
                $ograniczeniaTrue = false;
                break;
            }
        }
        
        $zgloszenie = $turniej->zgloszenia()
            ->with('status')
            ->where('zawodnik_id', auth()->id())
            ->first();

        return view('turnieje.show', [
            'turniej' => $turniej,
            'zgloszenie' => $zgloszenie,
            'ograniczenia' => $ograniczenia,
            'ograniczeniaTrue' => $ograniczeniaTrue
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Turniej $turniej)
    {
        Gate::authorize('update', $turniej);

        $turniej_statusy = TurniejStatus::all();

        return view('turnieje.edit', [
            'turniej' => $turniej,
            'turniej_statusy' => $turniej_statusy,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Turniej $turniej)
    {
        Gate::authorize('update', $turniej);

        // pobranie nowych danych z formularza
        $messages = [
            'required' => ':attribute jest wymagane.',
            'string' => ':attribute musi być tekstem.',
            'integer' => ':attribute musi być liczbą całkowitą.',
            'date' => ':attribute musi być prawidłową datą.',
            'after_or_equal' => 'Data zakończenia nie może być wcześniejsza niż data rozpoczęcia.',
            'min.numeric' => ':attribute musi wynosić co najmniej :min.',
            'max.string' => ':attribute może mieć maksymalnie :max znaków.',
            'max.file' => 'Plik :attribute może mieć maksymalnie :max kilobajtów.',
            'exists' => 'Wybrany :attribute jest nieprawidłowy.',
            'in' => 'Wybrany :attribute jest nieprawidłowy.',
            'enum' => 'Wybrany :attribute jest nieprawidłowy.',
            'boolean' => ':attribute musi mieć wartość tak lub nie.',
            'file' => ':attribute musi być plikiem.',
            'mimes' => 'Plik :attribute musi być jednego z typów: :values.',
        ];

        $attributes = [
            'nazwa' => 'Nazwa turnieju',
            'miejsce' => 'Miejsce',
            'data_rozpoczecia' => 'Data rozpoczęcia',
            'data_zakonczenia' => 'Data zakończenia',
            'liczba_rund' => 'Liczba rund',
            'limit_zawodnikow' => 'Limit zawodników',
            'tempo_gry' => 'Tempo gry',
            'rodzaj_szachow' => 'Rodzaj szachów',
            'status_id' => 'Status',
            'limit_plec' => 'Ograniczenie płci',
            'limit_wiek_od' => 'Minimalny wiek',
            'limit_wiek_do' => 'Maksymalny wiek',
            'limit_ranking_od' => 'Minimalny ranking',
            'limit_ranking_do' => 'Maksymalny ranking',
            'limit_klub' => 'Turniej klubowy',
            'zgloszony_do_pzszach' => 'Zgłoszenie do PZSzach',
            'zgloszony_do_fide' => 'Zgłoszenie do FIDE',
            'opis' => 'Opis',
            'komunikat' => 'Komunikat',
        ];

        $validatedData = $request->validate([
            'nazwa' => 'required|string|max:255',
            'miejsce' => 'required|string|max:255',
            'data_rozpoczecia' => 'required|date',
            'data_zakonczenia' => 'required|date|after_or_equal:data_rozpoczecia',
            'liczba_rund' => 'required|integer|min:1',
            'limit_zawodnikow' => 'required|integer|min:1',
            'tempo_gry' => 'required|string|max:50',
            'rodzaj_szachow' => ['required', Rule::enum(RodzajSzachow::class)],
            'status_id' => 'required|integer|exists:turniej_statusy,id',
            'limit_plec' => 'nullable|in:M,K',
            'limit_wiek_od' => [
                'nullable',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    $limitWiekDo = $request->input('limit_wiek_do');
                    if ($value !== null && $limitWiekDo !== null && (int) $value > (int) $limitWiekDo) {
                        $fail('Minimalny wiek nie może być większy od maksymalnego.');
                    }
                },
            ],
            'limit_wiek_do' => 'nullable|integer|min:1',
            'limit_ranking_od' => [
                'nullable',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    $limitRankingDo = $request->input('limit_ranking_do');
                    if ($value !== null && $limitRankingDo !== null && (int) $value > (int) $limitRankingDo) {
                        $fail('Ranking minimalny nie może być większy od rankingu maksymalnego.');
                    }
                },
            ],
            'limit_ranking_do' => 'nullable|integer|min:0',
            'limit_klub' => 'required|boolean',
            'zgloszony_do_pzszach' => 'required|boolean',
            'zgloszony_do_fide' => 'required|boolean',
            'opis' => 'nullable|string',
            'komunikat' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ], $messages, $attributes);

        $rundyDoUsuniecia = $turniej->rundy()
            ->where('numer', '>', $validatedData['liczba_rund'])
            ->withCount('partie')
            ->get();

        if ($rundyDoUsuniecia->contains(
            fn (Runda $runda) => $runda->status !== RundaStatus::NieRozpoczeta || $runda->partie_count > 0
        )) {
            return back()
                ->withErrors(['liczba_rund' => 'Nie można usunąć rundy, która została rozpoczęta lub ma wygenerowane partie.'])
                ->withInput();
        }

        unset($validatedData['komunikat']);

        if ($request->hasFile('komunikat')) {
            $file = $request->file('komunikat');
            $originalName = $file->getClientOriginalName();
            $safeName = Str::uuid().'_'.Str::slug(pathinfo($originalName, PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $filePath = $file->storeAs('komunikaty', $safeName, 'public');

            if ($filePath === false) {
                throw new \RuntimeException('Nie udało się zapisać komunikatu turnieju.');
            }

            $validatedData['komunikat_path'] = $filePath;

            if ($turniej->komunikat_path) {
                Storage::disk('public')->delete($turniej->komunikat_path);
            }
        }

        // dodanie pozostałych danych autoamtycznie
        // $validatedData['organizator_id'] = auth()->id();
        // $validatedData['status_id'] = 1; // domyślnie ustawiamy status na "Planowany"
        // $validatedData['liczba_zawodnikow'] = 0; // na początku nie ma zawodników

        DB::transaction(function () use ($turniej, $validatedData, $rundyDoUsuniecia) {
            $turniej->update($validatedData);

            foreach ($rundyDoUsuniecia as $runda) {
                $runda->delete();
            }

            for ($numer = 1; $numer <= $turniej->liczba_rund; $numer++) {
                $turniej->rundy()->firstOrCreate(
                    ['numer' => $numer],
                    ['status' => RundaStatus::NieRozpoczeta]
                );
            }
        });

        return redirect()->route('turnieje.show', $turniej)->with('success', 'Turniej został zaktualizowany pomyślnie.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Turniej $turniej)
    {
        Gate::authorize('delete', $turniej);

        // usunięcie pliku z komunikatem, jeśli istnieje
        if ($turniej->komunikat_path) {
            Storage::disk('public')->delete($turniej->komunikat_path);
        }

        $turniej->delete();

        return redirect()->route('turnieje.index')->with('success', 'Turniej został usunięty pomyślnie.');
    }
}

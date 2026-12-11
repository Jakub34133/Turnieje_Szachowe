@php
    $currentRoute = Route::currentRouteName();
@endphp

{{-- zawartość --}}
<x-layouts::app :title="__('Edytuj turniej szachowy')">
    <div class="p-4 flex w-full flex-1 flex-col">

        <nav class="flex w-full flex-nowrap overflow-x-auto">
            <a href="{{ route('turnieje.show', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">
                Komunikat
            </a>
            <a href="{{ route('rundy.index', [$turniej]) }}" class="glass-off grow whitespace-nowrap p-2">
                Wyniki
            </a>
            <a href="{{ route('rundy.show', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">
                Rundy
            </a>
            @can('update', $turniej)
                <a href="{{ route('turnieje.edit', $turniej) }}" class="glass grow whitespace-nowrap p-2" style="border-bottom: none">
                    Edytuj turniej
                </a>
            @endcan
            @can('viewAny', [\App\Models\Zgloszenie::class, $turniej])
                <a href="{{ route('turnieje.zgloszenia.index', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">
                    Zgłoszenia
                </a>
            @endcan
            <a href="{{ route('turnieje.sedziowie.index', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">
                Sędziowie
            </a>
        </nav>

        <div class="p-4 flex w-full flex-1 flex-col glass" style="border-top: none;">

            <h1 class="m-2 p-2 text-2xl font-bold tracking-tight">Edytuj turniej</h1>

            <div class="rounded-lg w-full mx-auto relative">

                <form id="turniej-update-form" action="{{ route('turnieje.update', $turniej) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- ======================== Informacje ogólne ======================= --}}
                    <h2 class="m-2 p-2 text-l text-gray-300 tracking-tight">Informacje ogólne</h2>

                    <div class="grid grid-cols-2">
                        {{-- Nazwa --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('nazwa') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="nazwa"
                                class="inline-flex items-center gap-1 {{ $errors->has('nazwa') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.information-circle class="{{ $errors->has('nazwa') ? 'text-err' : 'text-main' }}" /> Nazwa turnieju*
                            </label>
                            <span class="inline-flex items-center">
                                <input value="{{ old('nazwa', $turniej->nazwa) }}" type="text" name="nazwa" id="nazwa"
                                    placeholder="Nazwa turnieju"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('nazwa') ? 'border-err/20' : 'border-white/20' }}" required>
                            </span>
                            @error('nazwa')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>

                        {{-- Miejsce --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('miejsce') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="miejsce"
                                class="inline-flex items-center gap-1 {{ $errors->has('miejsce') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.map class="{{ $errors->has('miejsce') ? 'text-err' : 'text-main' }}" /> Miejsce*
                            </label>
                            <span class="inline-flex items-center">
                                <input value="{{ old('miejsce', $turniej->miejsce) }}" type="text" name="miejsce" id="miejsce"
                                    placeholder="Miejsce"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('miejsce') ? 'border-err/20' : 'border-white/20' }}" required>
                            </span>
                            @error('miejsce')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        {{-- Data rozpoczęcia --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('data_rozpoczecia') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="data_rozpoczecia"
                                class="inline-flex items-center gap-1 {{ $errors->has('data_rozpoczecia') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.calendar class="{{ $errors->has('data_rozpoczecia') ? 'text-err' : 'text-main' }}" /> Data rozpoczęcia*
                            </label>
                            <span class="inline-flex items-center">
                                <input value="{{ old('data_rozpoczecia', $turniej->data_rozpoczecia->format('Y-m-d')) }}" type="date" name="data_rozpoczecia"
                                    id="data_rozpoczecia"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('data_rozpoczecia') ? 'border-err/20' : 'border-white/20' }}" required>
                            </span>
                            @error('data_rozpoczecia')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        {{-- Data zakończenia --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('data_zakonczenia') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="data_zakonczenia"
                                class="inline-flex items-center gap-1 {{ $errors->has('data_zakonczenia') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.calendar class="{{ $errors->has('data_zakonczenia') ? 'text-err' : 'text-main' }}" /> Data zakończenia*
                            </label>
                            <span class="inline-flex items-center">
                                <input value="{{ old('data_zakonczenia', $turniej->data_zakonczenia->format('Y-m-d')) }}" type="date" name="data_zakonczenia"
                                    id="data_zakonczenia"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('data_zakonczenia') ? 'border-err/20' : 'border-white/20' }}" required>
                            </span>
                            @error('data_zakonczenia')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        {{-- Liczba rund --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('liczba_rund') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="liczba_rund"
                                class="inline-flex items-center gap-1 {{ $errors->has('liczba_rund') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.book-open class="{{ $errors->has('liczba_rund') ? 'text-err' : 'text-main' }}" /> Liczba rund*
                            </label>
                            <span class="inline-flex items-center">
                                <input value="{{ old('liczba_rund', $turniej->liczba_rund) }}" type="number" name="liczba_rund"
                                    id="liczba_rund" placeholder="Liczba rund"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('liczba_rund') ? 'border-err/20' : 'border-white/20' }}" required>
                            </span>
                            @error('liczba_rund')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        {{-- Limit zawodników --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('limit_zawodnikow') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="limit_zawodnikow"
                                class="inline-flex items-center gap-1 {{ $errors->has('limit_zawodnikow') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.user-group class="{{ $errors->has('limit_zawodnikow') ? 'text-err' : 'text-main' }}" /> Limit zawodników*
                            </label>
                            <span class="inline-flex items-center">
                                <input value="{{ old('limit_zawodnikow', $turniej->limit_zawodnikow) }}" type="number" name="limit_zawodnikow"
                                    id="limit_zawodnikow" placeholder="Limit zawodników"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('limit_zawodnikow') ? 'border-err/20' : 'border-white/20' }}" required>
                            </span>
                            @error('limit_zawodnikow')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        {{-- Tempo gry --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('tempo_gry') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="tempo_gry"
                                class="inline-flex items-center gap-1 {{ $errors->has('tempo_gry') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.clock class="{{ $errors->has('tempo_gry') ? 'text-err' : 'text-main' }}" /> Tempo gry*
                            </label>
                            <span class="inline-flex items-center">
                                <input value="{{ old('tempo_gry', $turniej->tempo_gry) }}" type="text" name="tempo_gry" id="tempo_gry"
                                    placeholder="Tempo gry (np. 10'+5'')"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('tempo_gry') ? 'border-err/20' : 'border-white/20' }}" required>
                            </span>
                            @error('tempo_gry')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>

                        {{-- Rodzaj szachów --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('rodzaj_szachow') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="rodzaj_szachow"
                                class="inline-flex items-center gap-1 {{ $errors->has('rodzaj_szachow') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.clock class="{{ $errors->has('rodzaj_szachow') ? 'text-err' : 'text-main' }}" /> Rodzaj szachów*
                            </label>
                            <span class="inline-flex items-center">
                                <select name="rodzaj_szachow" id="rodzaj_szachow"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('rodzaj_szachow') ? 'border-err/20' : 'border-white/20' }}" required>
                                    @foreach (\App\Enums\RodzajSzachow::cases() as $rodzajSzachow)
                                        <option value="{{ $rodzajSzachow->value }}"
                                            @selected(old('rodzaj_szachow', $turniej->rodzaj_szachow->value) === $rodzajSzachow->value)
                                            class="bg-black/75">{{ $rodzajSzachow->label() }}</option>
                                    @endforeach
                                </select>
                            </span>
                            @error('rodzaj_szachow')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>

                        {{-- Status --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('status_id') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="status_id"
                                class="inline-flex items-center gap-1 {{ $errors->has('status_id') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.forward class="{{ $errors->has('status_id') ? 'text-err' : 'text-main' }}" /> Status*
                            </label>
                            <span class="inline-flex items-center">
                                <select name="status_id" id="status_id"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('status_id') ? 'border-err/20' : 'border-white/20' }}" required>
                                    @foreach ($turniej_statusy as $status)
                                        <option value="{{ $status->id }}"
                                                @selected((string) old('status_id', $turniej->status_id) === (string) $status->id)
                                                class="bg-black/75 ">
                                            {{ $status->nazwa }}
                                        </option>
                                    @endforeach
                                </select>
                            </span>
                            @error('status_id')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        
                    </div>

                    {{-- ======================= Ograniczenia ========================== --}}
                    <h2 class="m-2 p-2 text-l text-gray-300 tracking-tight">Ograniczenia</h2>
                    <div class="grid grid-cols-2">
                        

                        {{-- Ograniczenie wieku --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('limit_wiek_od') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="limit_wiek_od"
                                class="inline-flex items-center gap-1 {{ $errors->has('limit_wiek_od') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.question-mark-circle class="{{ $errors->has('limit_wiek_od') ? 'text-err' : 'text-main' }}" /> Wiek od (lata)
                            </label>
                            <input value="{{ old('limit_wiek_od', $turniej->limit_wiek_od) }}" type="number" min="1"
                                name="limit_wiek_od" id="limit_wiek_od" placeholder="Brak dolnego limitu"
                                class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('limit_wiek_od') ? 'border-err/20' : 'border-white/20' }}">
                            @error('limit_wiek_od')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('limit_wiek_do') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="limit_wiek_do"
                                class="inline-flex items-center gap-1 {{ $errors->has('limit_wiek_do') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.question-mark-circle class="{{ $errors->has('limit_wiek_do') ? 'text-err' : 'text-main' }}" /> Wiek do (lata)
                            </label>
                            <input value="{{ old('limit_wiek_do', $turniej->limit_wiek_do) }}" type="number" min="1"
                                name="limit_wiek_do" id="limit_wiek_do" placeholder="Brak górnego limitu"
                                class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('limit_wiek_do') ? 'border-err/20' : 'border-white/20' }}">
                            @error('limit_wiek_do')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>

                        {{-- Ograniczenie do rankingu --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('limit_ranking_od') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="limit_ranking_od"
                                class="inline-flex items-center gap-1 {{ $errors->has('limit_ranking_od') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.question-mark-circle class="{{ $errors->has('limit_ranking_od') ? 'text-err' : 'text-main' }}" /> Ranking od
                            </label>
                            <input value="{{ old('limit_ranking_od', $turniej->limit_ranking_od) }}" type="number" min="0"
                                name="limit_ranking_od" id="limit_ranking_od" placeholder="Brak dolnego limitu"
                                class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('limit_ranking_od') ? 'border-err/20' : 'border-white/20' }}">
                            @error('limit_ranking_od')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('limit_ranking_do') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="limit_ranking_do"
                                class="inline-flex items-center gap-1 {{ $errors->has('limit_ranking_do') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.question-mark-circle class="{{ $errors->has('limit_ranking_do') ? 'text-err' : 'text-main' }}" /> Ranking do
                            </label>
                            <input value="{{ old('limit_ranking_do', $turniej->limit_ranking_do) }}" type="number" min="0"
                                name="limit_ranking_do" id="limit_ranking_do" placeholder="Brak górnego limitu"
                                class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('limit_ranking_do') ? 'border-err/20' : 'border-white/20' }}">
                            @error('limit_ranking_do')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>

                        {{-- Ograniczenie do płci --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('limit_plec') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="limit_plec"
                                class="inline-flex items-center gap-1 {{ $errors->has('limit_plec') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.question-mark-circle class="{{ $errors->has('limit_plec') ? 'text-err' : 'text-main' }}" /> Ograniczenie do płci
                            </label>
                            <select name="limit_plec" id="limit_plec"
                                class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('limit_plec') ? 'border-err/20' : 'border-white/20' }}">
                                <option value="" class="bg-black/75" @selected(blank(old('limit_plec', $turniej->limit_plec)))>Brak ograniczeń</option>
                                <option value="M" class="bg-black/75" @selected(old('limit_plec', $turniej->limit_plec) === 'M')>Mężczyźni</option>
                                <option value="K" class="bg-black/75" @selected(old('limit_plec', $turniej->limit_plec) === 'K')>Kobiety</option>
                            </select>
                            @error('limit_plec')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>

                        {{-- Ograniczenie do klubu --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('limit_klub') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="limit_klub"
                                class="inline-flex items-center gap-1 {{ $errors->has('limit_klub') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.question-mark-circle class="{{ $errors->has('limit_klub') ? 'text-err' : 'text-main' }}" /> Turniej klubowy
                            </label>
                            <select name="limit_klub" id="limit_klub"
                                class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('limit_klub') ? 'border-err/20' : 'border-white/20' }}" required>
                                <option value="1" class="bg-black/75" @selected((string) old('limit_klub', (int) $turniej->limit_klub) === '1')>Tak</option>
                                <option value="0" class="bg-black/75" @selected((string) old('limit_klub', (int) $turniej->limit_klub) === '0')>Nie</option>
                            </select>
                            @error('limit_klub')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                    </div>

                    {{-- =================== Informacje dodatkowe ======================= --}}
                    <h2 class="m-2 p-2 text-l text-gray-300 tracking-tight">Informacje dodatkowe</h2>
                    <div class="grid grid-cols-2">
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('zgloszony_do_pzszach') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="zgloszony_do_pzszach"
                                class="inline-flex items-center gap-1 {{ $errors->has('zgloszony_do_pzszach') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.document-text class="{{ $errors->has('zgloszony_do_pzszach') ? 'text-err' : 'text-main' }}" /> Zgłoszony do PZSzach*
                            </label>
                            <span class="inline-flex items-center">
                                <select name="zgloszony_do_pzszach" id="zgloszony_do_pzszach"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('zgloszony_do_pzszach') ? 'border-err/20' : 'border-white/20' }}" required>
                                        <option value="0" @selected((string) old('zgloszony_do_pzszach', (int) $turniej->zgloszony_do_pzszach) === '0') class="bg-black/75">
                                            Nie
                                        </option>
                                        <option value="1" @selected((string) old('zgloszony_do_pzszach', (int) $turniej->zgloszony_do_pzszach) === '1') class="bg-black/75">
                                            Tak
                                        </option>
                                </select>
                            </span>
                            @error('zgloszony_do_pzszach')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>

                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('zgloszony_do_fide') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="zgloszony_do_fide"
                                class="inline-flex items-center gap-1 {{ $errors->has('zgloszony_do_fide') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.document-text class="{{ $errors->has('zgloszony_do_fide') ? 'text-err' : 'text-main' }}" /> Zgłoszony do FIDE*
                            </label>
                            <span class="inline-flex items-center">
                                <select name="zgloszony_do_fide" id="zgloszony_do_fide"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('zgloszony_do_fide') ? 'border-err/20' : 'border-white/20' }}" required>
                                        <option value="0" @selected((string) old('zgloszony_do_fide', (int) $turniej->zgloszony_do_fide) === '0') class="bg-black/75">
                                            Nie
                                        </option>
                                        <option value="1" @selected((string) old('zgloszony_do_fide', (int) $turniej->zgloszony_do_fide) === '1') class="bg-black/75">
                                            Tak
                                        </option>
                                </select>
                            </span>
                            @error('zgloszony_do_fide')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                    </div>
                    <div class="grid">
                        {{-- Opis --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('opis') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="opis"
                                class="inline-flex items-center gap-1 {{ $errors->has('opis') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.chat-bubble-bottom-center-text class="{{ $errors->has('opis') ? 'text-err' : 'text-main' }}" /> Opis
                            </label>
                            <span class="inline-flex items-center">
                                <textarea name="opis" id="opis" rows="4" placeholder="Opis turnieju"
                                    class="w-full px-4 py-2 border rounded-2xl bg-black/20 {{ $errors->has('opis') ? 'border-err/20' : 'border-white/20' }}">{{ old('opis', $turniej->opis) }}</textarea>
                            </span>
                            @error('opis')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                        {{-- Komunikat --}}
                        <p class="p-2 m-2 gap-2 grid items-center whitespace-nowrap overflow-x-auto {{ $errors->has('komunikat') ? 'glass-2-err' : 'glass-2' }}">
                            <label for="komunikat"
                                class="inline-flex items-center gap-1 {{ $errors->has('komunikat') ? 'text-err' : 'text-main' }} uppercase text-sm font-black">
                                <flux:icon.document class="{{ $errors->has('komunikat') ? 'text-err' : 'text-main' }}" /> Komunikat
                            </label>
                            <span class="inline-flex flex-col">
                                @if ($turniej->komunikat_path)
                                    <span class="mb-2 text-xs text-gray-400">
                                        Obecny plik:
                                        <a href="{{ Storage::url($turniej->komunikat_path) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="underline text-blue-400 hover:text-blue-300">
                                            {{ basename($turniej->komunikat_path) }}
                                        </a>
                                    </span>
                                @endif
                                <input type="file" name="komunikat" id="komunikat"
                                    class="w-full px-4 py-2 border rounded-full bg-black/20 {{ $errors->has('komunikat') ? 'border-err/20' : 'border-white/20' }}">
                            </span>
                            @error('komunikat')
                                <span class="text-xs text-err">{{ $message }}</span>
                            @enderror
                        </p>
                    </div>

                    <div class="grid grid-cols-4 gap-3 m-2 justify-end items-center whitespace-nowrap overflow-x-auto">

                        <p class="col-start-3">
                            <input type="button" value="Anuluj" onclick="window.history.back();"
                                class="w-full p-2 cursor-pointer bg-black/20 hover:bg-white/20 duration-200">
                        </p>
                        <p>
                            <input type="submit" value="Zaktualizuj turniej"
                                class="w-full p-2 cursor-pointer bg-main hover:bg-main-2 duration-200">
                        </p>

                    </div>
                </form>

                @can('delete', $turniej)
                    <div
                        class="w-[50%] absolute left-0 bottom-0 grid grid-cols-2 gap-3 m-2 justify-end items-center whitespace-nowrap overflow-x-auto">
                        <form action="{{ route('turnieje.destroy', $turniej) }}" method="POST"
                            enctype="multipart/form-data"
                            onsubmit="return confirm('Czy na pewno chcesz usunąć ten turniej?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full p-2 cursor-pointer bg-red-500 hover:bg-red-600 duration-200">
                                Usuń turniej
                            </button>
                        </form>
                    </div>
                @endcan
            </div>

        </div>
    </div>
</x-layouts::app>

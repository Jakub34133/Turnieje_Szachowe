@php
    $currentRoute = Route::currentRouteName();
@endphp

{{-- zawartość --}}
<x-layouts::app :title="$turniej->nazwa">
    @if (session('error'))
        <div class="p-2 m-4 flex items-center justify-between whitespace-nowrap overflow-x-auto glass-2-err text-err/20">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="p-2 m-4 flex items-center justify-between whitespace-nowrap overflow-x-auto glass-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="p-4 flex w-full flex-1 flex-col">

        <nav class="flex w-full flex-nowrap overflow-x-auto">
            <a href="{{ route('turnieje.show', $turniej) }}" class="glass grow whitespace-nowrap p-2"
                style="border-bottom: none">
                Komunikat
            </a>
            <a href="{{ route('rundy.index', [$turniej]) }}" class="glass-off grow whitespace-nowrap p-2">
                Wyniki
            </a>
            <a href="{{ route('rundy.show', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">
                Rundy
            </a>
            @can('update', $turniej)
                <a href="{{ route('turnieje.edit', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">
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

            <h1 class="m-2 p-2 text-2xl font-bold tracking-tight flex items-center">
                {{ $turniej->nazwa }}
                <span class="bg-main text-xs rounded-lg px-2 py-1 ml-4">{{ $turniej->status->nazwa }}</span>
            </h1>

            {{-- ======================= Ograniczenia i zgłaszanie się ========================== --}}
            <h2 class="m-2 p-2 text-l text-gray-300 tracking-tight">Zgłoś się</h2>
            <div class="grid grid-cols-6">
                {{-- ograniczenia - zawodnicy --}}
                <p
                    class="m-2 p-2 bg-black/20 h-fit border-t-8  {{ $ograniczenia['limit_zawodnikow'] ? 'border-main glass-border' : 'border-err glass-border-err' }} flex space-between">
                    <span class="p-0 m-0 w-full flex flex-col justify-center">
                        <span
                            class="inline-flex items-center gap-1 {{ $ograniczenia['limit_zawodnikow'] ? 'text-main' : 'text-err' }} uppercase text-sm font-black">
                            Zawodnicy
                        </span>
                        <span class="inline-flex items-center gap-1">
                            {{ $turniej->liczba_zawodnikow . ' / ' . $turniej->limit_zawodnikow }}
                        </span>
                    </span>
                    <span class="flex flex-col justify-center">
                        @if ($ograniczenia['limit_zawodnikow'])
                            <flux:icon.check-circle class="text-main size-6" />
                        @else
                            <flux:icon.x-circle class="text-err size-6" />
                        @endif
                    </span>
                </p>

                {{-- ograniczenia - ranking --}}
                <p
                    class="m-2 p-2 bg-black/20 h-fit border-t-8 {{ $ograniczenia['limit_ranking'] ? 'border-main glass-border' : 'border-err glass-border-err' }} flex space-between">
                    <span class="p-0 m-0 w-full flex flex-col justify-center">
                        <span
                            class="inline-flex items-center gap-1 {{ $ograniczenia['limit_ranking'] ? 'text-main' : 'text-err' }} uppercase text-sm font-black">
                            Ranking
                        </span>
                        <span class="inline-flex items-center gap-1">
                            @if ($turniej->limit_ranking_od !== null && $turniej->limit_ranking_do !== null)
                                {{ $turniej->limit_ranking_od }} - {{ $turniej->limit_ranking_do }}
                            @elseif ($turniej->limit_ranking_od !== null)
                                Od {{ $turniej->limit_ranking_od }}
                            @elseif ($turniej->limit_ranking_do !== null)
                                Do {{ $turniej->limit_ranking_do }}
                            @else
                                Brak ograniczeń
                            @endif
                        </span>
                    </span>
                    <span class="flex flex-col justify-center">
                        @if ($ograniczenia['limit_ranking'])
                            <flux:icon.check-circle class="text-main size-6" />
                        @else
                            <flux:icon.x-circle class="text-err size-6" />
                        @endif
                    </span>
                </p>

                {{-- ograniczenia - wiek --}}
                <p
                    class="m-2 p-2 bg-black/20 h-fit border-t-8 {{ $ograniczenia['limit_wiek'] ? 'border-main glass-border' : 'border-err glass-border-err' }} flex space-between">
                    <span class="p-0 m-0 w-full flex flex-col justify-center">
                        <span
                            class="inline-flex items-center gap-1 {{ $ograniczenia['limit_wiek'] ? 'text-main' : 'text-err' }} uppercase text-sm font-black">
                            Wiek
                        </span>
                        <span class="inline-flex items-center gap-1">
                            @if ($turniej->limit_wiek_od !== null && $turniej->limit_wiek_do !== null)
                                {{ $turniej->limit_wiek_od }} - {{ $turniej->limit_wiek_do }} lat
                            @elseif ($turniej->limit_wiek_od !== null)
                                Od {{ $turniej->limit_wiek_od }} lat
                            @elseif ($turniej->limit_wiek_do !== null)
                                Do {{ $turniej->limit_wiek_do }} lat
                            @else
                                Brak ograniczeń
                            @endif
                        </span>
                    </span>
                    <span class="flex flex-col justify-center">
                        @if ($ograniczenia['limit_wiek'])
                            <flux:icon.check-circle class="text-main size-6" />
                        @else
                            <flux:icon.x-circle class="text-err size-6" />
                        @endif
                    </span>
                </p>


                {{-- ograniczenia - płeć --}}
                <p
                    class="m-2 p-2 bg-black/20 h-fit border-t-8  {{ $ograniczenia['limit_plec'] ? 'border-main glass-border' : 'border-err glass-border-err' }} flex space-between">
                    <span class="p-0 m-0 w-full flex flex-col justify-center">
                        <span
                            class="inline-flex items-center gap-1 {{ $ograniczenia['limit_plec'] ? 'text-main' : 'text-err' }} uppercase text-sm font-black">
                            Płeć
                        </span>
                        <span class="inline-flex items-center gap-1">
                            {{ ['M' => 'Tylko Mężczyźni', 'K' => 'Tylko Kobiety', 'B' => 'Bez ograniczeń'][$turniej->limit_plec] ?? 'Brak ograniczeń' }}
                        </span>
                    </span>
                    <span class="flex flex-col justify-center">
                        @if ($ograniczenia['limit_plec'])
                            <flux:icon.check-circle class="text-main size-6" />
                        @else
                            <flux:icon.x-circle class="text-err size-6" />
                        @endif
                    </span>
                </p>

                {{-- ograniczenia - klub --}}
                <p
                    class="m-2 p-2 bg-black/20 h-fit border-t-8 {{ $ograniczenia['limit_klub'] ? 'border-main glass-border' : 'border-err glass-border-err' }}  flex space-between">
                    <span class="p-0 m-0 w-full flex flex-col justify-center">
                        <span
                            class="inline-flex items-center gap-1 {{ $ograniczenia['limit_klub'] ? 'text-main' : 'text-err' }} uppercase text-sm font-black">
                            Turniej klubowy
                        </span>
                        <span class="inline-flex items-center gap-1">{{ $turniej->limit_klub ? 'Tak' : 'Nie' }}</span>
                    </span>
                    <span class="flex flex-col justify-center">
                        @if ($ograniczenia['limit_klub'])
                            <flux:icon.check-circle class="text-main size-6" />
                        @else
                            <flux:icon.x-circle class="text-err size-6" />
                        @endif
                    </span>
                </p>


                @can('create', [\App\Models\Zgloszenie::class, $turniej])
                    <form action="{{ route('turnieje.zgloszenia.store', $turniej) }}" method="POST"
                        enctype="multipart/form-data" class="m-2">
                        @csrf
                        @method('POST')
                        @if ($turniej->status_id != 1) 
                            <input type="submit" disabled value="Zakończono przyjmowanie zgłoszeń"
                                class="w-full h-full items-center text-wrap bg-main/20 " />
                        @elseif(!$ograniczeniaTrue)
                            <input type="submit" disabled value="Nie spełniasz warunków uczestnictwa"
                                class="w-full h-full items-center text-wrap bg-main/20 " />
                        @elseif($zgloszenie?->status?->nazwa === 'wysłane')
                            <input type="submit" disabled value="Zgłoszenie oczekuje na potwierdzenie"
                                class="w-full h-full items-center text-wrap bg-main/20 " />
                        @elseif($zgloszenie?->status?->nazwa === 'zatwierdzone')
                            <input type="submit" disabled value="Już uczestniczysz w tym turnieju"
                                class="w-full h-full items-center text-wrap bg-main/20 " />
                        @else
                            <input type="submit" value="Zgłoś się"
                                class="w-full h-full p-0 m-0 grid  items-center text-nowrap overflow-x-auto bg-main cursor-pointer hover:bg-main/80 duration-200" />
                        @endif
                    </form>
                @else
                    <div class="h-full p-0 mx-2 grid items-center text-wrap">
                        <span class="w-full p-2 text-center text-red-300 bg-main/20">
                            Nie spełniasz warunków uczestnictwa
                        </span>
                    </div>
                @endcan
            </div>

            {{-- ======================== Informacje ogólne ========================= --}}
            <h2 class="m-2 p-2 text-l text-gray-300 tracking-tight">Informacje ogólne</h2>
            <div class="grid grid-cols-2">
                {{-- organizatorzy --}}
                <p class="p-2 m-2 grid items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span
                        class="inline-flex items-center gap-1 text-main uppercase text-sm font-black"><flux:icon.user-circle
                            class="text-main" /> Organizator</span>
                    <span
                        class="inline-flex items-center gap-1">{{ $turniej->organizator?->name ?? 'Brak danych' }}</span>
                </p>

                {{-- miejsce --}}
                <p class="p-2 m-2 grid items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span class="inline-flex items-center gap-1 text-main uppercase text-sm font-black">
                        <flux:icon.map class="text-main" /> Miejsce
                    </span>
                    <span class="inline-flex items-center gap-1">{{ $turniej->miejsce }}</span>
                </p>
                {{-- daty --}}
                <p class="p-2 m-2 grid  items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span class="inline-flex items-center gap-1 text-main uppercase text-sm font-black">
                        <flux:icon.calendar class="text-main" /> Data
                    </span>
                    <span class="inline-flex items-center gap-1">
                        {{ $turniej->data_rozpoczecia->format('d.m.Y') }} -
                        {{ $turniej->data_zakonczenia->format('d.m.Y') }}
                    </span>
                </p>
                {{-- liczba rund --}}
                <p class="p-2 m-2 grid  items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span
                        class="inline-flex items-center gap-1 text-main uppercase text-sm font-black"><flux:icon.book-open
                            class="text-main" /> Liczba rund</span>
                    <span class="inline-flex items-center gap-1">{{ $turniej->liczba_rund }}</span>
                </p>

                {{-- tempo gry --}}
                <p class="p-2 m-2 grid  items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span class="inline-flex items-center gap-1 text-main uppercase text-sm font-black">
                        <flux:icon.clock class="text-main" />Tempo gry
                    </span>
                    <span class="inline-flex items-center gap-1">{{ $turniej->tempo_gry }}</span>
                </p>

                {{-- rodzaj szachów --}}
                <p class="p-2 m-2 grid  items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span class="inline-flex items-center gap-1 text-main uppercase text-sm font-black">
                        <flux:icon.clock class="text-main" />Rodzaj szachów
                    </span>
                    <span class="inline-flex items-center gap-1">{{ $turniej->rodzaj_szachow->label() }}</span>
                </p>
            </div>

            {{-- ======================== Informacje dodatkowe ========================= --}}
            <h2 class="m-2 p-2 text-l text-gray-300 tracking-tight">Informacje dodatkowe</h2>
            <div class="grid grid-cols-2">
                {{-- Zgłoszony do PZSzach --}}
                <p class="p-2 m-2 grid items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span
                        class="inline-flex items-center gap-1 text-main uppercase text-sm font-black"><flux:icon.document-text
                            class="text-main" />Zgłoszony do PZSzach</span>
                    <span
                        class="inline-flex items-center gap-1">{{ $turniej->zgloszony_do_pzszach ? 'Tak' : 'Nie' }}</span>
                </p>

                {{-- Zgłoszony do FIDE --}}
                <p class="p-2 m-2 grid items-center whitespace-nowrap overflow-x-auto glass-2 ">
                    <span
                        class="inline-flex items-center gap-1 text-main uppercase text-sm font-black"><flux:icon.document-text
                            class="text-main" />Zgłoszony do FIDE</span>
                    <span
                        class="inline-flex items-center gap-1">{{ $turniej->zgloszony_do_fide ? 'Tak' : 'Nie' }}</span>
                </p>
            </div>

            <div class="grid grid-cols-1">

                {{-- opis --}}
                @if ($turniej->opis != null)
                    <p class="p-2 m-2 grid overflow-x-auto glass-2 ">
                        <span
                            class="inline-flex items-center gap-1 text-main uppercase text-sm font-black"><flux:icon.chat-bubble-bottom-center-text
                                class="text-main" /> Opis</span>
                        <span class="inline-flex items-center gap-1"> {{ $turniej->opis }}</span>
                    </p>
                @endif
                {{-- komunikat --}}
                @if ($turniej->komunikat_path)
                    <p class="p-2 m-2 grid overflow-x-auto glass-2 ">
                        <span class="inline-flex items-center gap-1 text-main uppercase text-sm font-black">
                            <flux:icon.document class="text-main" /> Komunikat
                        </span>
                        <span class="inline-flex items-center gap-1 pt-1">
                            <a href="{{ Storage::url($turniej->komunikat_path) }}" target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-md bg-black/20 px-3 py-2 text-sm font-medium hover:bg-white hover:text-black duration-200">
                                <flux:icon.arrow-down-tray />
                                Pobierz komunikat
                            </a>
                        </span>
                    </p>
                @endif
            </div>


        </div>
    </div>
</x-layouts::app>

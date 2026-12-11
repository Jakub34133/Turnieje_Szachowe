<x-layouts::app :title="__('Członkowie klubu')">
    @if (session('success'))
        <p role="status" class="p-2 m-2 glass-2">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-2 m-2 glass-2 text-red-300">
            <p>Nie udało się zapisać danych:</p>
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="p-4 flex w-full flex-1 flex-col">

        <div class="p-4 flex w-full flex-1 flex-col glass">
            <h1 class="m-2 p-2 text-2xl font-bold tracking-tight">Członkowie klubu</h1>

            <form action="{{ route('zawodnicy.index') }}" method="GET"
                class="m-2 flex flex-wrap items-end gap-4">
                <label class="grid gap-1 text-sm text-gray-300">
                    Nazwa użytkownika
                    <input type="text" name="name" value="{{ $filtry['name'] }}"
                        class="rounded-lg border bg-gray-800 p-2 text-white">
                </label>

                <label class="grid gap-1 text-sm text-gray-300">
                    Przynależność do klubu
                    <select name="klubowicz" class="rounded-lg border bg-gray-800 p-2 text-white">
                        <option value="" @selected($filtry['klubowicz'] === '')>Wszyscy</option>
                        <option value="1" @selected($filtry['klubowicz'] === 1)>Tak</option>
                        <option value="0" @selected($filtry['klubowicz'] === 0)>Nie</option>
                    </select>
                </label>

                <label class="grid gap-1 text-sm text-gray-300">
                    Elementów na stronę (max. 100)
                    <input type="number" name="per_page" min="1" max="100"
                        value="{{ $filtry['per_page'] }}"
                        class="rounded-lg border bg-gray-800 p-2 text-white">
                </label>

                <flux:button type="submit" class="bg-main">
                    Filtruj
                </flux:button>
            </form>

            @forelse ($uzytkownicy as $uzytkownik)
                <div x-data="{ open: false }">
                    <div
                        class="p-2 m-2 mb-0 flex items-center justify-between whitespace-nowrap overflow-x-auto glass-2 ">
                        <div class="min-w-0">
                            <a href="{{ route('zawodnicy.show', $uzytkownik) }}"
                                class="inline-flex items-center gap-1 text-white">
                                <flux:icon.user-circle class="text-main" /> {{ $uzytkownik->name }}
                            </a>
                            <p class="flex flex-wrap gap-x-3 text-sm text-gray-400">
                                <span>{{ $uzytkownik->email }}</span>
                                <span>Ranking PZSzach: {{ $uzytkownik->pzszach_ranking }}</span>
                                <span>Należy do klubu: {{ $uzytkownik->klubowicz ? 'Tak' : 'Nie' }}</span>
                            </p>
                        </div>
                        <button type="button" x-on:click="open = !open" :aria-expanded="open"
                            aria-controls="edycja-uzytkownika-{{ $uzytkownik->id }}"
                            aria-label="Pokaż lub ukryj edycję użytkownika {{ $uzytkownik->name }}"
                            class="cursor-pointer p-2 text-white">
                            <flux:icon.chevron-down x-show="!open" />
                            <flux:icon.chevron-up x-show="open" />
                        </button>
                    </div>
                    <div id="edycja-uzytkownika-{{ $uzytkownik->id }}" x-show="open"
                        class="p-2 m-2 mt-0 flex items-center justify-between whitespace-nowrap overflow-x-auto glass-2">
                        <form action="{{ route('zawodnicy.update', $uzytkownik) }}" method="POST"
                            class="flex justify-between gap-3">
                            @csrf
                            @method('PATCH')

                            <div class="flex flex-wrap items-end gap-3">
                                <label class="grid gap-1 text-sm text-gray-300">
                                    ID PZSzach
                                    <input type="text" name="pzszach_id" maxlength="255"
                                        value="{{ $uzytkownik->pzszach_id }}" placeholder="Brak"
                                        class="border-b bg-gray-800 p-2 text-white bg-transparent">
                                </label>

                                <label class="grid gap-1 text-sm text-gray-300">
                                    ID FIDE
                                    <input type="text" name="fide_id" maxlength="255"
                                        value="{{ $uzytkownik->fide_id }}" placeholder="Brak"
                                        class="border-b bg-gray-800 p-2 text-white bg-transparent">
                                </label>

                                <label class="grid gap-1 text-sm text-gray-300">
                                    Należy do klubu?
                                    <select name="klubowicz"
                                        class="border-b bg-gray-800 p-2 text-white bg-transparent">
                                        <option value="0" @selected(!$uzytkownik->klubowicz)>Nie</option>
                                        <option value="1" @selected($uzytkownik->klubowicz)>Tak</option>
                                    </select>
                                </label>

                                <fieldset class="grid gap-1 text-sm text-gray-300">
                                    <legend>Role użytkownika</legend>
                                    <div class="flex flex-wrap gap-3">
                                        @foreach ($role as $rola)
                                            <label class="inline-flex items-center gap-1">
                                                <input type="checkbox" name="roles[]" value="{{ $rola->value }}"
                                                    @checked($uzytkownik->hasRole($rola->value))
                                                    >
                                                {{ $rola->label() }}
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            </div>
                            <div class="flex flex-wrap items-end gap-3">
                                <flux:button type="submit" class="mb-1 bg-main">
                                    Zapisz
                                </flux:button>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div>Brak użytkowników do wyświetlenia</div>
            @endforelse

            <nav aria-label="Paginacja użytkowników"
                class="m-2 flex flex-wrap items-center justify-between gap-3 text-sm text-gray-300">
                <p>
                    Wyświetlono {{ $uzytkownicy->firstItem() ?? 0 }}-{{ $uzytkownicy->lastItem() ?? 0 }}
                    z {{ $uzytkownicy->total() }} użytkowników.
                    Strona {{ $uzytkownicy->currentPage() }} z {{ $uzytkownicy->lastPage() }}.
                </p>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($uzytkownicy->onFirstPage())
                        <span aria-disabled="true"
                            class="cursor-not-allowed  p-2 text-gray-500"><flux:icon.chevron-double-left /></span>
                        <span aria-disabled="true"
                            class="cursor-not-allowed p-2 text-gray-500"><flux:icon.chevron-left /></span>
                    @else
                        <a href="{{ $uzytkownicy->url(1) }}"
                            class="p-2 hover:bg-main/10 hover:text-white"><flux:icon.chevron-double-left /></a>
                        <a href="{{ $uzytkownicy->previousPageUrl() }}"
                            class="p-2 hover:bg-main/10 hover:text-white"><flux:icon.chevron-left /></a>
                    @endif

                    <span>{{ $uzytkownicy->currentPage() . ' / ' . $uzytkownicy->lastPage()}}</span>

                    @if ($uzytkownicy->hasMorePages())
                        <a href="{{ $uzytkownicy->nextPageUrl() }}"
                            class="p-2 hover:bg-main/10 hover:text-white"><flux:icon.chevron-right /></a>
                        <a href="{{ $uzytkownicy->url($uzytkownicy->lastPage()) }}"
                            class="p-2 hover:bg-main/10 hover:text-white"><flux:icon.chevron-double-right /></a>
                    @else
                        <span aria-disabled="true"
                            class="cursor-not-allowed p-2 text-gray-500"><flux:icon.chevron-right /></span>
                        <span aria-disabled="true"
                            class="cursor-not-allowed p-2 text-gray-500"><flux:icon.chevron-double-right /></span>
                    @endif

                    <form action="{{ route('zawodnicy.index') }}" method="GET"
                        class="flex items-center gap-2">
                        <input type="hidden" name="name" value="{{ $filtry['name'] }}">
                        <input type="hidden" name="klubowicz" value="{{ $filtry['klubowicz'] }}">
                        <input type="hidden" name="per_page" value="{{ $filtry['per_page'] }}">
                        <label for="page" class="sr-only">Przejdź do strony</label>
                        <input id="page" type="number" name="page" min="1"
                            max="{{ $uzytkownicy->lastPage() }}"
                            value="{{ $uzytkownicy->currentPage() }}"
                            class="w-20 rounded-lg border bg-gray-800 p-2 text-white">
                        <flux:button type="submit">Przejdź</flux:button>
                    </form>
                </div>
            </nav>
        </div>
    </div>
</x-layouts::app>

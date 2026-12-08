<x-layouts::app :title="__('Sędziowie')">
    @if (session('error'))
        <div class="p-2 m-4 glass-2">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="p-2 m-4 glass-2">{{ session('success') }}</div>
    @endif

    <div class="p-4 flex w-full flex-1 flex-col">
        <nav class="flex w-full flex-nowrap overflow-x-auto">
            <a href="{{ route('turnieje.show', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">Komunikat</a>
            <a href="{{ route('rundy.index', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">Wyniki</a>
            <a href="{{ route('rundy.show', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">Rundy</a>
            @can('update', $turniej)
                <a href="{{ route('turnieje.edit', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">Edytuj turniej</a>
            @endcan
            @can('viewAny', [\App\Models\Zgloszenie::class, $turniej])
                <a href="{{ route('turnieje.zgloszenia.index', $turniej) }}" class="glass-off grow whitespace-nowrap p-2">Zgłoszenia</a>
            @endcan
            <a href="{{ route('turnieje.sedziowie.index', $turniej) }}" class="glass grow whitespace-nowrap p-2" style="border-bottom: none">Sędziowie</a>
        </nav>

        <div class="p-4 flex w-full flex-1 flex-col glass" style="border-top: none;">
            <h1 class="m-2 p-2 text-2xl font-bold tracking-tight">Sędziowie</h1>

            <h2 class="m-2 p-2 text-lg text-gray-300">Przypisani sędziowie</h2>
            @if ($accepted->isEmpty())
                <p class="p-2 m-2 text-gray-300">Ten turniej nie ma jeszcze przypisanych sędziów.</p>
            @else
                @foreach ($accepted as $assignment)
                    <div class="p-3 m-2 flex items-center gap-3 glass-2">
                        <flux:icon.user-circle class="text-main" />
                        <span class="text-white">{{ $assignment->sedzia->name }}</span>
                    </div>
                @endforeach
            @endif

            @if ($isOrganizer)
                <h2 class="m-2 mt-6 p-2 text-lg text-gray-300">Zaproszenia i zarządzanie</h2>
                <form action="{{ route('turnieje.sedziowie.invite', $turniej) }}" method="POST" class="m-2 p-3 flex flex-wrap items-end gap-3 glass-2">
                    @csrf
                    <label class="block flex-1 min-w-64">
                        <span class="block mb-2 text-sm font-medium text-gray-300">Sędzia</span>
                        <select name="sedzia_id" required class="w-full p-2 border rounded-lg bg-gray-800 text-white">
                            <option value="">Wybierz sędziego</option>
                            @foreach ($sedziowieDoZaproszenia as $sedzia)
                                <option value="{{ $sedzia->id }}">{{ $sedzia->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <flux:button type="submit" class="bg-main" icon="envelope">Wyślij zaproszenie</flux:button>
                </form>

                @if ($zaproszenia->isNotEmpty())
                    @foreach ($zaproszenia as $zaproszenie)
                        <div class="p-3 m-2 flex items-center justify-between gap-3 glass-2">
                            <span class="text-white">{{ $zaproszenie->sedzia->name }}</span>
                            @if ($zaproszenie->status === 'zaproszenie_wyslane')
                                <span class="text-yellow-300 text-sm">Oczekuje na odpowiedź</span>
                            @else
                                <span class="text-red-400 text-sm">Odrzucone</span>
                            @endif
                        </div>
                    @endforeach
                @endif
            @elseif ($judgeInvitation)
                <h2 class="m-2 mt-6 p-2 text-lg text-gray-300">Moje zaproszenie</h2>
                <div class="p-3 m-2 flex items-center justify-between gap-3 glass-2">
                    <span class="text-white">{{ $turniej->nazwa }}</span>
                    <div class="flex gap-2">
                        <form action="{{ route('turnieje.sedziowie.accept', [$turniej, auth()->user()]) }}" method="POST"
                            onsubmit="return confirm('Czy na pewno chcesz zaakceptować zaproszenie?');">
                            @csrf
                            <flux:button type="submit" class="bg-main" icon="check">Potwierdź</flux:button>
                        </form>
                        <form action="{{ route('turnieje.sedziowie.reject', [$turniej, auth()->user()]) }}" method="POST"
                            onsubmit="return confirm('Czy na pewno chcesz odrzucić zaproszenie?');">
                            @csrf
                            <flux:button type="submit" class="bg-red-500" icon="x-mark">Odrzuć</flux:button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>

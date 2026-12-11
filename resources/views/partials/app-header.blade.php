<flux:header  class="border-b border-white/10 bg-main text-white">
    <x-app-logo href="{{ route('turnieje.index') }}" wire:navigate class="text-white" />

    @if (auth()->user()?->hasRole(\App\Enums\RoleEnum::Administrator->value))
        <a href="{{ route('zawodnicy.index') }}" wire:navigate class="border-l-2 pl-4 text-sm cursor-pointer">
            Członkowie klubu
        </a>
    @endif
    {{-- <flux:navbar class="ms-6">
        
    </flux:navbar> --}}
    <flux:spacer />

    <x-desktop-user-menu />
</flux:header>
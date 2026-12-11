<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ZawodnikController extends Controller
{
    /**
     * Widok wszystkich użytkowników systemu do zarządzania przez administratora
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()?->hasRole(RoleEnum::Administrator->value), 403);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'klubowicz' => ['nullable', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $perPage = (int) ($validated['per_page'] ?? 10);
        $name = $validated['name'] ?? null;
        $klubowicz = $validated['klubowicz'] ?? null;
        $klubowicz = $klubowicz === null
            ? null
            : \in_array($klubowicz, [true, 1, '1'], true);

        return view('zawodnicy.index', [
            'uzytkownicy' => User::query()
                ->with('roles')
                ->when($name !== null && $name !== '', fn ($query) => $query->where('name', 'like', '%'.$name.'%'))
                ->when($klubowicz !== null, fn ($query) => $query->where('klubowicz', $klubowicz))
                ->orderBy('name')
                ->orderBy('id')
                ->paginate($perPage, ['*'], 'page', (int) ($validated['page'] ?? 1))
                ->withQueryString(),
            'role' => RoleEnum::cases(),
            'filtry' => [
                'name' => $validated['name'] ?? '',
                'klubowicz' => $klubowicz === null ? '' : (int) $klubowicz,
                'per_page' => $perPage,
            ],
        ]);
    }

    /**
     * Aktualizuje identyfikatory i role użytkownika przez administratora.
     */
    public function update(Request $request, User $user)
    {
        abort_unless(auth()->user()?->hasRole(RoleEnum::Administrator->value), 403);

        $validated = $request->validate([
            'pzszach_id' => ['nullable', 'string', 'max:255'],
            'fide_id' => ['nullable', 'string', 'max:255'],
            'klubowicz' => ['required', 'boolean'],
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['string', Rule::in(array_map(
                static fn (RoleEnum $role): string => $role->value,
                RoleEnum::cases(),
            ))],
        ]);

        $roles = $validated['roles'] ?? [];
        $isRemovingOwnAdministratorRole = (int) auth()->id() === (int) $user->getKey()
            && $user->hasRole(RoleEnum::Administrator->value)
            && ! in_array(RoleEnum::Administrator->value, $roles, true);

        if ($isRemovingOwnAdministratorRole) {
            return redirect()->back()->withErrors([
                'roles' => 'Nie możesz odebrać sobie roli administratora.',
            ]);
        }

        $user->update([
            'pzszach_id' => $validated['pzszach_id'] ?? null,
            'fide_id' => $validated['fide_id'] ?? null,
            'klubowicz' => $validated['klubowicz'],
        ]);
        $user->syncRoles($roles);

        return redirect()
            ->route('zawodnicy.index')
            ->with('success', 'Dane użytkownika zostały zaktualizowane.');
    }

    /**
     * Widok publicznych danych zawodnika (Profil)
     */
    public function show(Request $request, User $zawodnik)
    {
        $zawodnik->load('tytuly');
        $tytul_top = $zawodnik->najnowszyTytul();

        return view('zawodnicy.show', [
            'zawodnik' => $zawodnik,
            'tytul_top' => $tytul_top,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Turniej;
use App\Models\TurniejSedzia;
use App\Models\TurniejZawodnik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SedziaController extends Controller
{
    public function index(Turniej $turniej)
    {
        $accepted = $turniej->sedziowie()
            ->where('status', 'zaakceptowane')
            ->with('sedzia')
            ->get();

        $isOrganizer = auth()->check()
            && Gate::allows('update', $turniej);
        $judgeInvitation = null;
        $sedziowieDoZaproszenia = collect();
        $zaproszenia = collect();

        if ($isOrganizer) {
            $zaproszenia = $turniej->sedziowie()
                ->whereIn('status', ['zaproszenie_wyslane', 'odrzucone'])
                ->with('sedzia')
                ->orderByDesc('updated_at')
                ->get();

            $sedziowieDoZaproszenia = User::role(RoleEnum::Sedzia->value)
                ->whereDoesntHave('sedziowieTurnieje', function ($query) use ($turniej) {
                    $query->where('turniej_id', $turniej->getKey())
                        ->whereIn('status', ['zaproszenie_wyslane', 'zaakceptowane']);
                })
                ->orderBy('name')
                ->get()
                ->reject(fn (User $sedzia) => (int) $sedzia->getKey() === (int) $turniej->organizator_id
                    || TurniejZawodnik::query()
                        ->where('turniej_id', $turniej->getKey())
                        ->where('zawodnik_id', $sedzia->getKey())
                        ->exists()
                );
        } elseif (auth()->check() && auth()->user()->hasRole(RoleEnum::Sedzia->value)) {
            $judgeInvitation = $turniej->sedziowie()
                ->where('sedzia_id', auth()->id())
                ->where('status', 'zaproszenie_wyslane')
                ->first();
        }

        return view('sedziowie.index', [
            'turniej' => $turniej,
            'accepted' => $accepted,
            'isOrganizer' => $isOrganizer,
            'judgeInvitation' => $judgeInvitation,
            'sedziowieDoZaproszenia' => $sedziowieDoZaproszenia,
            'zaproszenia' => $zaproszenia,
        ]);
    }

    public function invite(Request $request, Turniej $turniej)
    {
        Gate::authorize('update', $turniej);

        $validated = $request->validate([
            'sedzia_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $sedzia = User::role(RoleEnum::Sedzia->value)
            ->findOrFail($validated['sedzia_id']);

        if ((int) $sedzia->getKey() === (int) $turniej->organizator_id) {
            return redirect()->back()->with('error', 'Organizator turnieju nie może być jednocześnie jego sędzią.');
        }

        $existing = TurniejSedzia::where('turniej_id', $turniej->getKey())
            ->where('sedzia_id', $sedzia->getKey())
            ->first();

        if ($existing && in_array($existing->status, ['zaproszenie_wyslane', 'zaakceptowane'], true)) {
            return redirect()->back()->with('error', 'Ten sędzia ma już aktywne przypisanie lub zaproszenie.');
        }

        TurniejSedzia::updateOrCreate(
            [
                'turniej_id' => $turniej->getKey(),
                'sedzia_id' => $sedzia->getKey(),
            ],
            ['status' => 'zaproszenie_wyslane']
        );

        return redirect()->back()->with('success', 'Zaproszenie do sędziowania zostało wysłane.');
    }

    public function accept(Turniej $turniej, User $sedzia)
    {
        $this->authorizeInvitationOwner($turniej, $sedzia);

        $acceptedAsPlayer = TurniejZawodnik::query()
            ->where('turniej_id', $turniej->getKey())
            ->where('zawodnik_id', $sedzia->getKey())
            ->exists();

        if ($acceptedAsPlayer) {
            return redirect()->back()
                ->with('error', 'Nie możesz zaakceptować zaproszenia jako sędzia, gdy jesteś już potwierdzony jako zawodnik tego turnieju.');
        }

        if ((int) $sedzia->getKey() === (int) $turniej->organizator_id) {
            return redirect()->back()
                ->with('error', 'Organizator turnieju nie może zostać jego sędzią.');
        }

        $invitation = $this->pendingInvitation($turniej, $sedzia);
        $invitation->update(['status' => 'zaakceptowane']);

        return redirect()->back()->with('success', 'Zaproszenie zostało zaakceptowane.');
    }

    public function reject(Turniej $turniej, User $sedzia)
    {
        $this->authorizeInvitationOwner($turniej, $sedzia);

        $invitation = $this->pendingInvitation($turniej, $sedzia);
        $invitation->update(['status' => 'odrzucone']);

        return redirect()->back()->with('success', 'Zaproszenie zostało odrzucone.');
    }

    private function authorizeInvitationOwner(Turniej $turniej, User $sedzia): void
    {
        abort_unless(
            auth()->check()
            && auth()->id() === $sedzia->getKey()
            && $sedzia->hasRole(RoleEnum::Sedzia->value),
            403
        );
    }

    private function pendingInvitation(Turniej $turniej, User $sedzia): TurniejSedzia
    {
        return TurniejSedzia::where('turniej_id', $turniej->getKey())
            ->where('sedzia_id', $sedzia->getKey())
            ->where('status', 'zaproszenie_wyslane')
            ->firstOrFail();
    }
}

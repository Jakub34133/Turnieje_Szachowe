<?php

namespace Tests\Feature;

use App\Enums\RoleEnum;
use App\Models\Turniej;
use App\Models\TurniejSedzia;
use App\Models\TurniejStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SedziaAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_organizer_can_invite_judge_and_judge_can_accept_it(): void
    {
        foreach (RoleEnum::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        $organizer = User::factory()->create();
        $organizer->assignRole(RoleEnum::Organizator);
        $judge = User::factory()->create(['name' => 'Sędzia Testowy']);
        $judge->assignRole(RoleEnum::Sedzia);
        $turniej = $this->createTournament($organizer);

        $this->actingAs($organizer)
            ->post(route('turnieje.sedziowie.invite', $turniej), ['sedzia_id' => $judge->id])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('turniej_sedzia', [
            'turniej_id' => $turniej->id,
            'sedzia_id' => $judge->id,
            'status' => 'zaproszenie_wyslane',
        ]);

        $this->app['auth']->forgetGuards();

        $this->actingAs($judge)
            ->get(route('turnieje.sedziowie.index', $turniej))
            ->assertOk()
            ->assertSee('Moje zaproszenie');

        $this->actingAs($judge)
            ->post(route('turnieje.sedziowie.accept', [$turniej, $judge]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('turniej_sedzia', [
            'turniej_id' => $turniej->id,
            'sedzia_id' => $judge->id,
            'status' => 'zaakceptowane',
        ]);

        $this->app['auth']->forgetGuards();
        $this->get(route('turnieje.sedziowie.index', $turniej))
            ->assertOk()
            ->assertSee('Sędzia Testowy');
    }

    public function test_only_invited_judge_can_accept_or_reject_and_rejection_is_hidden_publicly(): void
    {
        foreach (RoleEnum::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        $organizer = User::factory()->create();
        $organizer->assignRole(RoleEnum::Organizator);
        $judge = User::factory()->create(['name' => 'Zaproszony Sędzia']);
        $judge->assignRole(RoleEnum::Sedzia);
        $otherJudge = User::factory()->create();
        $otherJudge->assignRole(RoleEnum::Sedzia);
        $turniej = $this->createTournament($organizer);
        TurniejSedzia::create([
            'turniej_id' => $turniej->id,
            'sedzia_id' => $judge->id,
            'status' => 'zaproszenie_wyslane',
        ]);

        $this->actingAs($otherJudge)
            ->post(route('turnieje.sedziowie.accept', [$turniej, $judge]))
            ->assertForbidden();

        $this->actingAs($judge)
            ->post(route('turnieje.sedziowie.reject', [$turniej, $judge]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('turniej_sedzia', [
            'turniej_id' => $turniej->id,
            'sedzia_id' => $judge->id,
            'status' => 'odrzucone',
        ]);

        $this->app['auth']->forgetGuards();
        $this->get(route('turnieje.sedziowie.index', $turniej))
            ->assertOk()
            ->assertDontSee('Zaproszony Sędzia');
    }

    private function createTournament(User $organizer): Turniej
    {
        $status = TurniejStatus::firstOrCreate(['nazwa' => 'Planowany']);

        return Turniej::create([
            'organizator_id' => $organizer->id,
            'status_id' => $status->id,
            'nazwa' => 'Turniej testowy',
            'liczba_rund' => 1,
            'miejsce' => 'Warszawa',
            'data_rozpoczecia' => '2026-12-10',
            'data_zakonczenia' => '2026-12-10',
            'tempo_gry' => '90+30',
            'rodzaj_szachow' => 'Klasyczne',
            'liczba_zawodnikow' => 0,
            'limit_zawodnikow' => 20,
        ]);
    }
}

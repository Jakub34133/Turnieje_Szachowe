<?php

namespace Tests\Feature;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ZawodnikManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_can_view_member_management(): void
    {
        $administrator = $this->createUserWithRole(RoleEnum::Administrator);
        $member = User::factory()->create(['name' => 'Członek testowy']);

        $this->actingAs($administrator)
            ->get(route('zawodnicy.index'))
            ->assertOk()
            ->assertSee('Członek testowy')
            ->assertSee('ID PZSzach')
            ->assertSee('ID FIDE')
            ->assertSee('Członkowie klubu')
            ->assertSee('Należy do klubu: Nie')
            ->assertSee('x-on:click="open = !open"', false)
            ->assertSee('href="'.route('zawodnicy.index').'"', false);

        $this->actingAs($member)
            ->get(route('zawodnicy.index'))
            ->assertForbidden();

        $this->actingAs($member)
            ->get(route('turnieje.index'))
            ->assertOk()
            ->assertDontSee('href="'.route('zawodnicy.index').'"', false);

        $this->actingAs($member)
            ->patch(route('zawodnicy.update', $administrator), [
                'pzszach_id' => 'P-123',
                'fide_id' => 'F-123',
                'roles' => [RoleEnum::Administrator->value],
            ])
            ->assertForbidden();
    }

    public function test_administrator_can_update_identifiers_and_assign_multiple_roles(): void
    {
        foreach (RoleEnum::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        $administrator = $this->createUserWithRole(RoleEnum::Administrator);
        $member = User::factory()->create();

        $this->actingAs($administrator)
            ->patch(route('zawodnicy.update', $member), [
                'pzszach_id' => 'P-123',
                'fide_id' => 'F-456',
                'klubowicz' => '1',
                'roles' => [
                    RoleEnum::Organizator->value,
                    RoleEnum::Sedzia->value,
                ],
            ])
            ->assertRedirect(route('zawodnicy.index'))
            ->assertSessionHas('success');

        $member->refresh();

        $this->assertSame('P-123', $member->pzszach_id);
        $this->assertSame('F-456', $member->fide_id);
        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'klubowicz' => true,
        ]);
        $this->assertTrue($member->hasAllRoles([
            RoleEnum::Organizator->value,
            RoleEnum::Sedzia->value,
        ]));

        $this->actingAs($administrator)
            ->patch(route('zawodnicy.update', $member), [
                'pzszach_id' => 'P-123',
                'fide_id' => 'F-456',
                'klubowicz' => '0',
                'roles' => [
                    RoleEnum::Organizator->value,
                    RoleEnum::Sedzia->value,
                ],
            ])
            ->assertRedirect(route('zawodnicy.index'));

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'klubowicz' => false,
        ]);
    }

    public function test_member_list_filters_by_name_and_membership_and_supports_page_navigation(): void
    {
        $administrator = $this->createUserWithRole(RoleEnum::Administrator);
        $firstClubMember = User::factory()->create([
            'name' => 'Jan Testowy Alfa',
            'klubowicz' => true,
        ]);
        $secondClubMember = User::factory()->create([
            'name' => 'Jan Testowy Beta',
            'klubowicz' => true,
        ]);
        $nonClubMember = User::factory()->create([
            'name' => 'Jan Testowy Gamma',
            'klubowicz' => false,
        ]);
        User::factory()->create([
            'name' => 'Anna Klubowa',
            'klubowicz' => true,
        ]);

        $this->actingAs($administrator)
            ->get(route('zawodnicy.index', [
                'name' => 'Jan Testowy',
                'klubowicz' => '1',
                'per_page' => 1,
            ]))
            ->assertOk()
            ->assertSee($firstClubMember->name)
            ->assertDontSee($secondClubMember->name)
            ->assertDontSee($nonClubMember->name)
            ->assertSee('Strona 1 z 2.')
            ->assertSee('name="page"', false)
            ->assertSee('page=2', false)
            ->assertSee('klubowicz=1', false)
            ->assertSee('Następna')
            ->assertSee('Ostatnia');

        $this->actingAs($administrator)
            ->get(route('zawodnicy.index', [
                'name' => 'Jan Testowy',
                'klubowicz' => '1',
                'per_page' => 1,
                'page' => 2,
            ]))
            ->assertOk()
            ->assertSee($secondClubMember->name)
            ->assertDontSee($firstClubMember->name)
            ->assertSee('Strona 2 z 2.');

        $this->actingAs($administrator)
            ->get(route('zawodnicy.index', [
                'name' => 'Jan Testowy',
                'klubowicz' => '0',
                'per_page' => 10,
            ]))
            ->assertOk()
            ->assertSee($nonClubMember->name)
            ->assertDontSee($firstClubMember->name);
    }

    public function test_member_list_rejects_page_sizes_above_the_limit(): void
    {
        $administrator = $this->createUserWithRole(RoleEnum::Administrator);

        $this->actingAs($administrator)
            ->get(route('zawodnicy.index', ['per_page' => 101]))
            ->assertSessionHasErrors('per_page');
    }

    public function test_administrator_cannot_remove_own_administrator_role(): void
    {
        foreach (RoleEnum::cases() as $role) {
            Role::findOrCreate($role->value, 'web');
        }

        $administrator = $this->createUserWithRole(RoleEnum::Administrator);

        $this->actingAs($administrator)
            ->patch(route('zawodnicy.update', $administrator), [
                'pzszach_id' => null,
                'fide_id' => null,
                'klubowicz' => '0',
                'roles' => [RoleEnum::Organizator->value],
            ])
            ->assertSessionHasErrors('roles');

        $this->assertTrue($administrator->fresh()->hasRole(RoleEnum::Administrator->value));
    }

    private function createUserWithRole(RoleEnum $role): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate($role->value, 'web'));

        return $user;
    }
}

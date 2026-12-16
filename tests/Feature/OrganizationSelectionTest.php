<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrganizationSelectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_membership_gets_guidance_and_logout_button(): void
    {
        $user = User::factory()->create();

        $this->createOrganization('Organisasi Uji');

        $this->actingAs($user)
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertSee('Akun Anda belum terdaftar sebagai anggota organisasi aktif')
            ->assertSee('Hubungi Admin atau Super Admin')
            ->assertSee(route('logout'), false)
            ->assertDontSee('Organisasi Uji');
    }

    public function test_user_with_active_membership_sees_the_organization(): void
    {
        $user = User::factory()->create();
        $organization = $this->createOrganization('Organisasi Uji');
        $role = Role::create([
            'name' => 'anggota',
            'display_name' => 'Anggota',
        ]);

        $user->organizations()->attach($organization->id, [
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertSee('Organisasi Uji')
            ->assertSee('Pilih Organisasi');
    }

    public function test_inactive_membership_is_not_offered(): void
    {
        $user = User::factory()->create();
        $organization = $this->createOrganization('Organisasi Uji');
        $role = Role::create([
            'name' => 'anggota',
            'display_name' => 'Anggota',
        ]);

        $user->organizations()->attach($organization->id, [
            'role_id' => $role->id,
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertDontSee('Organisasi Uji')
            ->assertSee('Akun Anda belum terdaftar sebagai anggota organisasi aktif');
    }

    public function test_user_cannot_select_an_organization_without_membership(): void
    {
        $user = User::factory()->create();
        $organization = $this->createOrganization('Organisasi Uji');

        $this->actingAs($user)
            ->post(route('organizations.select'), [
                'organization_id' => $organization->id,
            ])
            ->assertNotFound();
    }

    public function test_system_admin_sees_all_active_organizations(): void
    {
        $admin = User::factory()->systemAdmin()->create();

        $this->createOrganization('Organisasi Aktif');
        $this->createOrganization('Organisasi Nonaktif', false);

        $this->actingAs($admin)
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertSee('Organisasi Aktif')
            ->assertDontSee('Organisasi Nonaktif');
    }

    private function createOrganization(string $name, bool $isActive = true): Organization
    {
        return Organization::create([
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'type' => 'organisasi',
            'description' => 'Organisasi untuk pengujian.',
            'is_active' => $isActive,
        ]);
    }
}

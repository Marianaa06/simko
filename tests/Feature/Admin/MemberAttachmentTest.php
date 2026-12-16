<?php

namespace Tests\Feature\Admin;

use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class MemberAttachmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_system_admin_can_attach_an_existing_user_to_an_organization(): void
    {
        $admin = User::factory()->systemAdmin()->create();
        $organization = $this->createOrganization('Organisasi Uji');
        $role = $this->createRole('anggota', 'Anggota');
        $user = User::factory()->unverified()->create([
            'name' => 'User Register',
            'email' => 'user.register@example.com',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.members.attach'))
            ->assertOk()
            ->assertSee('user.register@example.com');

        $this->actingAs($admin)
            ->post(route('admin.members.attach.store'), [
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'role_id' => $role->id,
            ])
            ->assertRedirect(route('admin.members.index', [
                'organization_id' => $organization->id,
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('organization_user', [
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        // User yang sebelumnya mentok di /organizations kini bisa melihat organisasinya.
        $this->actingAs($user)
            ->get(route('organizations.index'))
            ->assertOk()
            ->assertSee('Organisasi Uji');
    }

    public function test_already_active_member_cannot_be_attached_twice(): void
    {
        $admin = User::factory()->systemAdmin()->create();
        $organization = $this->createOrganization('Organisasi Uji');
        $role = $this->createRole('anggota', 'Anggota');
        $user = User::factory()->create();

        $user->organizations()->attach($organization->id, [
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.members.attach.store'), [
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'role_id' => $role->id,
            ])
            ->assertRedirect(route('admin.members.attach', [
                'organization_id' => $organization->id,
            ]))
            ->assertSessionHas('error');

        $this->assertSame(1, $user->organizations()->count());
    }

    public function test_inactive_membership_is_reactivated(): void
    {
        $admin = User::factory()->systemAdmin()->create();
        $organization = $this->createOrganization('Organisasi Uji');
        $role = $this->createRole('anggota', 'Anggota');
        $user = User::factory()->create();

        $user->organizations()->attach($organization->id, [
            'role_id' => $role->id,
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.members.attach.store'), [
                'user_id' => $user->id,
                'organization_id' => $organization->id,
                'role_id' => $role->id,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('organization_user', [
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'is_active' => true,
        ]);
    }

    public function test_organization_admin_cannot_attach_to_another_organization(): void
    {
        $activeOrganization = $this->createOrganization('Organisasi Aktif');
        $otherOrganization = $this->createOrganization('Organisasi Lain');
        $role = $this->createRole('admin', 'Admin');
        $memberRole = $this->createRole('anggota', 'Anggota');

        $admin = User::factory()->create();
        $admin->organizations()->attach($activeOrganization->id, [
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $user = User::factory()->create();

        $this->actingAs($admin)
            ->withSession(['active_organization_id' => $activeOrganization->id])
            ->post(route('admin.members.attach.store'), [
                'user_id' => $user->id,
                'organization_id' => $otherOrganization->id,
                'role_id' => $memberRole->id,
            ])
            ->assertForbidden();
    }

    public function test_non_super_admin_cannot_attach_a_system_account(): void
    {
        $admin = User::factory()->systemAdmin()->create();
        $organization = $this->createOrganization('Organisasi Uji');
        $role = $this->createRole('anggota', 'Anggota');
        $systemUser = User::factory()->systemAdmin()->create();

        $this->actingAs($admin)
            ->post(route('admin.members.attach.store'), [
                'user_id' => $systemUser->id,
                'organization_id' => $organization->id,
                'role_id' => $role->id,
            ])
            ->assertForbidden();
    }

    private function createOrganization(string $name): Organization
    {
        return Organization::create([
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'type' => 'organisasi',
            'description' => 'Organisasi untuk pengujian.',
            'is_active' => true,
        ]);
    }

    private function createRole(string $name, string $displayName): Role
    {
        return Role::create([
            'name' => $name,
            'display_name' => $displayName,
        ]);
    }
}

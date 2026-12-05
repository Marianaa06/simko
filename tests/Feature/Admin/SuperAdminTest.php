<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_super_admin_can_access_system_role_route(): void
    {
        $admin = User::factory()->systemAdmin()->create();
        $superAdmin = User::factory()->superAdmin()->create();
        $member = User::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.members.update-system-role', $member))
            ->assertForbidden();

        $this->actingAs($superAdmin)
            ->patch(route('admin.members.update-system-role', $member), ['is_super_admin' => 1])
            ->assertRedirect();

        $this->assertTrue($member->fresh()->isSuperAdmin());
    }

    public function test_super_admin_cannot_demote_self(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->patch(route('admin.members.update-system-role', $superAdmin), ['is_super_admin' => 0])
            ->assertRedirect();

        $this->assertTrue($superAdmin->fresh()->isSuperAdmin());
    }

    public function test_super_admin_can_view_members_page(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)
            ->get(route('admin.members.index'))
            ->assertOk()
            ->assertSee('Akun Sistem');
    }

    public function test_super_admin_can_block_and_unblock_members(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $member = User::factory()->create();

        $this->actingAs($superAdmin)
            ->patch(route('admin.members.block', $member))
            ->assertRedirect();

        $this->assertTrue($member->fresh()->isBlocked());

        $this->actingAs($superAdmin)
            ->patch(route('admin.members.unblock', $member))
            ->assertRedirect();

        $this->assertFalse($member->fresh()->isBlocked());
    }

    public function test_system_admin_can_unblock_regular_member(): void
    {
        $admin = User::factory()->systemAdmin()->create();
        $member = User::factory()->blocked()->create();

        $this->actingAs($admin)
            ->patch(route('admin.members.unblock', $member))
            ->assertRedirect();

        $this->assertFalse($member->fresh()->isBlocked());
    }

    public function test_system_admin_cannot_manage_other_system_accounts(): void
    {
        $admin = User::factory()->systemAdmin()->create();
        $otherAdmin = User::factory()->systemAdmin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.members.block', $otherAdmin))
            ->assertForbidden();
    }
}

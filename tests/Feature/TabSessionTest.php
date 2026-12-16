<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TabSessionTest extends TestCase
{
    use RefreshDatabase;

    private function actingUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    private function claim(string $token, string $path): void
    {
        $this->postJson(route('tab-session.claim'), [
            'tab_token' => $token,
            'current_path' => $path,
        ])->assertOk()->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');
    }

    private function tabIsActive(string $token, string $path): bool
    {
        $response = $this->getJson(route('tab-session.status', [
            'tab_token' => $token,
            'current_path' => $path,
        ]))->assertOk()->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');

        return (bool) $response->json('active');
    }

    public function test_same_url_in_new_tab_claims_active_and_old_tab_is_redirected(): void
    {
        $this->actingUser();

        $this->claim('tab-lama', '/dashboard');
        $this->claim('tab-baru', '/dashboard');

        $this->assertFalse($this->tabIsActive('tab-lama', '/dashboard'));
        $this->assertTrue($this->tabIsActive('tab-baru', '/dashboard'));

        // Tab lama ditampilkan halaman login (tanpa logout) agar tab lain tetap aktif.
        $this->get(route('tab-session.expired'))
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private')
            ->assertSee('ACCOUNT LOGIN')
            ->assertSee('Tab ini tidak aktif karena URL yang sama dibuka di tab lain');
        $this->assertAuthenticated();
    }

    public function test_old_tab_becomes_active_again_when_taking_over_tab_moves_to_another_feature(): void
    {
        $this->actingUser();

        $this->claim('tab-lama', '/dashboard');
        $this->claim('tab-baru', '/dashboard'); // tab baru mengambil alih
        $this->assertFalse($this->tabIsActive('tab-lama', '/dashboard'));

        // URL di tab baru diganti ke halaman lain: kedua tab harus aktif.
        $this->claim('tab-baru', '/pengajuan-dana/create');

        $this->assertTrue($this->tabIsActive('tab-baru', '/pengajuan-dana/create'));
        $this->assertTrue($this->tabIsActive('tab-lama', '/dashboard'));
        $this->assertAuthenticated();
    }

    public function test_copied_url_changed_in_new_tab_keeps_both_tabs_active(): void
    {
        $this->actingUser();

        // Tab A membuka dashboard, URL-nya disalin ke tab B.
        $this->claim('tab-a', '/dashboard');
        $this->claim('tab-b', '/dashboard');

        // Di tab B, URL diganti ke halaman lain sebelum tab A dicek.
        $this->claim('tab-b', '/pasien');

        $this->assertTrue($this->tabIsActive('tab-a', '/dashboard'));
        $this->assertTrue($this->tabIsActive('tab-b', '/pasien'));
        $this->assertAuthenticated();
    }

    public function test_unrelated_tab_on_another_feature_cannot_cancel_revocation(): void
    {
        $this->actingUser();

        // Tab A aktif di dashboard, tab C sudah terbuka di fitur lain.
        $this->claim('tab-a', '/dashboard');
        $this->claim('tab-c', '/pasien');

        // URL dashboard disalin ke tab B: tab A harus dicabut, tab B aktif.
        $this->claim('tab-b', '/dashboard');

        // Polling tab C di fitur lain TIDAK boleh mengembalikan tab A.
        $this->assertTrue($this->tabIsActive('tab-c', '/pasien'));
        $this->assertFalse($this->tabIsActive('tab-a', '/dashboard'));
        $this->assertTrue($this->tabIsActive('tab-b', '/dashboard'));

        // Baru tab B (pengambil alih) yang pindah halaman boleh membatalkan.
        $this->claim('tab-b', '/laporan');

        $this->assertTrue($this->tabIsActive('tab-a', '/dashboard'));
        $this->assertTrue($this->tabIsActive('tab-b', '/laporan'));
        $this->assertTrue($this->tabIsActive('tab-c', '/pasien'));
        $this->assertAuthenticated();
    }

    public function test_different_feature_url_in_new_tab_keeps_both_tabs_active(): void
    {
        $this->actingUser();

        $this->claim('tab-satu', '/dashboard');
        $this->claim('tab-dua', '/pengajuan-dana/create');

        $this->assertTrue($this->tabIsActive('tab-satu', '/dashboard'));
        $this->assertTrue($this->tabIsActive('tab-dua', '/pengajuan-dana/create'));
        $this->assertAuthenticated();
    }

    public function test_tab_session_endpoints_require_authentication(): void
    {
        // Browser/aplikasi lain belum login: semua endpoint tab ditolak.
        $this->postJson(route('tab-session.claim'), [
            'tab_token' => 'tab-baru',
            'current_path' => '/dashboard',
        ])->assertUnauthorized();

        $this->getJson(route('tab-session.status', [
            'tab_token' => 'tab-baru',
            'current_path' => '/dashboard',
        ]))->assertUnauthorized();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}

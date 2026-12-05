<?php

namespace Tests\Feature\Security;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\UserAgreement;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FieldEncryptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_log_values_are_encrypted_at_rest_but_readable_through_the_model(): void
    {
        app(AuditLogService::class)->record(
            action: 'TEST_AUDIT',
            module: 'Keamanan',
            description: 'Verifikasi enkripsi audit log.',
            oldValues: ['kredensial' => 'nilai-lama'],
            newValues: ['kredensial' => 'nilai-baru'],
        );

        $raw = DB::table('audit_logs')->latest('id')->first();

        $this->assertStringNotContainsString('nilai-baru', (string) $raw->new_values);
        $this->assertStringNotContainsString('nilai-lama', (string) $raw->old_values);
        $this->assertStringNotContainsString('127.0.0.1', (string) $raw->ip_address);

        $log = AuditLog::latest('id')->first();

        $this->assertSame(['kredensial' => 'nilai-baru'], $log->new_values);
        $this->assertSame(['kredensial' => 'nilai-lama'], $log->old_values);
        $this->assertSame(request()->ip(), $log->ip_address);
    }

    public function test_agreement_ip_and_user_agent_are_encrypted_at_rest(): void
    {
        $agreement = UserAgreement::create([
            'user_id' => User::factory()->create()->id,
            'document_type' => 'tos',
            'version' => '1.0',
            'accepted_at' => now(),
            'ip_address' => '192.168.1.55',
            'user_agent' => 'AgenPenguji/1.0',
        ]);

        $raw = DB::table('user_agreements')->where('id', $agreement->id)->first();

        $this->assertStringNotContainsString('192.168.1.55', (string) $raw->ip_address);
        $this->assertStringNotContainsString('AgenPenguji', (string) $raw->user_agent);

        $this->assertSame('192.168.1.55', $agreement->fresh()->ip_address);
        $this->assertSame('AgenPenguji/1.0', $agreement->fresh()->user_agent);
    }

    public function test_session_payload_encryption_is_enabled(): void
    {
        $this->assertTrue(config('session.encrypt'));
    }
}

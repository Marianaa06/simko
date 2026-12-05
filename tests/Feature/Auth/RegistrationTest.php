<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());

        RateLimiter::clear('registration:'.request()->ip());
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_registration_screen_requires_legal_consent(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="accepted_terms"', false)
            ->assertSee(route('legal.terms-of-service'))
            ->assertSee(route('legal.terms-and-conditions'))
            ->assertSee(route('legal.privacy-policy'));
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'accepted_terms' => '1',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_registration_requires_accepting_the_legal_documents(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('accepted_terms');

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }

    public function test_registration_records_legal_agreements(): void
    {
        $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'accepted_terms' => '1',
        ])->assertSessionHasNoErrors();

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertCount(3, $user->agreements);

        $this->assertSame(
            ['privacy', 'tc', 'tos'],
            $user->agreements->pluck('document_type')->sort()->values()->all()
        );

        foreach ($user->agreements as $agreement) {
            $this->assertSame((string) config('legal.version'), $agreement->version);
            $this->assertInstanceOf(\DateTimeInterface::class, $agreement->accepted_at);
        }
    }

    public function test_registration_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('register.store'), [
                'name' => 'John Doe',
                'email' => "test{$i}@example.com",
                'password' => 'password',
                'password_confirmation' => 'password',
                'accepted_terms' => '1',
            ]);
        }

        $this->post(route('register.store'), [
            'name' => 'John Doe',
            'email' => 'test-terakhir@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'accepted_terms' => '1',
        ])->assertStatus(429);
    }
}

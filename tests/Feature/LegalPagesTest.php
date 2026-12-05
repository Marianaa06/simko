<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_terms_of_service_page_can_be_rendered(): void
    {
        $this->get(route('legal.terms-of-service'))
            ->assertOk()
            ->assertSee('Syarat Layanan')
            ->assertSee('Versi 1.0');
    }

    public function test_terms_and_conditions_page_can_be_rendered(): void
    {
        $this->get(route('legal.terms-and-conditions'))
            ->assertOk()
            ->assertSee('Syarat &amp; Ketentuan', false)
            ->assertSee('Larangan Penggunaan');
    }

    public function test_privacy_policy_page_can_be_rendered(): void
    {
        $this->get(route('legal.privacy-policy'))
            ->assertOk()
            ->assertSee('Kebijakan Privasi')
            ->assertSee('Data yang Kami Kumpulkan');
    }

    public function test_login_page_links_to_legal_documents(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('legal.terms-of-service'))
            ->assertSee(route('legal.terms-and-conditions'))
            ->assertSee(route('legal.privacy-policy'));
    }

    public function test_register_page_links_to_legal_documents(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('legal.terms-of-service'))
            ->assertSee(route('legal.terms-and-conditions'))
            ->assertSee(route('legal.privacy-policy'));
    }

    public function test_welcome_page_links_to_legal_documents(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('legal.terms-of-service'))
            ->assertSee(route('legal.privacy-policy'));
    }
}

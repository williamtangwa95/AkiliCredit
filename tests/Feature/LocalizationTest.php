<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_switch_locale_to_english_and_swahili(): void
    {
        // 1. Switch to English
        $response = $this->get(route('lang.switch', 'en'));
        $response->assertSessionHas('locale', 'en');

        // 2. Switch to Swahili
        $response = $this->get(route('lang.switch', 'sw'));
        $response->assertSessionHas('locale', 'sw');
    }

    public function test_login_page_renders_with_active_locale(): void
    {
        // English
        $response = $this->withSession(['locale' => 'en'])->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('Log In');
        $response->assertSee('Email Address');

        // Swahili
        $response = $this->withSession(['locale' => 'sw'])->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('Ingia');
        $response->assertSee('Barua Pepe (Email)');
    }

    public function test_authenticated_dashboard_renders_with_active_locale(): void
    {
        $user = User::factory()->create([
            'role' => 'director',
            'status' => 'Active',
        ]);

        // English session
        $response = $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Main Dashboard');
        $response->assertSee('Accounts Receivable');

        // Swahili session
        $response = $this->actingAs($user)
            ->withSession(['locale' => 'sw'])
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashbodi Kuu');
        $response->assertSee('Kukopesha (Receivables)');
    }
}

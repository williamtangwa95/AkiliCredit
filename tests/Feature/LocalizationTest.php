<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_always_renders_in_swahili(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Ingia');
        $response->assertSee('Barua Pepe (Email)');
        $response->assertDontSee('lang/en');
    }

    public function test_authenticated_dashboard_always_renders_in_swahili(): void
    {
        $user = User::factory()->create([
            'role' => 'director',
            'status' => 'Active',
        ]);

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee(__('Main Dashboard', [], 'sw'));
        $response->assertSee(__('Accounts Receivable', [], 'sw'));
        $response->assertDontSee('lang/en');
    }
}

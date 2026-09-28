<?php

namespace Tests\Feature;

use App\Models\Borrower;
use App\Models\CustomLoan;
use App\Models\Debt;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DebtTrackFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('DebtTrack');
    }

    public function test_user_can_login_and_view_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'director',
            'status' => 'Active',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Madeni ya Wauzaji');
        $response->assertSee('Mikopo ya Wateja');
    }

    public function test_custom_loans_list_and_create_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/custom-loans');
        $response->assertStatus(200);

        $createResponse = $this->actingAs($user)->get('/custom-loans/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Mpangilio wa Awamu za Malipo');
    }

    public function test_supplier_debts_list_and_create_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/supplier-debts');
        $response->assertStatus(200);
        $response->assertSee('Madeni ya Wauzaji');
    }

    public function test_borrowers_directory_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/borrowers');
        $response->assertStatus(200);
        $response->assertSee('Orodha ya Wakopaji');
    }

    public function test_reports_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/reports');
        $response->assertStatus(200);
        $response->assertSee('Ripoti ya Madeni ya Wauzaji');
    }
}

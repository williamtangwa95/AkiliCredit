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
        $response->assertSee('DebtTrack');
    }

    public function test_custom_loans_list_and_create_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/custom-loans');
        $response->assertStatus(200);

        $createResponse = $this->actingAs($user)->get('/custom-loans/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('installment_frequency');
    }

    public function test_supplier_debts_list_and_create_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);
        $supplier = Supplier::create([
            'name' => 'John Doe',
            'company' => 'Supplier Co',
            'phone' => '0712345678',
            'status' => 'Active',
        ]);
        Debt::create([
            'invoice_number' => 'INV-001',
            'supplier_id' => $supplier->id,
            'user_id' => $user->id,
            'invoice_date' => now()->subDays(10),
            'deadline_date' => now()->addDays(20),
            'total_amount' => 500000,
            'remaining_amount' => 500000,
        ]);

        $response = $this->actingAs($user)->get('/supplier-debts');
        $response->assertStatus(200);
        $response->assertSee('INV-001');
    }

    public function test_borrowers_directory_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/borrowers');
        $response->assertStatus(200);
    }

    public function test_reports_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/reports');
        $response->assertStatus(200);
    }
}

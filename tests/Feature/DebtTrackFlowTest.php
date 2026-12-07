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
        $response->assertSee('AkiliCredit System');
    }

    public function test_user_can_login_and_view_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'director',
            'status' => 'Active',
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('AkiliCredit System');
    }

    public function test_custom_loans_list_and_create_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/custom-loans');
        $response->assertStatus(200);
        $response->assertSee('Total Amount');
        $response->assertSee('Amount Paid');
        $response->assertSee('Remaining Balance');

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

        $response = $this->actingAs($user)->get('/creditors-debts');
        $response->assertStatus(200);
        $response->assertSee('INV-001');
    }

    public function test_borrowers_directory_page(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);

        $response = $this->actingAs($user)->get('/borrowers');
        $response->assertStatus(200);
    }

    public function test_custom_loan_creation_with_formatted_amounts(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);
        $borrower = Borrower::create([
            'full_name' => 'Amani Juma',
            'phone_number' => '0712345678',
            'status' => 'Active',
        ]);

        $response = $this->actingAs($user)->post('/custom-loans', [
            'borrower_id' => $borrower->id,
            'principal_amount' => '1,500,000',
            'interest_amount' => '150,000',
            'total_payable_amount' => '1,650,000',
            'installment_frequency' => 'Weekly',
            'total_installments' => 4,
            'start_date' => now()->format('Y-m-d'),
            'notification_target' => 'both',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('custom_loans', [
            'borrower_id' => $borrower->id,
            'principal_amount' => 1500000,
            'total_payable_amount' => 1650000,
        ]);
    }

    public function test_supplier_debt_creation_with_formatted_amounts(): void
    {
        $user = User::factory()->create(['role' => 'director', 'status' => 'Active']);
        $supplier = Supplier::create([
            'name' => 'Jane Doe',
            'company' => 'Wholesale Supplies Ltd',
            'phone' => '0788123456',
            'status' => 'Active',
        ]);

        $response = $this->actingAs($user)->post('/creditors-debts', [
            'supplier_id' => $supplier->id,
            'invoice_number' => 'INV-999',
            'total_amount' => '2,500,000',
            'invoice_date' => now()->format('Y-m-d'),
            'deadline_date' => now()->addDays(30)->format('Y-m-d'),
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('debts', [
            'invoice_number' => 'INV-999',
            'total_amount' => 2500000,
            'remaining_amount' => 2500000,
        ]);
    }
}

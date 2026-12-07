<?php

namespace Tests\Feature;

use App\Models\Borrower;
use App\Models\Business;
use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhaseOneLendingTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_view_dashboard_and_register_business_with_owner(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'status' => 'Active',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('super-admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Super Admin');

        $response = $this->actingAs($superAdmin)->post(route('super-admin.businesses.store'), [
            'business_name' => 'Tumaini Microfinance',
            'registration_number' => 'BRELA-2026-100',
            'business_phone' => '0712111222',
            'business_email' => 'info@tumaini.co.tz',
            'business_address' => 'Morogoro Mjini',
            'business_status' => 'active',
            'owner_first_name' => 'Juma',
            'owner_last_name' => 'Bakari',
            'owner_gender' => 'male',
            'owner_phone' => '0713222333',
            'owner_nida_number' => '19900101-12345-00001-12',
            'owner_email' => 'juma@tumaini.co.tz',
            'owner_password' => 'secret123',
            'owner_password_confirmation' => 'secret123',
        ]);

        $business = Business::where('name', 'Tumaini Microfinance')->firstOrFail();
        $response->assertRedirect(route('super-admin.businesses.show', $business));

        $owner = User::where('email', 'juma@tumaini.co.tz')->firstOrFail();
        $this->assertSame('owner', $owner->role);
        $this->assertSame('Juma', $owner->first_name);
        $this->assertSame('Bakari', $owner->last_name);
        $this->assertSame('male', $owner->gender);
        $this->assertSame($business->id, $owner->business_id);
        $this->assertSame($owner->id, $business->owner_id);
    }

    public function test_non_super_admin_cannot_access_super_admin_routes(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
            'status' => 'Active',
        ]);

        $this->actingAs($owner)
            ->get(route('super-admin.dashboard'))
            ->assertStatus(403);

        $this->actingAs($owner)
            ->get(route('super-admin.businesses.index'))
            ->assertStatus(403);
    }

    public function test_owner_can_create_group_with_minimum_five_members(): void
    {
        $owner = User::factory()->create([
            'role' => 'owner',
            'status' => 'Active',
        ]);
        $business = Business::create([
            'name' => 'Amani Lending',
            'status' => 'active',
            'owner_id' => $owner->id,
        ]);
        $owner->update(['business_id' => $business->id]);

        // Reject min_members < 5
        $this->actingAs($owner)
            ->post(route('groups.store'), [
                'name' => 'Kikundi Kidogo',
                'location' => 'Msamvu',
                'registered_date' => '2026-12-01',
                'min_members' => 3,
                'status' => 'active',
            ])
            ->assertSessionHasErrors('min_members');

        // Accept valid group
        $response = $this->actingAs($owner)->post(route('groups.store'), [
            'name' => 'Kikundi cha Amani',
            'location' => 'Msamvu, Morogoro',
            'registered_date' => '2026-12-01',
            'min_members' => 5,
            'status' => 'active',
        ]);

        $group = Group::where('name', 'Kikundi cha Amani')->firstOrFail();
        $response->assertRedirect(route('groups.show', $group));
        $this->assertSame($business->id, $group->business_id);
        $this->assertSame(5, $group->min_members);
    }

    public function test_owner_can_assign_borrower_with_pdfs_and_same_group_guarantor_rule(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create([
            'role' => 'owner',
            'status' => 'Active',
        ]);
        $business = Business::create([
            'name' => 'Amani Lending',
            'status' => 'active',
            'owner_id' => $owner->id,
        ]);
        $owner->update(['business_id' => $business->id]);

        $groupA = Group::create([
            'business_id' => $business->id,
            'created_by' => $owner->id,
            'name' => 'Kikundi A',
            'location' => 'Kihonda',
            'registered_date' => '2026-12-01',
            'min_members' => 5,
            'status' => 'active',
        ]);

        $groupB = Group::create([
            'business_id' => $business->id,
            'created_by' => $owner->id,
            'name' => 'Kikundi B',
            'location' => 'Mazimbu',
            'registered_date' => '2026-12-01',
            'min_members' => 5,
            'status' => 'active',
        ]);

        $memberInA = Borrower::create([
            'business_id' => $business->id,
            'group_id' => $groupA->id,
            'first_name' => 'Neema',
            'middle_name' => 'John',
            'last_name' => 'Mushi',
            'full_name' => 'Neema John Mushi',
            'phone_number' => '0711000111',
            'status' => 'Active',
        ]);

        $memberInB = Borrower::create([
            'business_id' => $business->id,
            'group_id' => $groupB->id,
            'first_name' => 'Said',
            'middle_name' => 'Ali',
            'last_name' => 'Omar',
            'full_name' => 'Said Ali Omar',
            'phone_number' => '0711000222',
            'status' => 'Active',
        ]);

        $pdf = fn (string $name) => UploadedFile::fake()->create($name, 100, 'application/pdf');

        // 1. Reject non-PDF attachment
        $nonPdf = UploadedFile::fake()->image('photo.jpg');
        $this->actingAs($owner)->post(route('borrowers.store'), [
            'group_id' => $groupA->id,
            'first_name' => 'Asha',
            'middle_name' => 'Musa',
            'last_name' => 'Khamis',
            'nickname' => 'Mama Asha',
            'marital_status' => 'ameoa',
            'housing_status' => 'amepanga',
            'phone_number' => '0711000333',
            'collateral_description' => 'TV Samsung 43 inch',
            'id_document_pdf' => $nonPdf,
            'local_gov_letter_pdf' => $pdf('barua.pdf'),
            'loan_application_form_pdf' => $pdf('fomu.pdf'),
            'guarantor_borrower_id' => $memberInA->id,
            'guarantor_name' => 'Neema John Mushi',
            'guarantor_phone' => '0711000111',
            'guarantor_id_number' => 'NIDA-123',
            'guarantor_collateral' => 'Friji',
            'guarantor_attachment_pdf' => $pdf('mdhamini.pdf'),
            'status' => 'Active',
        ])->assertSessionHasErrors('id_document_pdf');

        // 2. Reject guarantor from DIFFERENT group (Group B)
        $this->actingAs($owner)->post(route('borrowers.store'), [
            'group_id' => $groupA->id,
            'first_name' => 'Asha',
            'middle_name' => 'Musa',
            'last_name' => 'Khamis',
            'nickname' => 'Mama Asha',
            'marital_status' => 'ameoa',
            'housing_status' => 'amepanga',
            'phone_number' => '0711000333',
            'collateral_description' => 'TV Samsung 43 inch',
            'id_document_pdf' => $pdf('id.pdf'),
            'local_gov_letter_pdf' => $pdf('barua.pdf'),
            'loan_application_form_pdf' => $pdf('fomu.pdf'),
            'guarantor_borrower_id' => $memberInB->id,
            'guarantor_name' => 'Said Ali Omar',
            'guarantor_phone' => '0711000222',
            'guarantor_id_number' => 'NIDA-456',
            'guarantor_collateral' => 'Pikipiki',
            'guarantor_attachment_pdf' => $pdf('mdhamini.pdf'),
            'status' => 'Active',
        ])->assertSessionHasErrors('guarantor_borrower_id');

        // 3. Succeed with same-group guarantor (Group A) and valid PDFs
        $response = $this->actingAs($owner)->post(route('borrowers.store'), [
            'group_id' => $groupA->id,
            'first_name' => 'Asha',
            'middle_name' => 'Musa',
            'last_name' => 'Khamis',
            'nickname' => 'Mama Asha',
            'marital_status' => 'ameoa',
            'housing_status' => 'amepanga',
            'phone_number' => '0711000333',
            'email' => 'asha@example.com',
            'collateral_description' => 'TV Samsung 43 inch',
            'id_document_pdf' => $pdf('id.pdf'),
            'local_gov_letter_pdf' => $pdf('barua.pdf'),
            'loan_application_form_pdf' => $pdf('fomu.pdf'),
            'guarantor_borrower_id' => $memberInA->id,
            'guarantor_name' => 'Neema John Mushi',
            'guarantor_phone' => '0711000111',
            'guarantor_id_number' => 'NIDA-123',
            'guarantor_collateral' => 'Friji',
            'guarantor_attachment_pdf' => $pdf('mdhamini.pdf'),
            'status' => 'Active',
        ]);

        $borrower = Borrower::where('phone_number', '0711000333')->firstOrFail();
        $response->assertRedirect(route('borrowers.show', $borrower));
        $this->assertSame('Asha Musa Khamis', $borrower->full_name);
        $this->assertSame($groupA->id, $borrower->group_id);
        $this->assertSame($memberInA->id, $borrower->guarantor_borrower_id);
        Storage::disk('local')->assertExists($borrower->id_document_pdf);
        Storage::disk('local')->assertExists($borrower->local_gov_letter_pdf);
        Storage::disk('local')->assertExists($borrower->loan_application_form_pdf);
        Storage::disk('local')->assertExists($borrower->guarantor_attachment_pdf);

        // 4. Download attachment works
        $this->actingAs($owner)
            ->get(route('borrowers.attachment', [$borrower, 'id_document']))
            ->assertStatus(200);
    }

    public function test_borrower_collateral_and_application_form_are_optional_at_registration_and_captured_on_loan(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create([
            'role' => 'owner',
            'status' => 'Active',
        ]);
        $business = Business::create([
            'name' => 'Amani Lending',
            'status' => 'active',
            'owner_id' => $owner->id,
        ]);
        $owner->update(['business_id' => $business->id]);

        $group = Group::create([
            'business_id' => $business->id,
            'created_by' => $owner->id,
            'name' => 'Kikundi C',
            'location' => 'Bigwa',
            'registered_date' => '2026-12-01',
            'min_members' => 5,
            'status' => 'active',
        ]);

        $pdf = fn (string $name) => UploadedFile::fake()->create($name, 100, 'application/pdf');

        // Register borrower without collateral_description, loan_application_form_pdf, or guarantor
        $this->actingAs($owner)->post(route('borrowers.store'), [
            'group_id' => $group->id,
            'first_name' => 'Halima',
            'middle_name' => 'Juma',
            'last_name' => 'Salim',
            'marital_status' => 'hajaoa',
            'housing_status' => 'amepanga',
            'phone_number' => '0711000999',
            'id_document_pdf' => $pdf('id.pdf'),
            'local_gov_letter_pdf' => $pdf('barua.pdf'),
            'status' => 'Active',
        ])->assertRedirect();

        $borrower = Borrower::where('phone_number', '0711000999')->firstOrFail();
        $this->assertNull($borrower->collateral_description);
        $this->assertNull($borrower->loan_application_form_pdf);
        $this->assertNull($borrower->guarantor_name);

        $sameGroupGuarantor = Borrower::create([
            'business_id' => $business->id,
            'group_id' => $group->id,
            'first_name' => 'Musa',
            'middle_name' => 'Ali',
            'last_name' => 'Hassan',
            'full_name' => 'Musa Ali Hassan',
            'phone_number' => '0711000888',
            'status' => 'Active',
        ]);

        // Apply for loan with collateral, application_fee (7,500), application form PDF, and same-group guarantor + PDF
        $loanResponse = $this->actingAs($owner)->post(route('custom-loans.store'), [
            'borrower_id' => $borrower->id,
            'principal_amount' => '500,000',
            'application_fee' => '7,500',
            'total_payable_amount' => '550,000',
            'installment_frequency' => 'Weekly',
            'total_installments' => 4,
            'start_date' => now()->format('Y-m-d'),
            'notification_target' => 'both',
            'collateral_description' => 'Pikipiki Boxer BM150',
            'loan_application_form_pdf' => $pdf('fomu_mkopo.pdf'),
            'guarantor_borrower_id' => $sameGroupGuarantor->id,
            'guarantor_name' => 'Musa Ali Hassan',
            'guarantor_phone' => '0711000888',
            'guarantor_id_number' => 'NIDA-999',
            'guarantor_collateral' => 'Baiskeli',
            'guarantor_attachment_pdf' => $pdf('mdhamini.pdf'),
        ]);

        $loan = \App\Models\CustomLoan::where('borrower_id', $borrower->id)->firstOrFail();
        $loanResponse->assertRedirect(route('custom-loans.show', $loan));
        $this->assertEquals(7500.00, (float) $loan->application_fee);
        $this->assertSame('Pikipiki Boxer BM150', $loan->collateral_description);
        $this->assertSame($sameGroupGuarantor->id, $loan->guarantor_borrower_id);
        Storage::disk('local')->assertExists($loan->loan_application_form_pdf);
        Storage::disk('local')->assertExists($loan->guarantor_attachment_pdf);

        $this->actingAs($owner)
            ->get(route('custom-loans.application-form', $loan))
            ->assertStatus(200);

        $this->actingAs($owner)
            ->get(route('custom-loans.guarantor-attachment', $loan))
            ->assertStatus(200);

        // Reject principal below minimum 50,000
        $this->actingAs($owner)->post(route('custom-loans.store'), [
            'borrower_id' => $borrower->id,
            'principal_amount' => '40,000',
            'total_payable_amount' => '48,000',
            'installment_frequency' => 'Daily',
            'total_installments' => 30,
            'start_date' => '2026-12-01',
            'notification_target' => 'both',
        ])->assertSessionHasErrors('principal_amount');

        // Default 20% interest, 30 days Daily, 5% fee (5,000 for 100,000), fee payment tracked
        $this->actingAs($owner)->post(route('custom-loans.store'), [
            'borrower_id' => $borrower->id,
            'principal_amount' => '100,000',
            'interest_rate' => 20,
            'total_payable_amount' => '120,000',
            'application_fee_paid' => '1',
            'application_fee_payment_method' => 'M-Pesa',
            'installment_frequency' => 'Daily',
            'total_installments' => 30,
            'start_date' => '2026-12-01',
            'notification_target' => 'both',
        ])->assertRedirect();

        $dailyLoan = \App\Models\CustomLoan::where('principal_amount', 100000)->firstOrFail();
        $this->assertEquals(20.00, (float) $dailyLoan->interest_rate);
        $this->assertEquals(5000.00, (float) $dailyLoan->application_fee);
        $this->assertTrue($dailyLoan->application_fee_paid);
        $this->assertSame('M-Pesa', $dailyLoan->application_fee_payment_method);
        $this->assertSame('2026-12-31', $dailyLoan->maturity_date->format('Y-m-d'));
    }

    public function test_group_can_only_have_one_mwenyekiti(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create([
            'role' => 'owner',
            'status' => 'Active',
        ]);
        $business = Business::create([
            'name' => 'Amani Lending',
            'status' => 'active',
            'owner_id' => $owner->id,
        ]);
        $owner->update(['business_id' => $business->id]);

        $group = Group::create([
            'business_id' => $business->id,
            'created_by' => $owner->id,
            'name' => 'Kikundi D',
            'location' => 'Mji Mpya',
            'registered_date' => '2026-12-01',
            'min_members' => 5,
            'status' => 'active',
        ]);

        $pdf = fn (string $name) => UploadedFile::fake()->create($name, 100, 'application/pdf');

        // 1. First Mwenyekiti succeeds
        $this->actingAs($owner)->post(route('borrowers.store'), [
            'group_id' => $group->id,
            'group_role' => 'mwenyekiti',
            'first_name' => 'Juma',
            'middle_name' => 'Omary',
            'last_name' => 'Hamisi',
            'marital_status' => 'ameoa',
            'housing_status' => 'amepanga',
            'phone_number' => '0712000101',
            'id_document_pdf' => $pdf('id1.pdf'),
            'local_gov_letter_pdf' => $pdf('barua1.pdf'),
            'status' => 'Active',
        ])->assertRedirect();

        // 2. Second Mwenyekiti in same group is rejected
        $this->actingAs($owner)->post(route('borrowers.store'), [
            'group_id' => $group->id,
            'group_role' => 'mwenyekiti',
            'first_name' => 'Zainabu',
            'middle_name' => 'Ally',
            'last_name' => 'Issa',
            'marital_status' => 'hajaoa',
            'housing_status' => 'amepanga',
            'phone_number' => '0712000102',
            'id_document_pdf' => $pdf('id2.pdf'),
            'local_gov_letter_pdf' => $pdf('barua2.pdf'),
            'status' => 'Active',
        ])->assertSessionHasErrors('group_role');

        // 3. Assigning as member succeeds
        $this->actingAs($owner)->post(route('borrowers.store'), [
            'group_id' => $group->id,
            'group_role' => 'member',
            'first_name' => 'Zainabu',
            'middle_name' => 'Ally',
            'last_name' => 'Issa',
            'marital_status' => 'hajaoa',
            'housing_status' => 'amepanga',
            'phone_number' => '0712000102',
            'id_document_pdf' => $pdf('id2.pdf'),
            'local_gov_letter_pdf' => $pdf('barua2.pdf'),
            'status' => 'Active',
        ])->assertRedirect();

        $this->assertDatabaseHas('borrowers', [
            'phone_number' => '0712000101',
            'group_role' => 'mwenyekiti',
        ]);
        $this->assertDatabaseHas('borrowers', [
            'phone_number' => '0712000102',
            'group_role' => 'member',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Borrower;
use App\Models\User;
use App\Services\CustomLoanService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CustomLoanDemoSeeder extends Seeder
{
    public function run(CustomLoanService $loanService): void
    {
        $admin = User::first() ?? User::factory()->create();

        // 1. Create Borrowers
        $borrower1 = Borrower::firstOrCreate(
            ['phone_number' => '0712345678'],
            [
                'full_name' => 'John Mwita',
                'email' => 'john.mwita@example.com',
                'national_id_nin' => '19900101-12345-00001-20',
                'physical_address' => 'Morogoro Mjini, Mji Mpya',
                'guarantor_name' => 'Michael Mwita',
                'guarantor_phone' => '0788112233',
                'status' => 'Active',
            ]
        );

        $borrower2 = Borrower::firstOrCreate(
            ['phone_number' => '0754987654'],
            [
                'full_name' => 'Zawadi Bakari',
                'email' => 'zawadi.bakari@example.com',
                'national_id_nin' => '19950812-54321-00002-15',
                'physical_address' => 'Kihonda, Morogoro',
                'guarantor_name' => 'Fatuma Bakari',
                'guarantor_phone' => '0622334455',
                'status' => 'Active',
            ]
        );

        $borrower3 = Borrower::firstOrCreate(
            ['phone_number' => '0688554433'],
            [
                'full_name' => 'Emmanuel Kibona',
                'email' => 'emmanuel.kibona@example.com',
                'national_id_nin' => '19880315-98765-00003-30',
                'physical_address' => 'Soko Kuu, Morogoro',
                'guarantor_name' => 'Lucas Kibona',
                'guarantor_phone' => '0766778899',
                'status' => 'Active',
            ]
        );

        // 2. Create Custom Loans with Installment Plans
        // Loan 1: 4 Weekly Installments, Target = Both
        $loan1 = $loanService->createLoan([
            'borrower_id' => $borrower1->id,
            'principal_amount' => 1200000,
            'total_payable_amount' => 1200000,
            'start_date' => Carbon::now()->subWeeks(2)->format('Y-m-d'),
            'maturity_date' => Carbon::now()->addWeeks(2)->format('Y-m-d'),
            'installment_frequency' => 'Weekly',
            'total_installments' => 4,
            'notification_target' => 'both',
            'purpose_description' => 'Mkopo wa kukuza biashara ya vifaa vya simu',
        ], $admin->id);

        // Record 1st installment payment
        $loanService->recordPayment($loan1, [
            'amount' => 300000,
            'payment_date' => Carbon::now()->subWeeks(1)->format('Y-m-d'),
            'payment_method' => 'M-Pesa',
            'reference_number' => 'QWE1239847',
            'notes' => 'Malipo ya awamu ya kwanza',
        ], $admin->id);

        // Loan 2: 3 Monthly Installments, Target = Borrower Only
        $loan2 = $loanService->createLoan([
            'borrower_id' => $borrower2->id,
            'principal_amount' => 2500000,
            'total_payable_amount' => 2500000,
            'start_date' => Carbon::now()->subMonth()->format('Y-m-d'),
            'maturity_date' => Carbon::now()->addMonths(2)->format('Y-m-d'),
            'installment_frequency' => 'Monthly',
            'total_installments' => 3,
            'notification_target' => 'borrower_only',
            'purpose_description' => 'Ununuzi wa bidhaa za duka la nguo',
        ], $admin->id);

        // Record partial payment
        $loanService->recordPayment($loan2, [
            'amount' => 833333.33,
            'payment_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'payment_method' => 'Bank Transfer',
            'reference_number' => 'NMB-TRX-99882',
            'notes' => 'Malipo ya awamu ya kwanza NMB',
        ], $admin->id);

        // Loan 3: 6 Monthly Installments, Target = Lender Only
        $loanService->createLoan([
            'borrower_id' => $borrower3->id,
            'principal_amount' => 5000000,
            'total_payable_amount' => 5000000,
            'start_date' => Carbon::now()->format('Y-m-d'),
            'maturity_date' => Carbon::now()->addMonths(6)->format('Y-m-d'),
            'installment_frequency' => 'Monthly',
            'total_installments' => 6,
            'notification_target' => 'lender_only',
            'purpose_description' => 'Upanuzi wa duka la vifaa vya ujenzi',
        ], $admin->id);
    }
}

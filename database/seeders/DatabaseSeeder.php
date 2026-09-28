<?php

namespace Database\Seeders;

use App\Models\Borrower;
use App\Models\CompanySetting;
use App\Models\Debt;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\User;
use App\Services\CustomLoanService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Company Settings
        CompanySetting::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'DebtTrack Enterprises',
                'registration_number' => 'TZ-BRELA-2026-88912',
                'phone' => '+255 712 345 678',
                'email' => 'info@debttrack.co.tz',
                'address' => 'Morogoro Mjini, Tanzania',
                'description' => 'Supplier Debt & Customer Lending Management System',
                'notification_receiver_email' => 'williamtangwa95@gmail.com',
                'notification_receiver_phone' => '0712345678',
                'beem_sender_name' => 'DEBTTRACK',
            ]
        );

        // 2. Default System Users
        $director = User::updateOrCreate(
            ['email' => 'williamtangwa95@gmail.com'],
            [
                'name' => 'William Tangwa',
                'password' => Hash::make('password123'),
                'role' => 'director',
                'status' => 'Active',
                'phone' => '0712345678',
            ]
        );

        User::updateOrCreate(
            ['email' => 'officer@debttrack.co.tz'],
            [
                'name' => 'Finance Officer',
                'password' => Hash::make('password123'),
                'role' => 'loan_officer',
                'status' => 'Active',
                'phone' => '0754998877',
            ]
        );

        // 3. Suppliers
        $sup1 = Supplier::firstOrCreate(
            ['company' => 'Azam Media Ltd'],
            [
                'name' => 'Salum Ali',
                'phone' => '0688334455',
                'email' => 'sales@azam.co.tz',
                'address' => 'Morogoro Road, Dar es Salaam',
                'status' => 'Active',
            ]
        );

        $sup2 = Supplier::firstOrCreate(
            ['company' => 'Vodacom Tanzania PLC'],
            [
                'name' => 'Juma Khamis',
                'phone' => '0754112233',
                'email' => 'corporate@vodacom.co.tz',
                'address' => 'Mlimani City, Dar es Salaam',
                'status' => 'Active',
            ]
        );

        $sup3 = Supplier::firstOrCreate(
            ['company' => 'Safari Stationery & Tech'],
            [
                'name' => 'Grace Mushi',
                'phone' => '0712998877',
                'email' => 'info@safaritech.co.tz',
                'address' => 'Soko Kuu, Morogoro',
                'status' => 'Active',
            ]
        );

        // 4. Supplier Debts & Payments
        $debt1 = Debt::firstOrCreate(
            ['invoice_number' => 'INV-2026-001'],
            [
                'supplier_id' => $sup1->id,
                'user_id' => $director->id,
                'description' => 'Ununuzi wa vifaa vya matangazo na luninga za ofisi',
                'total_amount' => 3500000,
                'remaining_amount' => 2000000,
                'invoice_date' => Carbon::now()->subDays(20)->format('Y-m-d'),
                'deadline_date' => Carbon::now()->addDays(15)->format('Y-m-d'),
            ]
        );

        SupplierPayment::create([
            'debt_id' => $debt1->id,
            'user_id' => $director->id,
            'amount' => 1500000,
            'payment_date' => Carbon::now()->subDays(10)->format('Y-m-d'),
            'payer_name' => 'William Tangwa',
            'description' => 'Malipo ya awamu ya kwanza ya ununuzi wa TV kupitia Benki',
            'check_status' => 'Partial',
        ]);

        Debt::firstOrCreate(
            ['invoice_number' => 'INV-2026-002'],
            [
                'supplier_id' => $sup2->id,
                'user_id' => $director->id,
                'description' => 'Huduma ya intaneti ya ofisi ya miezi 6 (Fiber Dedicated)',
                'total_amount' => 850000,
                'remaining_amount' => 850000,
                'invoice_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'deadline_date' => Carbon::now()->addDays(4)->format('Y-m-d'),
            ]
        );

        $debt3 = Debt::firstOrCreate(
            ['invoice_number' => 'INV-2026-003'],
            [
                'supplier_id' => $sup3->id,
                'user_id' => $director->id,
                'description' => 'Vifaa vya ofisi (Karatasi, printer toner, na faili)',
                'total_amount' => 1200000,
                'remaining_amount' => 0,
                'invoice_date' => Carbon::now()->subDays(30)->format('Y-m-d'),
                'deadline_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            ]
        );

        SupplierPayment::create([
            'debt_id' => $debt3->id,
            'user_id' => $director->id,
            'amount' => 1200000,
            'payment_date' => Carbon::now()->subDays(6)->format('Y-m-d'),
            'payer_name' => 'William Tangwa',
            'description' => 'Malipo kamili ya vifaa vya ofisi taslimu',
            'check_status' => 'Full',
        ]);

        // 5. Call Custom Loan Demo Seeder for Borrowers & Loans
        $loanService = app(CustomLoanService::class);
        $this->call(CustomLoanDemoSeeder::class, false, ['loanService' => $loanService]);
    }
}

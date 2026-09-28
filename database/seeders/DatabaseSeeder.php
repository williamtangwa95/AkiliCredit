<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with Company Settings and Users only.
     */
    public function run(): void
    {
        // 1. Company Settings
        CompanySetting::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'DebtTrack Management',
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

        // 2. Default System Users (Director & Finance Officer)
        User::updateOrCreate(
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
    }
}

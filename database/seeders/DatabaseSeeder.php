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
                'company_name' => 'AkiliCredit System',
                'registration_number' => 'TZ-BRELA-2026-88912',
                'phone' => '+255 712 345 678',
                'email' => 'info@akilicredit.co.tz',
                'address' => 'Morogoro Mjini, Tanzania',
                'description' => 'Creditor & Lending Management System',
                'notification_receiver_email' => 'williamtangwa95@gmail.com',
                'notification_receiver_phone' => '0712345678',
                'beem_sender_name' => 'AKILICREDIT',
            ]
        );

        User::updateOrCreate(
            ['email' => 'superadmin@debttrack.co.tz'],
            [
                'name' => 'System Super Admin',
                'first_name' => 'System',
                'last_name' => 'Admin',
                'gender' => 'male',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'position' => 'Super Admin',
                'status' => 'Active',
                'phone' => '0712000001',
            ]
        );

        $owner = User::updateOrCreate(
            ['email' => 'owner@debttrack.co.tz'],
            [
                'name' => 'Amina Hassan',
                'first_name' => 'Amina',
                'last_name' => 'Hassan',
                'gender' => 'female',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'position' => 'Business Owner',
                'status' => 'Active',
                'phone' => '0712000002',
                'nida_number' => '19920515-12345-00001-10',
            ]
        );

        $business = \App\Models\Business::updateOrCreate(
            ['name' => 'AkiliCredit System'],
            [
                'registration_number' => 'TZ-BRELA-2026-88912',
                'phone' => '+255 712 345 678',
                'email' => 'info@akilicredit.co.tz',
                'address' => 'Morogoro Mjini, Tanzania',
                'status' => 'active',
                'owner_id' => $owner->id,
            ]
        );

        $owner->update(['business_id' => $business->id]);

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

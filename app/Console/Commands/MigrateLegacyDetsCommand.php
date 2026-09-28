<?php

namespace App\Console\Commands;

use App\Models\CompanySetting;
use App\Models\Debt;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MigrateLegacyDetsCommand extends Command
{
    protected $signature = 'migrate:legacy-dets';
    protected $description = 'Import data from legacy detsdb SQL dump and attachments into Laravel';

    public function handle(): int
    {
        $sqlPath = base_path('legacy_backup/DB/detsdb (10).sql');
        if (!File::exists($sqlPath)) {
            $this->error("SQL file not found at: {$sqlPath}");
            return 1;
        }

        $this->info("Reading SQL dump from {$sqlPath}...");
        $sqlContent = File::get($sqlPath);

        // 1. Migrate Company / Pharmacy Setting
        $this->info("Migrating Company Settings...");
        if (preg_match_all("/INSERT INTO `pharmacy`.*?VALUES\s*\((.*?)\);/is", $sqlContent, $matches)) {
            foreach ($matches[1] as $row) {
                $values = str_getcsv($row, ',', "'");
                if (count($values) >= 8) {
                    CompanySetting::updateOrCreate(
                        ['id' => 1],
                        [
                            'company_name' => trim($values[1]),
                            'registration_number' => trim($values[2]),
                            'phone' => trim($values[3]),
                            'email' => trim($values[4]),
                            'address' => trim($values[5]),
                            'description' => trim($values[6]),
                            'notification_receiver_email' => trim($values[7]),
                            'notification_receiver_phone' => trim($values[3]),
                        ]
                    );
                }
            }
        }

        // 2. Migrate Users (tbluser)
        $this->info("Migrating Users...");
        if (preg_match("/INSERT INTO `tbluser`.*?VALUES\s*(.*?);/is", $sqlContent, $matches)) {
            $rows = explode('),', $matches[1]);
            foreach ($rows as $row) {
                $cleanRow = trim($row, " ()\n\r;");
                $values = str_getcsv($cleanRow, ',', "'");
                if (count($values) >= 9) {
                    $id = (int) trim($values[0]);
                    $name = trim($values[1]);
                    $email = trim($values[2]);
                    $phone = trim($values[3]);
                    $role = in_array(strtolower(trim($values[6])), ['director', 'supervisor', 'loan_officer']) ? strtolower(trim($values[6])) : 'supervisor';
                    $position = trim($values[7]);
                    $status = trim($values[8]) === 'Not Active' ? 'Not Active' : 'Active';
                    $profile = isset($values[9]) && trim($values[9]) !== 'NULL' ? trim($values[9]) : null;

                    User::updateOrCreate(
                        ['email' => $email ?: "user{$id}@debttrack.local"],
                        [
                            'name' => $name ?: 'Staff User',
                            'phone' => $phone,
                            'role' => $role,
                            'position' => $position,
                            'status' => $status,
                            'avatar_path' => $profile,
                            'password' => Hash::make('password123'), // Default temporary password
                        ]
                    );
                }
            }
        }

        // 3. Migrate Suppliers
        $this->info("Migrating Suppliers...");
        if (preg_match("/INSERT INTO `supplier`.*?VALUES\s*(.*?);/is", $sqlContent, $matches)) {
            $rows = explode('),', $matches[1]);
            foreach ($rows as $row) {
                $cleanRow = trim($row, " ()\n\r;");
                $values = str_getcsv($cleanRow, ',', "'");
                if (count($values) >= 10) {
                    $id = (int) trim($values[0]);
                    $name = trim($values[1]);
                    $company = trim($values[2]);
                    $desc = trim($values[3]);
                    $address = trim($values[4]);
                    $account = trim($values[5]);
                    $phone = trim($values[6]);
                    $email = trim($values[7]);
                    $tin = trim($values[8]);
                    $status = trim($values[9]) === 'Not Active' ? 'Not Active' : 'Active';

                    Supplier::updateOrCreate(
                        ['id' => $id],
                        [
                            'name' => $name,
                            'company' => $company,
                            'company_description' => $desc,
                            'address' => $address,
                            'account_number' => $account,
                            'phone' => $phone,
                            'email' => $email,
                            'tin_number' => $tin,
                            'status' => $status,
                        ]
                    );
                }
            }
        }

        // 4. Migrate Debts (Supplier Invoices)
        $this->info("Migrating Debts...");
        if (preg_match("/INSERT INTO `dept`.*?VALUES\s*(.*?);/is", $sqlContent, $matches)) {
            $rows = explode('),', $matches[1]);
            foreach ($rows as $row) {
                $cleanRow = trim($row, " ()\n\r;");
                $values = str_getcsv($cleanRow, ',', "'");
                if (count($values) >= 14) {
                    $deptId = (int) trim($values[0]);
                    $invoice = trim($values[1]);
                    $transporter = trim($values[2]);
                    $receiver = trim($values[3]);
                    $desc = trim($values[4]);
                    $invoiceDate = trim($values[5]);
                    $deadlineDate = trim($values[6]);
                    $amount = (float) trim($values[7]);
                    $remain = (float) trim($values[8]);
                    $attachment = trim($values[10]);
                    $userId = (int) trim($values[12]);
                    $supplierId = (int) trim($values[13]);

                    // Verify valid supplier exists
                    if (Supplier::where('id', $supplierId)->exists()) {
                        Debt::updateOrCreate(
                            ['id' => $deptId],
                            [
                                'invoice_number' => $invoice,
                                'cargo_transporter' => $transporter,
                                'cargo_receiver' => $receiver,
                                'description' => $desc,
                                'invoice_date' => $invoiceDate,
                                'deadline_date' => $deadlineDate,
                                'total_amount' => $amount,
                                'remaining_amount' => $remain,
                                'attachment_path' => $attachment,
                                'supplier_id' => $supplierId,
                                'user_id' => User::where('id', $userId)->exists() ? $userId : null,
                            ]
                        );
                    }
                }
            }
        }

        // 5. Migrate Supplier Payments (pay)
        $this->info("Migrating Supplier Payments...");
        if (preg_match("/INSERT INTO `pay`[^V]*VALUES\s*(.*?);\s*(?:--|\n\n)/is", $sqlContent, $matches)) {
            $rawRows = $matches[1];
            // Match each parenthesized row tuple
            if (preg_match_all("/\((.*?)\)(?:,|\s*;)/s", $rawRows, $tupleMatches)) {
                foreach ($tupleMatches[1] as $tuple) {
                    $values = str_getcsv($tuple, ',', "'");
                    if (count($values) >= 9) {
                        $payId = (int) trim($values[0]);
                        $payerName = trim($values[1]);
                        $payDate = trim($values[2]);
                        $payAmount = (float) trim($values[4]);
                        $payDesc = trim($values[5]);
                        $payCheck = trim($values[6]) === 'Full' ? 'Full' : 'Partial';
                        $payAttachment = trim($values[7]);
                        $debtId = (int) trim($values[8]);

                        if (Debt::where('id', $debtId)->exists()) {
                            SupplierPayment::updateOrCreate(
                                ['id' => $payId],
                                [
                                    'debt_id' => $debtId,
                                    'payer_name' => $payerName,
                                    'payment_date' => $payDate,
                                    'amount' => $payAmount,
                                    'description' => $payDesc,
                                    'check_status' => $payCheck,
                                    'attachment_path' => $payAttachment,
                                    'user_id' => User::first()?->id,
                                ]
                            );
                        }
                    }
                }
            }
        }

        // 6. Copy Attachments to Storage
        $this->info("Copying attachments into Laravel public storage...");
        $legacyAttachments = base_path('legacy_backup/attachments');
        $targetDisk = Storage::disk('public');
        $targetDisk->makeDirectory('attachments');

        if (File::isDirectory($legacyAttachments)) {
            $files = File::files($legacyAttachments);
            $copiedCount = 0;
            foreach ($files as $file) {
                $targetPath = storage_path('app/public/attachments/' . $file->getFilename());
                if (!File::exists($targetPath)) {
                    File::copy($file->getPathname(), $targetPath);
                    $copiedCount++;
                }
            }
            $this->info("Successfully copied {$copiedCount} attachment files.");
        }

        $this->info("Legacy migration completed successfully!");
        return 0;
    }
}

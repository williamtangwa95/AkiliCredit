<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_code')->unique();
            $table->foreignId('borrower_id')->constrained('borrowers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // created by
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('total_payable_amount', 15, 2);
            $table->decimal('total_paid_amount', 15, 2)->default(0);
            $table->decimal('remaining_balance', 15, 2);
            $table->date('start_date');
            $table->date('maturity_date');
            $table->enum('installment_frequency', ['Daily', 'Weekly', 'Bi-Weekly', 'Monthly', 'Lump Sum'])->default('Monthly');
            $table->integer('total_installments')->default(1);
            $table->decimal('installment_amount', 15, 2);
            $table->enum('notification_target', ['lender_only', 'borrower_only', 'both'])->default('both');
            $table->boolean('send_sms_reminders')->default(true);
            $table->boolean('send_email_reminders')->default(true);
            $table->enum('status', ['Active', 'Completed', 'Overdue', 'Defaulted'])->default('Active');
            $table->text('purpose_description')->nullable();
            $table->string('contract_attachment_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_loans');
    }
};

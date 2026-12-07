<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_loans', function (Blueprint $table) {
            $table->decimal('interest_rate', 5, 2)->default(20.00)->after('principal_amount');
            $table->boolean('application_fee_paid')->default(true)->after('application_fee');
            $table->string('application_fee_payment_method', 50)->nullable()->after('application_fee_paid');
            $table->dateTime('application_fee_paid_at')->nullable()->after('application_fee_payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('custom_loans', function (Blueprint $table) {
            $table->dropColumn([
                'interest_rate',
                'application_fee_paid',
                'application_fee_payment_method',
                'application_fee_paid_at',
            ]);
        });
    }
};

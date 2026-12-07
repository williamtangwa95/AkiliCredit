<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_loans', function (Blueprint $table) {
            $table->decimal('application_fee', 15, 2)->default(5000)->after('principal_amount');
            $table->text('collateral_description')->nullable()->after('purpose_description');
            $table->string('loan_application_form_pdf')->nullable()->after('contract_attachment_path');
        });
    }

    public function down(): void
    {
        Schema::table('custom_loans', function (Blueprint $table) {
            $table->dropColumn([
                'application_fee',
                'collateral_description',
                'loan_application_form_pdf',
            ]);
        });
    }
};

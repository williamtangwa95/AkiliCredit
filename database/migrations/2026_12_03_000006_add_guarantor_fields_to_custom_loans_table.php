<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_loans', function (Blueprint $table) {
            $table->foreignId('guarantor_borrower_id')->nullable()->after('borrower_id')->constrained('borrowers')->nullOnDelete();
            $table->string('guarantor_name')->nullable()->after('loan_application_form_pdf');
            $table->string('guarantor_phone', 30)->nullable()->after('guarantor_name');
            $table->string('guarantor_id_number', 50)->nullable()->after('guarantor_phone');
            $table->text('guarantor_collateral')->nullable()->after('guarantor_id_number');
            $table->string('guarantor_attachment_pdf')->nullable()->after('guarantor_collateral');
        });
    }

    public function down(): void
    {
        Schema::table('custom_loans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('guarantor_borrower_id');
            $table->dropColumn([
                'guarantor_name',
                'guarantor_phone',
                'guarantor_id_number',
                'guarantor_collateral',
                'guarantor_attachment_pdf',
            ]);
        });
    }
};

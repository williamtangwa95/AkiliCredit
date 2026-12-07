<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowers', function (Blueprint $table) {
            $table->foreignId('business_id')->nullable()->after('id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('group_id')->nullable()->after('business_id')->constrained('groups')->nullOnDelete();
            $table->string('first_name')->nullable()->after('group_id');
            $table->string('middle_name')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_name');
            $table->string('nickname')->nullable()->after('full_name');
            $table->string('marital_status', 30)->nullable()->after('nickname'); // ameoa, hajaoa
            $table->string('housing_status', 30)->nullable()->after('marital_status'); // amepanga, anayumba
            $table->text('collateral_description')->nullable()->after('physical_address');
            $table->string('id_document_pdf')->nullable()->after('collateral_description');
            $table->string('local_gov_letter_pdf')->nullable()->after('id_document_pdf');
            $table->string('loan_application_form_pdf')->nullable()->after('local_gov_letter_pdf');
            $table->foreignId('guarantor_borrower_id')->nullable()->after('loan_application_form_pdf')->constrained('borrowers')->nullOnDelete();
            $table->string('guarantor_id_number', 50)->nullable()->after('guarantor_phone');
            $table->text('guarantor_collateral')->nullable()->after('guarantor_id_number');
            $table->string('guarantor_attachment_pdf')->nullable()->after('guarantor_collateral');
        });
    }

    public function down(): void
    {
        Schema::table('borrowers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('guarantor_borrower_id');
            $table->dropConstrainedForeignId('group_id');
            $table->dropConstrainedForeignId('business_id');
            $table->dropColumn([
                'first_name',
                'middle_name',
                'last_name',
                'nickname',
                'marital_status',
                'housing_status',
                'collateral_description',
                'id_document_pdf',
                'local_gov_letter_pdf',
                'loan_application_form_pdf',
                'guarantor_id_number',
                'guarantor_collateral',
                'guarantor_attachment_pdf',
            ]);
        });
    }
};

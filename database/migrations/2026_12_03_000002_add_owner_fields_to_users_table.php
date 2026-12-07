<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('gender', 20)->nullable()->after('last_name');
            $table->string('nida_number', 50)->nullable()->after('phone');
            $table->foreignId('business_id')->nullable()->after('role')->constrained('businesses')->nullOnDelete();
            $table->string('role', 30)->default('owner')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('business_id');
            $table->dropColumn(['first_name', 'last_name', 'gender', 'nida_number']);
        });
    }
};

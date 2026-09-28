<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company');
            $table->text('company_description')->nullable();
            $table->string('address')->nullable();
            $table->string('account_number')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('tin_number')->nullable();
            $table->enum('status', ['Active', 'Not Active'])->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};

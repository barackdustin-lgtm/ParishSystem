<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mpesa_transactions', function (Blueprint $table) {
            $table->id();

            // 📱 Phone number (payer)
            $table->string('phone');

            // 💰 Amount paid
            $table->decimal('amount', 12, 2);

            // 🧾 M-Pesa receipt (e.g. QWE123ABC)
            $table->string('mpesa_receipt')->nullable();

            // 🔁 Transaction ID from Safaricom
            $table->string('transaction_id')->nullable();

            // 📊 Status: pending, success, failed
            $table->string('status')->default('pending');

            // 💰 Fund (Tithe, Offering, Project, etc)
            $table->unsignedBigInteger('fund_id')->nullable();

            // 👤 User/admin who initiated
            $table->unsignedBigInteger('user_id')->nullable();

            $table->timestamps();

            // ⚠️ NO foreign keys for now (avoids migration errors)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mpesa_transactions');
    }
};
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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // 📊 Type of transaction
            $table->enum('type', ['income', 'expense']);

            // 🏷️ Category (offering, tithe, bill, salary, etc.)
            $table->string('category');

            // 💰 Amount
            $table->decimal('amount', 15, 2);

            // 📝 Optional description
            $table->text('description')->nullable();

            // 🔗 Optional reference (tithe_id, offering_id, expense_id etc.)
            $table->unsignedBigInteger('reference_id')->nullable();

            // 📅 Transaction date
            $table->date('date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
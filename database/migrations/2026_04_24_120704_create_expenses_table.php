<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            // 💰 FINANCIAL DATA
            $table->decimal('amount', 12, 2);

            $table->string('description');

            // 📂 CATEGORY (utilities, maintenance, transport, etc.)
            $table->string('category')->nullable();

            // 💳 PAYMENT METHOD
            $table->string('method')->default('cash'); // cash, mpesa, bank

            // 📅 DATE
            $table->date('date');

            // 👤 APPROVAL
            $table->string('approved_by')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
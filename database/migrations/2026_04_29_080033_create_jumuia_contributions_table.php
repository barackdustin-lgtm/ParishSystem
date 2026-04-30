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
        Schema::create('jumuia_contributions', function (Blueprint $table) {
            $table->id();

            // 👤 MEMBER (FK SAFE)
            $table->foreignId('member_id')
                ->constrained('members')
                ->cascadeOnDelete();

            // 🏘️ JUMUIA (FK SAFE + nullable)
            $table->foreignId('jumuia_id')
                ->nullable()
                ->constrained('jumuia')
                ->nullOnDelete();

            // 💰 AMOUNT
            $table->decimal('amount', 10, 2);

            // 📅 DATE
            $table->date('date');

            // 💳 PAYMENT METHOD
            $table->string('payment_method')->default('cash');

            // 📝 DESCRIPTION
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jumuia_contributions');
    }
};
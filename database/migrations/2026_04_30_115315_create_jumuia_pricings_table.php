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
        Schema::create('jumuia_pricings', function (Blueprint $table) {
            $table->id();

            // ⛪ SCC (Jumuia)
            $table->unsignedBigInteger('jumuia_id');

            // 💰 Contribution Targets
            $table->decimal('weekly_target', 10, 2)->nullable();
            $table->decimal('monthly_target', 10, 2)->nullable();
            $table->decimal('annual_target', 10, 2)->nullable();

            // 📝 Extra Info
            $table->string('purpose')->nullable();
            $table->text('notes')->nullable();

            // 👤 Admin tracking
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            // 🔗 Optional foreign key (safe version)
            // If your jumuia table exists correctly, you can enable this:
            // $table->foreign('jumuia_id')->references('id')->on('jumuia')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jumuia_pricings');
    }
};
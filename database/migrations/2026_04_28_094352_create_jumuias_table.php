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
        Schema::create('jumuia', function (Blueprint $table) {
            $table->id(); 
            // 👆 IMPORTANT: creates BIGINT UNSIGNED AUTO_INCREMENT (required for FK)

            $table->string('name');

            // optional but useful in church ERP
            $table->string('location')->nullable();
            $table->string('leader_name')->nullable();
            $table->string('phone')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jumuia');
    }
};
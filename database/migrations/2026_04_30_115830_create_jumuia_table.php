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

            // ⛪ SCC / Small Christian Community name
            $table->string('name');

            // 📍 Location details
            $table->string('location')->nullable();

            // 📞 Contact
            $table->string('phone')->nullable();

            // 👤 Leader (linked to members table if exists)
            $table->unsignedBigInteger('leader_id')->nullable();

            // 🕒 timestamps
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
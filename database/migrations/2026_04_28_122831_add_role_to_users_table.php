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
        Schema::table('users', function (Blueprint $table) {

            // 👤 USER ROLE (admin, clerk, treasurer, priest)
            $table->string('role')->default('clerk');

            // ⚠️ OPTIONAL (NOT RECOMMENDED FOR PRODUCTION)
            // Used only if you want to display generated password to admin
            $table->string('plain_password')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn('role');
            $table->dropColumn('plain_password');
        });
    }
};
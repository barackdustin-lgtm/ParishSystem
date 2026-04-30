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
        Schema::table('tithes', function (Blueprint $table) {

            // LINK TITHE TO MEMBER
            $table->foreignId('member_id')
                ->nullable()
                ->after('id')
                ->constrained('members')
                ->nullOnDelete();

            // IMPROVE MONEY PRECISION (SAFE UPGRADE)
            $table->decimal('amount', 12, 2)->change();

            // ENSURE DATE IS SAFE
            $table->date('date')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tithes', function (Blueprint $table) {

            $table->dropForeign(['member_id']);
            $table->dropColumn('member_id');

        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add leader_id to jumuia table
     */
    public function up(): void
    {
        Schema::table('jumuia', function (Blueprint $table) {

            // 👤 Leader of the Jumuia (linked to members table)
            $table->foreignId('leader_id')
                ->nullable()
                ->after('name')
                ->constrained('members')
                ->nullOnDelete();

        });
    }

    /**
     * Rollback migration
     */
    public function down(): void
    {
        Schema::table('jumuia', function (Blueprint $table) {

            // Drop foreign key first
            $table->dropForeign(['leader_id']);

            // Then drop column
            $table->dropColumn('leader_id');

        });
    }
};
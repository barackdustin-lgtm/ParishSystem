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

            // 💵 PAYMENT BREAKDOWN FIELDS
            $table->decimal('cash', 12, 2)->default(0)->after('amount');
            $table->decimal('bank', 12, 2)->default(0)->after('cash');
            $table->decimal('mpesa', 12, 2)->default(0)->after('bank');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tithes', function (Blueprint $table) {

            $table->dropColumn([
                'cash',
                'bank',
                'mpesa'
            ]);

        });
    }
};
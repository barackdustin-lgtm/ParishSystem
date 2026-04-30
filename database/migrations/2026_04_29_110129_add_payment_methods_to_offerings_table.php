<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * RUN MIGRATION
     */
    public function up(): void
    {
        Schema::table('offerings', function (Blueprint $table) {

            $table->decimal('cash_amount', 10, 2)->default(0)->after('amount');
            $table->decimal('bank_amount', 10, 2)->default(0)->after('cash_amount');
            $table->decimal('mpesa_amount', 10, 2)->default(0)->after('bank_amount');

        });
    }

    /**
     * ROLLBACK MIGRATION
     */
    public function down(): void
    {
        Schema::table('offerings', function (Blueprint $table) {

            $table->dropColumn([
                'cash_amount',
                'bank_amount',
                'mpesa_amount'
            ]);

        });
    }
};
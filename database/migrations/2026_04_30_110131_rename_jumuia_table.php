<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 🔼 Rename table jumuia → jumuias
     */
    public function up(): void
    {
        Schema::rename('jumuia', 'jumuias');
    }

    /**
     * 🔽 Rollback (jumuias → jumuia)
     */
    public function down(): void
    {
        Schema::rename('jumuias', 'jumuia');
    }
};
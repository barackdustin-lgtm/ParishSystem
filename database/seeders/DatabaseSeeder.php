<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

// 🧱 SEEDERS
use Database\Seeders\ExpenseCategorySeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ====================================
        // 👤 DEFAULT ADMIN USER (SAFE SEED)
        // ====================================
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        // ====================================
        // 🧱 CORE SEEDERS (ERP SETUP DATA)
        // ====================================
        $this->call([
            ExpenseCategorySeeder::class,
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Salaries',
            'Utilities',
            'Maintenance',
            'Events',
            'Office Supplies',
            'Transport',
            'Other'
        ];

        foreach ($categories as $cat) {
            ExpenseCategory::create(['name' => $cat]);
        }
    }
}
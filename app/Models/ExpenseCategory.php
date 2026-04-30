<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Expense;

class ExpenseCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    /**
     * =========================
     * 🔗 RELATIONSHIPS
     * =========================
     */

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * =========================
     * 📊 HELPERS
     * =========================
     */

    // Total spent in this category
    public function totalSpent()
    {
        return $this->expenses()->sum('amount');
    }
}